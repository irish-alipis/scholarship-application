<?php

namespace App\Http\Controllers\Evaluator;

use App\Http\Controllers\Controller;
use App\Models\Evaluator;
use App\Reports\EvaluationReport;
use App\Reports\ReportGeneratorInterface;
use App\Services\EvaluationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly EvaluationService $evaluations,
    ) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = Carbon::parse($validated['from'] ?? now()->subDays(30))->startOfDay();
        $to = Carbon::parse($validated['to'] ?? now())->endOfDay();

        $user = $request->user();
        $evaluator = $user->evaluator;
        $report = $this->makeReport($evaluator);

        return view('evaluator.reports.evaluations', [
            'title' => $report->getTitle(),
            'rows' => $evaluator ? $report->generate($from, $to) : [],
            'summary' => $this->evaluations->getReportSummary($user, $from, $to),
            'from' => $from,
            'to' => $to,
        ]);
    }

    private function makeReport(?Evaluator $evaluator): ReportGeneratorInterface
    {
        return new EvaluationReport($evaluator);
    }
}
