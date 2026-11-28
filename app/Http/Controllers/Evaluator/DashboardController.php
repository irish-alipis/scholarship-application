<?php

namespace App\Http\Controllers\Evaluator;

use App\Http\Controllers\Controller;
use App\Services\EvaluationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly EvaluationService $evaluations,
    ) {}

    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'sort' => ['nullable', 'in:applicant'],
            'direction' => ['nullable', 'in:asc,desc'],
        ]);

        $user = $request->user();

        return view('evaluator.dashboard', [
            'progress' => $this->evaluations->getProgress($user),
            'applications' => $this->evaluations->getAssignedApplications($user, $filters, 10),
            'sort' => $filters['sort'] ?? null,
            'direction' => $filters['direction'] ?? 'asc',
        ]);
    }
}
