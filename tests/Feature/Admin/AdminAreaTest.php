<?php

namespace Tests\Feature\Admin;

use App\Enums\AccountStatus;
use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Models\Applicant;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Evaluator;
use App\Models\Scholarship;
use App\Models\ScholarshipRequirement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Admin area: access control, users, scholarships, assigning evaluators and reports. */
class AdminAreaTest extends TestCase
{
    use RefreshDatabase;

    // ---- helpers ---------------------------------------------------------------------------

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => Role::Admin]);
    }

    private function makeApplicant(array $userOverrides = []): User
    {
        $user = User::factory()->create(array_merge(['role' => Role::Applicant], $userOverrides));

        Applicant::create([
            'user_id' => $user->id,
            'student_no' => '2024-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
            'course' => 'BSIT',
            'gwa' => 1.75,
            'annual_family_income' => 200000,
            'year_level' => 3,
        ]);

        return $user->fresh();
    }

    private function makeEvaluator(array $userOverrides = []): Evaluator
    {
        $user = User::factory()->create(array_merge(['role' => Role::Evaluator], $userOverrides));

        return Evaluator::firstOrCreate(
            ['user_id' => $user->id],
            ['employee_no' => 'EMP-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT)]
        );
    }

    private function makeScholarship(array $overrides = []): Scholarship
    {
        $scholarship = Scholarship::create(array_merge([
            'name' => 'Academic Excellence Scholarship',
            'description' => 'For students with high grades.',
            'type' => 'academic',
            'slots' => 10,
            'start_date' => now()->subWeek(),
            'deadline' => now()->addMonth(),
            'status' => 'open',
        ], $overrides));

        $scholarship->requirements()->create([
            'requirement_type' => 'gwa',
            'requirement_condition' => 'less_than_or_equal',
            'required_value' => 2.00,
        ]);
        $scholarship->requiredDocuments()->create(['name' => 'Grade Report', 'is_required' => true]);

        return $scholarship;
    }

    private function makeApplication(Scholarship $scholarship, ApplicationStatus $status = ApplicationStatus::Submitted): Application
    {
        $applicant = $this->makeApplicant();

        return Application::create([
            'applicant_id' => $applicant->applicant->id,
            'scholarship_id' => $scholarship->id,
            'status' => $status->value,
            'submitted_at' => $status === ApplicationStatus::Draft ? null : now(),
        ]);
    }

    // ---- access control --------------------------------------------------------------------

    public function test_guests_are_sent_to_login_for_admin_pages(): void
    {
        foreach (['admin.dashboard', 'admin.users.index', 'admin.scholarships.index', 'admin.reports.index'] as $name) {
            $this->get(route($name))->assertRedirect(route('login'));
        }
    }

    public function test_applicants_and_evaluators_cannot_open_admin_pages(): void
    {
        $routes = [
            'admin.dashboard',
            'admin.users.index',
            'admin.scholarships.index',
            'admin.applications.index',
            'admin.reports.index',
            'admin.audit-logs.index',
        ];

        $others = [$this->makeApplicant(), $this->makeEvaluator()->user];

        foreach ($others as $user) {
            foreach ($routes as $name) {
                $this->actingAs($user)->get(route($name))->assertForbidden();
            }
        }
    }

    public function test_admin_can_open_every_admin_page(): void
    {
        $admin = $this->makeAdmin();
        $scholarship = $this->makeScholarship();
        $application = $this->makeApplication($scholarship);

        $urls = [
            route('admin.dashboard'),
            route('admin.users.index'),
            route('admin.users.create'),
            route('admin.users.edit', $admin),
            route('admin.scholarships.index'),
            route('admin.scholarships.create'),
            route('admin.scholarships.show', $scholarship),
            route('admin.scholarships.edit', $scholarship),
            route('admin.applications.index'),
            route('admin.applications.show', $application),
            route('admin.reports.index'),
            route('admin.audit-logs.index'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    // ---- users -----------------------------------------------------------------------------

    public function test_admin_can_create_a_user(): void
    {
        $this->actingAs($this->makeAdmin())
            ->post(route('admin.users.store'), [
                'name' => 'New Person',
                'email' => 'new.person@example.com',
                'role' => 'applicant',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $user = User::where('email', 'new.person@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(AccountStatus::Active, $user->status);
        $this->assertSame(Role::Applicant, $user->role);
    }

    public function test_creating_an_evaluator_also_creates_the_evaluator_record(): void
    {
        $this->actingAs($this->makeAdmin())
            ->post(route('admin.users.store'), [
                'name' => 'New Evaluator',
                'email' => 'eval.new@example.com',
                'role' => 'evaluator',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ])
            ->assertSessionHas('success');

        $user = User::where('email', 'eval.new@example.com')->firstOrFail();
        $this->assertNotNull($user->evaluator);
    }

    public function test_creating_a_user_validates_input(): void
    {
        $existing = $this->makeApplicant();

        $this->actingAs($this->makeAdmin())
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => $existing->email, // already taken
                'role' => 'wizard',          // not a role
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }

    public function test_admin_can_update_a_user_and_keep_the_old_password_when_blank(): void
    {
        $admin = $this->makeAdmin();
        $target = $this->makeApplicant();
        $oldHash = $target->password;

        $this->actingAs($admin)
            ->put(route('admin.users.update', $target), [
                'name' => 'Renamed Person',
                'email' => $target->email,
                'role' => 'applicant',
                'password' => '',
            ])
            ->assertRedirect(route('admin.users.index'));

        $target->refresh();
        $this->assertSame('Renamed Person', $target->name);
        $this->assertSame($oldHash, $target->password);
    }

    public function test_admin_can_deactivate_and_reactivate_a_user(): void
    {
        $admin = $this->makeAdmin();
        $target = $this->makeApplicant();

        $this->actingAs($admin)->patch(route('admin.users.status', $target), ['status' => 'deactivated']);
        $this->assertSame(AccountStatus::Deactivated, $target->fresh()->status);

        $this->actingAs($admin)->patch(route('admin.users.status', $target), ['status' => 'active']);
        $this->assertSame(AccountStatus::Active, $target->fresh()->status);
    }

    public function test_admin_cannot_change_their_own_status(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $admin), ['status' => 'deactivated'])
            ->assertSessionHas('error');

        $this->assertSame(AccountStatus::Active, $admin->fresh()->status);
    }

    public function test_user_list_can_be_filtered_by_role_and_hides_pending_requests(): void
    {
        $admin = $this->makeAdmin();
        $this->makeApplicant(['name' => 'Zed Applicant Person']);
        $this->makeEvaluator(['name' => 'Yan Evaluator Person']);
        $this->makeEvaluator(['name' => 'Pat Pending Person', 'status' => AccountStatus::Pending]);

        $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'applicant']))
            ->assertOk()
            ->assertSee('Zed Applicant Person')
            ->assertDontSee('Yan Evaluator Person');

        $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'evaluator']))
            ->assertOk()
            ->assertSee('Yan Evaluator Person')
            ->assertDontSee('Zed Applicant Person');
    }

    public function test_admin_can_approve_and_reject_an_evaluator_request(): void
    {
        $admin = $this->makeAdmin();
        $toApprove = $this->makeEvaluator(['status' => AccountStatus::Pending])->user;
        $toReject = $this->makeEvaluator(['status' => AccountStatus::Pending])->user;

        $this->actingAs($admin)->patch(route('admin.evaluator-requests.approve', $toApprove));
        $this->actingAs($admin)->patch(route('admin.evaluator-requests.reject', $toReject));

        $this->assertSame(AccountStatus::Active, $toApprove->fresh()->status);
        $this->assertSame(AccountStatus::Rejected, $toReject->fresh()->status);
    }

    // ---- scholarships ----------------------------------------------------------------------

    public function test_admin_can_create_a_scholarship_as_a_draft(): void
    {
        $this->actingAs($this->makeAdmin())
            ->post(route('admin.scholarships.store'), [
                'name' => 'Brand New Grant',
                'description' => 'Test grant.',
                'type' => 'academic',
                'slots' => 5,
                'start_date' => now()->addDay()->format('Y-m-d'),
                'deadline' => now()->addMonth()->format('Y-m-d'),
            ])
            ->assertSessionHas('success');

        $scholarship = Scholarship::where('name', 'Brand New Grant')->firstOrFail();
        $this->assertSame('draft', $scholarship->status->value);
    }

    public function test_scholarship_deadline_must_be_after_start_date(): void
    {
        $this->actingAs($this->makeAdmin())
            ->post(route('admin.scholarships.store'), [
                'name' => 'Bad Dates',
                'description' => 'Test.',
                'type' => 'academic',
                'slots' => 5,
                'start_date' => now()->addMonth()->format('Y-m-d'),
                'deadline' => now()->addDay()->format('Y-m-d'),
            ])
            ->assertSessionHasErrors('deadline');
    }

    public function test_admin_can_update_a_scholarship(): void
    {
        $scholarship = $this->makeScholarship();

        $this->actingAs($this->makeAdmin())
            ->put(route('admin.scholarships.update', $scholarship), [
                'name' => 'Updated Name',
                'description' => $scholarship->description,
                'type' => 'academic',
                'slots' => 20,
                'start_date' => now()->subWeek()->format('Y-m-d'),
                'deadline' => now()->addMonth()->format('Y-m-d'),
            ])
            ->assertSessionHas('success');

        $this->assertSame('Updated Name', $scholarship->fresh()->name);
        $this->assertSame(20, $scholarship->fresh()->slots);
    }

    public function test_admin_can_close_a_scholarship(): void
    {
        $scholarship = $this->makeScholarship();

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.scholarships.status', $scholarship), ['status' => 'closed']);

        $this->assertSame('closed', $scholarship->fresh()->status->value);
    }

    public function test_a_scholarship_with_a_passed_deadline_cannot_be_opened(): void
    {
        $scholarship = $this->makeScholarship([
            'status' => 'closed',
            'start_date' => now()->subMonths(2),
            'deadline' => now()->subMonth(),
        ]);

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.scholarships.status', $scholarship), ['status' => 'open'])
            ->assertSessionHas('error');

        $this->assertSame('closed', $scholarship->fresh()->status->value);
    }

    public function test_admin_can_delete_a_scholarship_without_applications(): void
    {
        $scholarship = $this->makeScholarship();

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.scholarships.destroy', $scholarship))
            ->assertRedirect(route('admin.scholarships.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('scholarships', ['id' => $scholarship->id]);
        $this->assertSame(0, ScholarshipRequirement::count());
    }

    public function test_a_scholarship_with_applications_cannot_be_deleted(): void
    {
        $scholarship = $this->makeScholarship();
        $this->makeApplication($scholarship);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.scholarships.destroy', $scholarship))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('scholarships', ['id' => $scholarship->id]);
    }

    public function test_applicants_cannot_delete_scholarships(): void
    {
        $scholarship = $this->makeScholarship();

        $this->actingAs($this->makeApplicant())
            ->delete(route('admin.scholarships.destroy', $scholarship))
            ->assertForbidden();

        $this->assertDatabaseHas('scholarships', ['id' => $scholarship->id]);
    }

    // ---- assigning evaluators --------------------------------------------------------------

    public function test_admin_can_assign_an_evaluator_to_a_submitted_application(): void
    {
        $application = $this->makeApplication($this->makeScholarship());
        $evaluator = $this->makeEvaluator();

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.applications.assign', $application), ['evaluator_id' => $evaluator->id])
            ->assertSessionHas('success');

        $application->refresh();
        $this->assertSame($evaluator->id, (int) $application->assigned_evaluator_id);
        $this->assertSame(ApplicationStatus::UnderEvaluation, $application->status);
        $this->assertGreaterThan(0, AuditLog::count());
    }

    public function test_a_draft_application_cannot_be_assigned(): void
    {
        $application = $this->makeApplication($this->makeScholarship(), ApplicationStatus::Draft);
        $evaluator = $this->makeEvaluator();

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.applications.assign', $application), ['evaluator_id' => $evaluator->id])
            ->assertSessionHas('error');

        $this->assertNull($application->fresh()->assigned_evaluator_id);
    }

    public function test_an_inactive_evaluator_cannot_be_assigned(): void
    {
        $application = $this->makeApplication($this->makeScholarship());
        $evaluator = $this->makeEvaluator(['status' => AccountStatus::Suspended]);

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.applications.assign', $application), ['evaluator_id' => $evaluator->id])
            ->assertSessionHas('error');

        $this->assertNull($application->fresh()->assigned_evaluator_id);
    }

    public function test_the_same_evaluator_cannot_be_assigned_twice_but_can_be_replaced(): void
    {
        $admin = $this->makeAdmin();
        $application = $this->makeApplication($this->makeScholarship());
        $first = $this->makeEvaluator();
        $second = $this->makeEvaluator();

        $this->actingAs($admin)->patch(route('admin.applications.assign', $application), ['evaluator_id' => $first->id]);

        $this->actingAs($admin)
            ->patch(route('admin.applications.assign', $application), ['evaluator_id' => $first->id])
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->patch(route('admin.applications.assign', $application), ['evaluator_id' => $second->id])
            ->assertSessionHas('success');

        $this->assertSame($second->id, (int) $application->fresh()->assigned_evaluator_id);
    }

    public function test_assign_requires_a_real_evaluator(): void
    {
        $application = $this->makeApplication($this->makeScholarship());

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.applications.assign', $application), ['evaluator_id' => 9999])
            ->assertSessionHasErrors('evaluator_id');
    }

    public function test_admin_application_list_hides_drafts_and_filters_by_status(): void
    {
        $scholarship = $this->makeScholarship(['name' => 'Visible Check Scholarship']);
        $this->makeApplication($scholarship, ApplicationStatus::Draft);

        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertOk()
            ->assertDontSee('Visible Check Scholarship');

        $this->makeApplication($scholarship, ApplicationStatus::Submitted);

        $this->actingAs($admin)->get(route('admin.applications.index', ['status' => 'submitted']))
            ->assertOk()
            ->assertSee('Visible Check Scholarship');

        $this->actingAs($admin)->get(route('admin.applications.index', ['status' => 'approved']))
            ->assertOk()
            ->assertDontSee('Visible Check Scholarship');
    }

    // ---- reports ---------------------------------------------------------------------------

    public function test_reports_page_accepts_a_date_range_and_both_report_types(): void
    {
        $admin = $this->makeAdmin();

        foreach (['application', 'evaluation'] as $type) {
            $this->actingAs($admin)
                ->get(route('admin.reports.index', [
                    'type' => $type,
                    'from' => now()->subMonth()->format('Y-m-d'),
                    'to' => now()->format('Y-m-d'),
                ]))
                ->assertOk();
        }
    }

    public function test_report_rejects_an_end_date_before_the_start_date(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.reports.index', [
                'from' => now()->format('Y-m-d'),
                'to' => now()->subWeek()->format('Y-m-d'),
            ]))
            ->assertSessionHasErrors('to');
    }

    public function test_report_print_view_shows_the_period_without_the_admin_layout(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.reports.print', [
                'type' => 'application',
                'from' => '2026-01-01',
                'to' => '2026-01-31',
            ]))
            ->assertOk()
            ->assertSee('Jan 01, 2026')
            ->assertSee('Jan 31, 2026')
            ->assertSee('window.print()', false);
    }

    public function test_report_can_be_exported_as_csv(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.reports.export', ['type' => 'application']))
            ->assertOk()
            ->assertDownload();
    }

    public function test_applicants_cannot_print_or_export_reports(): void
    {
        $applicant = $this->makeApplicant();

        $this->actingAs($applicant)->get(route('admin.reports.print'))->assertForbidden();
        $this->actingAs($applicant)->get(route('admin.reports.export'))->assertForbidden();
    }
}