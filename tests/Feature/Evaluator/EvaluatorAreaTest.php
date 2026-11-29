<?php

namespace Tests\Feature\Evaluator;

use App\Enums\AccountStatus;
use App\Enums\Action;
use App\Enums\ApplicationStatus;
use App\Enums\Decision;
use App\Enums\EligibilityResult;
use App\Enums\EntityType;
use App\Enums\RequirementCondition;
use App\Enums\RequirementType;
use App\Enums\Role;
use App\Models\Applicant;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\AuditLog;
use App\Models\Evaluation;
use App\Models\Evaluator;
use App\Models\Notification;
use App\Models\Scholarship;
use App\Models\User;
use App\Reports\EvaluationReport;
use App\Reports\ReportGeneratorInterface;
use App\Services\AuditLogger;
use App\Services\EvaluationService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class EvaluatorAreaTest extends TestCase
{
    use RefreshDatabase;

    private function makeEvaluator(string $name = 'Dr. Evaluator', string $employeeNo = 'EMP-101'): User
    {
        $user = User::factory()->create([
            'name' => $name,
            'role' => Role::Evaluator,
            'status' => AccountStatus::Active,
        ]);

        Evaluator::create([
            'user_id' => $user->id,
            'employee_no' => $employeeNo,
        ]);

        return $user->fresh('evaluator');
    }

    private function makeApplicant(string $name = 'Juan Applicant', array $profile = []): User
    {
        $user = User::factory()->create([
            'name' => $name,
            'role' => Role::Applicant,
            'status' => AccountStatus::Active,
        ]);

        Applicant::create(array_merge([
            'user_id' => $user->id,
            'student_no' => '2025-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
            'course' => 'BSIT',
            'gwa' => 1.50,
            'annual_family_income' => 120000,
            'year_level' => 3,
        ], $profile));

        return $user->fresh('applicant');
    }

    private function makeScholarship(int $slots = 5): Scholarship
    {
        $scholarship = Scholarship::create([
            'name' => 'Presidential Merit Grant',
            'description' => 'Merit-based scholarship.',
            'type' => 'academic',
            'slots' => $slots,
            'start_date' => now()->subWeek(),
            'deadline' => now()->addMonth(),
            'status' => 'open',
        ]);

        $scholarship->requirements()->create([
            'requirement_type' => RequirementType::Gwa,
            'requirement_condition' => RequirementCondition::LessThanOrEqual,
            'required_value' => 2.00,
        ]);

        $scholarship->requiredDocuments()->create([
            'name' => 'Grade Report',
            'is_required' => true,
        ]);

        return $scholarship;
    }

    private function makeAssignedApplication(
        User $evaluatorUser,
        User $applicantUser,
        Scholarship $scholarship,
        ApplicationStatus $status = ApplicationStatus::UnderEvaluation,
        EligibilityResult $eligibility = EligibilityResult::Eligible,
        ?string $reasons = null
    ): Application {
        $application = Application::create([
            'applicant_id' => $applicantUser->applicant->id,
            'scholarship_id' => $scholarship->id,
        ]);

        $application->forceFill([
            'assigned_evaluator_id' => $evaluatorUser->evaluator->id,
            'assigned_at' => now()->subDay(),
            'status' => $status,
            'eligibility_result' => $eligibility,
            'eligibility_reasons' => $reasons,
            'gwa' => $applicantUser->applicant->gwa,
            'annual_family_income' => $applicantUser->applicant->annual_family_income,
            'year_level' => $applicantUser->applicant->year_level,
            'submitted_at' => now()->subDays(2),
            'decided_at' => in_array($status, [ApplicationStatus::Approved, ApplicationStatus::Rejected], true) ? now() : null,
        ])->save();

        return $application->fresh();
    }

    public function test_non_evaluator_roles_cannot_reach_evaluator_routes(): void
    {
        $applicant = $this->makeApplicant();
        $admin = User::factory()->create(['role' => Role::Admin, 'status' => AccountStatus::Active]);
        $evaluator = $this->makeEvaluator();
        $application = $this->makeAssignedApplication($evaluator, $applicant, $this->makeScholarship());

        $urls = [
            route('evaluator.dashboard'),
            route('evaluator.applications.index'),
            route('evaluator.applications.show', $application),
            route('evaluator.applications.evaluate', $application),
            route('evaluator.evaluations.index'),
            route('evaluator.reports.evaluations'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($applicant)->get($url)->assertForbidden();
            $this->actingAs($admin)->get($url)->assertForbidden();
        }

        $this->actingAs($applicant)
            ->post(route('evaluator.applications.decide', $application), [
                'score' => 90,
                'decision' => 'approved',
            ])
            ->assertForbidden();
    }

    public function test_evaluator_dashboard_shows_zero_counts_and_zero_progress_when_nothing_assigned(): void
    {
        $evaluator = $this->makeEvaluator();

        $this->actingAs($evaluator)
            ->get(route('evaluator.dashboard'))
            ->assertOk()
            ->assertSee('Evaluator Dashboard')
            ->assertSee('Review and manage your assigned scholarship applications.')
            ->assertSee('0%')
            ->assertSee('Evaluation Reminder')
            ->assertDontSee('/admin')
            ->assertDontSee('/applicant');
    }

    public function test_dashboard_counts_and_progress_are_calculated_accurately(): void
    {
        $evaluator = $this->makeEvaluator('Dr. One', 'EMP-01');
        $otherEvaluator = $this->makeEvaluator('Dr. Two', 'EMP-02');
        $scholarship = $this->makeScholarship();

        // 1 pending + 2 completed for $evaluator => 3 total, 67% progress
        $this->makeAssignedApplication($evaluator, $this->makeApplicant('Pending Student'), $scholarship, ApplicationStatus::UnderEvaluation);

        $approvedApp = $this->makeAssignedApplication($evaluator, $this->makeApplicant('Approved Student'), $scholarship, ApplicationStatus::Approved);
        Evaluation::unguarded(fn () => Evaluation::create([
            'application_id' => $approvedApp->id,
            'evaluator_id' => $evaluator->evaluator->id,
            'score' => 91,
            'decision' => Decision::Approved,
            'is_finalized' => true,
            'evaluated_at' => now(),
        ]));

        $rejectedApp = $this->makeAssignedApplication($evaluator, $this->makeApplicant('Rejected Student'), $scholarship, ApplicationStatus::Rejected);
        Evaluation::unguarded(fn () => Evaluation::create([
            'application_id' => $rejectedApp->id,
            'evaluator_id' => $evaluator->evaluator->id,
            'score' => 55,
            'decision' => Decision::Rejected,
            'rejection_reason' => 'Low GWA',
            'is_finalized' => true,
            'evaluated_at' => now(),
        ]));

        // Application assigned to another evaluator must not count
        $this->makeAssignedApplication($otherEvaluator, $this->makeApplicant('Other Student'), $scholarship, ApplicationStatus::UnderEvaluation);

        $progress = app(EvaluationService::class)->getProgress($evaluator);

        $this->assertSame(['pending' => 1, 'completed' => 2, 'total' => 3, 'progress' => 67], $progress);
        $this->assertSame(1, $evaluator->evaluator->pendingCount());

        $this->actingAs($evaluator)
            ->get(route('evaluator.dashboard'))
            ->assertOk()
            ->assertSee('67%')
            ->assertSee('Pending Student')
            ->assertDontSee('Other Student');
    }

    public function test_evaluator_cannot_view_or_decide_another_evaluators_application(): void
    {
        Storage::fake('local');
        $owner = $this->makeEvaluator('Owner Eval', 'EMP-201');
        $stranger = $this->makeEvaluator('Stranger Eval', 'EMP-202');
        $applicant = $this->makeApplicant();
        $scholarship = $this->makeScholarship();
        $application = $this->makeAssignedApplication($owner, $applicant, $scholarship);

        $requiredDoc = $scholarship->requiredDocuments()->first();
        $path = UploadedFile::fake()->create('grades.pdf', 20, 'application/pdf')->store('application-documents', 'local');
        $doc = ApplicationDocument::create([
            'application_id' => $application->id,
            'required_document_id' => $requiredDoc->id,
            'file_name' => 'grades.pdf',
            'file_path' => $path,
            'uploaded_at' => now(),
        ]);

        $this->actingAs($stranger)->get(route('evaluator.applications.show', $application))->assertForbidden();
        $this->actingAs($stranger)->get(route('evaluator.applications.evaluate', $application))->assertForbidden();
        $this->actingAs($stranger)->get(route('evaluator.documents.show', $doc))->assertForbidden();
        $this->actingAs($stranger)->post(route('evaluator.applications.decide', $application), [
            'score' => 85,
            'decision' => 'approved',
        ])->assertForbidden();

        $this->assertSame(ApplicationStatus::UnderEvaluation, $application->fresh()->status);
    }

    public function test_review_page_displays_submission_snapshot_eligibility_and_document_completeness(): void
    {
        Storage::fake('local');
        $evaluator = $this->makeEvaluator();
        $applicant = $this->makeApplicant('Snapshot Student', ['gwa' => 1.50, 'annual_family_income' => 150000, 'year_level' => 3]);
        $scholarship = $this->makeScholarship();
        $application = $this->makeAssignedApplication($evaluator, $applicant, $scholarship);

        // Mutate live profile after submission; review page must still display snapshot values
        $applicant->applicant->update(['gwa' => 3.50]);

        $requiredDoc = $scholarship->requiredDocuments()->first();
        $path = UploadedFile::fake()->create('grades.pdf', 20, 'application/pdf')->store('application-documents', 'local');
        $doc = ApplicationDocument::create([
            'application_id' => $application->id,
            'required_document_id' => $requiredDoc->id,
            'file_name' => 'grades.pdf',
            'file_path' => $path,
            'uploaded_at' => now(),
        ]);

        $this->actingAs($evaluator)
            ->get(route('evaluator.applications.show', $application))
            ->assertOk()
            ->assertSee('Snapshot Student')
            ->assertSee('1.50')
            ->assertDontSee('3.50')
            ->assertSee('All Required Present')
            ->assertSee('grades.pdf')
            ->assertSee('Proceed to Evaluation Form');

        $this->actingAs($evaluator)
            ->get(route('evaluator.documents.show', $doc))
            ->assertOk();
    }

    public function test_approve_finalizes_evaluation_writes_audit_log_and_notifies_applicant(): void
    {
        $evaluator = $this->makeEvaluator();
        $applicant = $this->makeApplicant('Maria Approved');
        $scholarship = $this->makeScholarship(slots: 2);
        $application = $this->makeAssignedApplication($evaluator, $applicant, $scholarship);

        $this->actingAs($evaluator)
            ->post(route('evaluator.applications.decide', $application), [
                'score' => 94,
                'remarks' => 'Strong academic standing.',
                'decision' => 'approved',
            ])
            ->assertRedirect();

        $application->refresh();
        $evaluation = $application->evaluation;

        $this->assertSame(ApplicationStatus::Approved, $application->status);
        $this->assertNotNull($application->decided_at);
        $this->assertNotNull($evaluation);
        $this->assertTrue($evaluation->isFinalized());
        $this->assertSame(94, $evaluation->score);
        $this->assertSame(Decision::Approved, $evaluation->decision);
        $this->assertSame('Strong academic standing.', $evaluation->remarks);
        $this->assertNotNull($evaluation->evaluated_at);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $evaluator->id,
            'action' => Action::Approved->value,
            'entity_type' => EntityType::Evaluation->value,
            'entity_id' => $evaluation->id,
        ]);

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $applicant->id,
            'application_id' => $application->id,
            'title' => 'Application approved',
        ]);
    }

    public function test_reject_requires_reason_and_writes_audit_log_and_notification_when_valid(): void
    {
        $evaluator = $this->makeEvaluator();
        $applicant = $this->makeApplicant('Pedro Rejected');
        $scholarship = $this->makeScholarship();
        $application = $this->makeAssignedApplication($evaluator, $applicant, $scholarship);

        // Missing rejection reason fails HTTP validation
        $this->actingAs($evaluator)
            ->post(route('evaluator.applications.decide', $application), [
                'score' => 50,
                'decision' => 'rejected',
                'rejection_reason' => '   ',
            ])
            ->assertSessionHasErrors('rejection_reason');

        $this->assertSame(ApplicationStatus::UnderEvaluation, $application->fresh()->status);

        // Service-level guard also rejects empty reason (BR-09)
        try {
            app(EvaluationService::class)->reject($application, $evaluator, 50, '   ', 'Notes');
            $this->fail('Expected empty rejection reason to throw DomainException.');
        } catch (DomainException) {
            $this->addToAssertionCount(1);
        }

        // Valid rejection succeeds
        $this->actingAs($evaluator)
            ->post(route('evaluator.applications.decide', $application), [
                'score' => 50,
                'remarks' => 'Reviewed records carefully.',
                'decision' => 'rejected',
                'rejection_reason' => 'GWA exceeds maximum threshold.',
            ])
            ->assertRedirect();

        $application->refresh();
        $evaluation = $application->evaluation;

        $this->assertSame(ApplicationStatus::Rejected, $application->status);
        $this->assertTrue($evaluation->isFinalized());
        $this->assertSame('GWA exceeds maximum threshold.', $evaluation->rejection_reason);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $evaluator->id,
            'action' => Action::Rejected->value,
            'entity_type' => EntityType::Evaluation->value,
            'entity_id' => $evaluation->id,
        ]);

        $notification = Notification::where('user_id', $applicant->id)->firstOrFail();
        $this->assertStringContainsString('GWA exceeds maximum threshold.', $notification->message);
    }

    public function test_score_outside_zero_to_one_hundred_is_rejected(): void
    {
        $evaluator = $this->makeEvaluator();
        $applicant = $this->makeApplicant();
        $application = $this->makeAssignedApplication($evaluator, $applicant, $this->makeScholarship());

        $this->actingAs($evaluator)
            ->post(route('evaluator.applications.decide', $application), [
                'score' => 105,
                'decision' => 'approved',
            ])
            ->assertSessionHasErrors('score');

        $this->actingAs($evaluator)
            ->post(route('evaluator.applications.decide', $application), [
                'score' => -5,
                'decision' => 'approved',
            ])
            ->assertSessionHasErrors('score');

        $this->assertSame(ApplicationStatus::UnderEvaluation, $application->fresh()->status);
    }

    public function test_approve_fails_when_scholarship_has_no_available_slots(): void
    {
        $evaluator = $this->makeEvaluator();
        $scholarship = $this->makeScholarship(slots: 1);

        // Fill the single slot
        $this->makeAssignedApplication($evaluator, $this->makeApplicant('First Winner'), $scholarship, ApplicationStatus::Approved);

        // Second application cannot be approved (BR-10)
        $secondApp = $this->makeAssignedApplication($evaluator, $this->makeApplicant('Second Candidate'), $scholarship);

        $this->actingAs($evaluator)
            ->post(route('evaluator.applications.decide', $secondApp), [
                'score' => 95,
                'decision' => 'approved',
            ])
            ->assertSessionHas('error', 'This scholarship has no available slots.');

        $this->assertSame(ApplicationStatus::UnderEvaluation, $secondApp->fresh()->status);
        $this->assertNull($secondApp->fresh()->evaluation);
        $this->assertSame(0, AuditLog::count());
        $this->assertSame(0, Notification::count());
    }

    public function test_finalized_evaluation_cannot_be_re_decided_and_renders_read_only(): void
    {
        $evaluator = $this->makeEvaluator();
        $applicant = $this->makeApplicant();
        $application = $this->makeAssignedApplication($evaluator, $applicant, $this->makeScholarship());

        app(EvaluationService::class)->approve($application, $evaluator, 89, 'Initial approval');

        $this->actingAs($evaluator)
            ->get(route('evaluator.applications.evaluate', $application))
            ->assertOk()
            ->assertSee('Evaluation Finalized')
            ->assertDontSee('Finalize Evaluation');

        $this->actingAs($evaluator)
            ->post(route('evaluator.applications.decide', $application), [
                'score' => 40,
                'decision' => 'rejected',
                'rejection_reason' => 'Attempted override',
            ])
            ->assertSessionHas('error');

        $this->assertSame(ApplicationStatus::Approved, $application->fresh()->status);
        $this->assertSame(89, $application->evaluation->fresh()->score);
    }

    public function test_failed_step_in_decision_rolls_back_the_entire_transaction(): void
    {
        $evaluator = $this->makeEvaluator();
        $applicant = $this->makeApplicant();
        $application = $this->makeAssignedApplication($evaluator, $applicant, $this->makeScholarship());

        $failingAudit = new class extends AuditLogger
        {
            public function log(User $user, Action $action, EntityType $entityType, ?int $entityId, ?string $details = null): AuditLog
            {
                throw new RuntimeException('Simulated audit failure');
            }
        };
        $this->app->instance(AuditLogger::class, $failingAudit);

        try {
            app(EvaluationService::class)->approve($application, $evaluator, 90, 'Should roll back');
            $this->fail('Expected simulated audit failure to abort transaction.');
        } catch (RuntimeException) {
            $this->addToAssertionCount(1);
        }

        $this->assertSame(ApplicationStatus::UnderEvaluation, $application->fresh()->status);
        $this->assertNull($application->fresh()->decided_at);
        $this->assertSame(0, Evaluation::count());
        $this->assertSame(0, AuditLog::count());
        $this->assertSame(0, Notification::count());
    }

    public function test_completed_evaluations_and_evaluation_report_work_end_to_end(): void
    {
        $evaluator = $this->makeEvaluator('Dr. Report', 'EMP-301');
        $otherEvaluator = $this->makeEvaluator('Dr. Other', 'EMP-302');
        $scholarship = $this->makeScholarship();

        $app1 = $this->makeAssignedApplication($evaluator, $this->makeApplicant('Alice Evaluated'), $scholarship);
        $eval1 = app(EvaluationService::class)->approve($app1, $evaluator, 92, 'Great candidate');

        $app2 = $this->makeAssignedApplication($otherEvaluator, $this->makeApplicant('Bob Other'), $scholarship);
        app(EvaluationService::class)->reject($app2, $otherEvaluator, 50, 'GWA too high', 'Notes');

        // Completed evaluations list & detail
        $this->actingAs($evaluator)
            ->get(route('evaluator.evaluations.index'))
            ->assertOk()
            ->assertSee('Alice Evaluated')
            ->assertDontSee('Bob Other');

        $this->actingAs($evaluator)
            ->get(route('evaluator.evaluations.show', $eval1))
            ->assertOk()
            ->assertSee('Great candidate')
            ->assertSee('92 / 100');

        // EvaluationReport implements ReportGeneratorInterface and scopes to evaluator when provided
        $report = new EvaluationReport($evaluator->evaluator);
        $this->assertInstanceOf(ReportGeneratorInterface::class, $report);
        $this->assertSame('Evaluation Report', $report->getTitle());

        $rows = $report->generate(now()->subDay(), now()->addDay());
        $this->assertCount(1, $rows);
        $this->assertSame('Alice Evaluated', $rows[0]['Applicant']);
        $this->assertSame(92, $rows[0]['Score']);

        // Report screen renders summary and table
        $this->actingAs($evaluator)
            ->get(route('evaluator.reports.evaluations'))
            ->assertOk()
            ->assertSee('Evaluation Report')
            ->assertSee('Alice Evaluated')
            ->assertDontSee('Bob Other');
    }
}
