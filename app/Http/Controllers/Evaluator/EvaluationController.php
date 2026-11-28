<?php

namespace App\Http\Controllers\Evaluator;

use App\Enums\ApplicationStatus;
use App\Enums\Decision;
use App\Http\Controllers\Controller;
use App\Http\Requests\Evaluator\StoreEvaluationRequest;
use App\Models\Application;
use App\Models\Evaluation;
use App\Services\EvaluationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use InvalidArgumentException;

class EvaluationController extends Controller
{
    public function __construct(
        private readonly EvaluationService $evaluations,
    ) {}

    /** Completed evaluations list for the authenticated evaluator. */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'decision' => ['nullable', 'in:'.implode(',', array_column(Decision::cases(), 'value'))],
        ]);

        return view('evaluator.evaluations.index', [
            'evaluations' => $this->evaluations->getCompletedEvaluations($request->user(), $filters, 10),
            'filters' => $filters,
        ]);
    }

    /** Evaluation decision form (or read-only summary if already finalized). */
    public function create(Application $application): View
    {
        Gate::authorize('evaluate', $application);

        $application->load(['applicant.user', 'scholarship', 'evaluation']);

        $isFinalized = ($application->evaluation?->isFinalized() ?? false)
            || $application->status !== ApplicationStatus::UnderEvaluation;

        return view('evaluator.evaluations.create', [
            'application' => $application,
            'evaluation' => $application->evaluation,
            'isFinalized' => $isFinalized,
        ]);
    }

    /** Record and finalize the evaluator's decision atomically. */
    public function store(StoreEvaluationRequest $request, Application $application): RedirectResponse
    {
        Gate::authorize('evaluate', $application);

        $data = $request->validated();
        $decision = Decision::from($data['decision']);
        $score = (int) $data['score'];
        $remarks = $data['remarks'] ?? null;

        try {
            $evaluation = $decision === Decision::Approved
                ? $this->evaluations->approve($application, $request->user(), $score, $remarks)
                : $this->evaluations->reject(
                    $application,
                    $request->user(),
                    $score,
                    (string) ($data['rejection_reason'] ?? ''),
                    $remarks
                );
        } catch (DomainException|InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('evaluator.evaluations.show', $evaluation)
            ->with('success', 'Evaluation finalized successfully.');
    }

    /** Read-only detail view for a completed evaluation. */
    public function show(Evaluation $evaluation): View
    {
        Gate::authorize('evaluate', $evaluation->application);

        $evaluation->load([
            'application.applicant.user',
            'application.scholarship',
            'evaluator.user',
        ]);

        return view('evaluator.evaluations.show', [
            'evaluation' => $evaluation,
            'application' => $evaluation->application,
        ]);
    }
}
