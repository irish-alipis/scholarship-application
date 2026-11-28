<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Enums\Decision;
use App\Models\Applicant;
use App\Models\Application;
use App\Models\Evaluation;
use App\Models\Evaluator;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class EvaluationService
{
    public function __construct(
        private readonly ApplicationService $applications,
    ) {}

    /** Resolve the Evaluator profile for an evaluator user. */
    public function resolveEvaluator(User $user): Evaluator
    {
        $evaluator = $user->evaluator;

        if (! $evaluator) {
            throw new DomainException('No evaluator profile is associated with this account.');
        }

        return $evaluator;
    }

    /**
     * Paginated applications assigned to this evaluator, pending reviews first.
     *
     * @param  array{q?:?string,status?:?string,eligibility?:?string,sort?:?string,direction?:?string}  $filters
     */
    public function getAssignedApplications(User $user, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $evaluator = $user->evaluator;

        if (! $evaluator) {
            return Application::query()->whereRaw('1 = 0')->paginate($perPage);
        }

        $query = $this->assignedQuery($evaluator)
            ->when($filters['q'] ?? null, function (Builder $builder, string $term): void {
                $builder->where(function (Builder $q) use ($term): void {
                    $q->whereHas('applicant.user', fn (Builder $u) => $u->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('applicant', fn (Builder $a) => $a->where('student_no', 'like', "%{$term}%"))
                        ->orWhereHas('scholarship', fn (Builder $s) => $s->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($filters['status'] ?? null, function (Builder $builder, string $status): void {
                if ($status === 'pending') {
                    $builder->where('applications.status', ApplicationStatus::UnderEvaluation->value);
                } elseif ($status === 'completed') {
                    $builder->whereIn('applications.status', [
                        ApplicationStatus::Approved->value,
                        ApplicationStatus::Rejected->value,
                    ]);
                } else {
                    $builder->where('applications.status', $status);
                }
            })
            ->when($filters['eligibility'] ?? null, function (Builder $builder, string $eligibility): void {
                $builder->where('applications.eligibility_result', $eligibility);
            });

        $this->applyOrdering($query, $filters['sort'] ?? null, $filters['direction'] ?? 'asc');

        return $query->paginate($perPage)->withQueryString();
    }

    /** Pending evaluations assigned to this evaluator. */
    public function getPendingEvaluations(User $user): Collection
    {
        $evaluator = $user->evaluator;

        if (! $evaluator) {
            return collect();
        }

        return $this->assignedQuery($evaluator)
            ->where('applications.status', ApplicationStatus::UnderEvaluation->value)
            ->orderBy('applications.assigned_at')
            ->get();
    }

    /**
     * Completed (finalized) evaluations performed by this evaluator.
     *
     * @param  array{q?:?string,decision?:?string}  $filters
     */
    public function getCompletedEvaluations(User $user, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $evaluator = $user->evaluator;

        if (! $evaluator) {
            return Evaluation::query()->whereRaw('1 = 0')->paginate($perPage);
        }

        return Evaluation::query()
            ->with(['application.applicant.user', 'application.scholarship'])
            ->where('evaluator_id', $evaluator->id)
            ->where('is_finalized', true)
            ->when($filters['q'] ?? null, function (Builder $builder, string $term): void {
                $builder->whereHas('application', function (Builder $appQuery) use ($term): void {
                    $appQuery->whereHas('applicant.user', fn (Builder $u) => $u->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('applicant', fn (Builder $a) => $a->where('student_no', 'like', "%{$term}%"))
                        ->orWhereHas('scholarship', fn (Builder $s) => $s->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($filters['decision'] ?? null, function (Builder $builder, string $decision): void {
                $builder->where('decision', $decision);
            })
            ->latest('evaluated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Dashboard counts and completion percentage for the evaluator.
     *
     * @return array{pending:int,completed:int,total:int,progress:int}
     */
    public function getProgress(User $user): array
    {
        $evaluator = $user->evaluator;

        if (! $evaluator) {
            return [
                'pending' => 0,
                'completed' => 0,
                'total' => 0,
                'progress' => 0,
            ];
        }

        $pending = $evaluator->pendingCount();
        $completed = $evaluator->assignedApplications()
            ->whereIn('status', [
                ApplicationStatus::Approved->value,
                ApplicationStatus::Rejected->value,
            ])
            ->count();

        $total = $pending + $completed;
        $progress = $total > 0 ? (int) round(($completed / $total) * 100) : 0;

        return [
            'pending' => $pending,
            'completed' => $completed,
            'total' => $total,
            'progress' => $progress,
        ];
    }

    /**
     * Per-requirement met/not-met breakdown using the application's submission snapshot.
     *
     * @return list<array{description:string,met:bool,reason:?string}>
     */
    public function getRequirementBreakdown(Application $application): array
    {
        $snapshotApplicant = new Applicant([
            'gwa' => $application->gwa ?? $application->applicant?->gwa,
            'annual_family_income' => $application->annual_family_income ?? $application->applicant?->annual_family_income,
            'year_level' => $application->year_level ?? $application->applicant?->year_level,
        ]);

        $items = [];

        foreach ($application->scholarship->requirements as $requirement) {
            $rule = $requirement->toRule();
            $met = $rule->evaluate($snapshotApplicant);

            $items[] = [
                'description' => $rule->describe(),
                'met' => $met,
                'reason' => $met ? null : $rule->getFailureReason(),
            ];
        }

        return $items;
    }

    /**
     * Summary counts for the evaluator report within the date range.
     *
     * @return array{approved:int,rejected:int,pending:int,total_decided:int}
     */
    public function getReportSummary(User $user, Carbon $from, Carbon $to): array
    {
        $evaluator = $user->evaluator;

        if (! $evaluator) {
            return [
                'approved' => 0,
                'rejected' => 0,
                'pending' => 0,
                'total_decided' => 0,
            ];
        }

        $base = Evaluation::query()
            ->where('evaluator_id', $evaluator->id)
            ->where('is_finalized', true)
            ->whereBetween('evaluated_at', [$from, $to]);

        $approved = (clone $base)->where('decision', Decision::Approved->value)->count();
        $rejected = (clone $base)->where('decision', Decision::Rejected->value)->count();

        return [
            'approved' => $approved,
            'rejected' => $rejected,
            'pending' => $evaluator->pendingCount(),
            'total_decided' => $approved + $rejected,
        ];
    }

    /** Approve an assigned application atomically. */
    public function approve(Application $application, User $actor, int $score, ?string $remarks = null): Evaluation
    {
        $evaluator = $this->resolveEvaluator($actor);

        return $this->applications->recordDecision(
            $application,
            $evaluator,
            $score,
            Decision::Approved,
            $remarks,
            null,
            $actor
        );
    }

    /** Reject an assigned application atomically (reason required by BR-09). */
    public function reject(
        Application $application,
        User $actor,
        int $score,
        string $rejectionReason,
        ?string $remarks = null
    ): Evaluation {
        $evaluator = $this->resolveEvaluator($actor);

        return $this->applications->recordDecision(
            $application,
            $evaluator,
            $score,
            Decision::Rejected,
            $remarks,
            $rejectionReason,
            $actor
        );
    }

    private function assignedQuery(Evaluator $evaluator): Builder
    {
        return Application::query()
            ->select('applications.*')
            ->with(['applicant.user', 'scholarship', 'evaluation'])
            ->where('applications.assigned_evaluator_id', $evaluator->id)
            ->whereIn('applications.status', [
                ApplicationStatus::UnderEvaluation->value,
                ApplicationStatus::Approved->value,
                ApplicationStatus::Rejected->value,
            ]);
    }

    private function applyOrdering(Builder $query, ?string $sort, string $direction): void
    {
        $dir = strtolower($direction) === 'desc' ? 'desc' : 'asc';

        if ($sort === 'applicant') {
            $query->join('applicants', 'applications.applicant_id', '=', 'applicants.id')
                ->join('users', 'applicants.user_id', '=', 'users.id')
                ->orderBy('users.name', $dir)
                ->orderByRaw('CASE WHEN applications.status = ? THEN 0 ELSE 1 END', [ApplicationStatus::UnderEvaluation->value]);

            return;
        }

        $query->orderByRaw('CASE WHEN applications.status = ? THEN 0 ELSE 1 END', [ApplicationStatus::UnderEvaluation->value])
            ->orderByDesc('applications.assigned_at')
            ->orderByDesc('applications.id');
    }
}
