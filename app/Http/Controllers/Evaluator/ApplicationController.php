<?php

namespace App\Http\Controllers\Evaluator;

use App\Enums\EligibilityResult;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Services\EvaluationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    public function __construct(
        private readonly EvaluationService $evaluations,
    ) {}

    /** Assigned applications list for the authenticated evaluator. */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,completed,under_evaluation,approved,rejected'],
            'eligibility' => ['nullable', 'in:'.implode(',', array_column(EligibilityResult::cases(), 'value'))],
            'sort' => ['nullable', 'in:applicant'],
            'direction' => ['nullable', 'in:asc,desc'],
        ]);

        return view('evaluator.applications.index', [
            'applications' => $this->evaluations->getAssignedApplications($request->user(), $filters, 10),
            'filters' => $filters,
        ]);
    }

    /** Application review page: snapshot data, criteria breakdown, documents, and completeness. */
    public function show(Application $application): View
    {
        Gate::authorize('evaluate', $application);

        $application->load([
            'applicant.user',
            'scholarship.requirements',
            'scholarship.requiredDocuments',
            'documents.requiredDocument',
            'evaluation',
        ]);

        $uploadedByRequirement = $application->documents->keyBy('required_document_id');
        $documentChecklist = $application->scholarship->requiredDocuments->map(function ($requiredDocument) use ($uploadedByRequirement): array {
            $uploaded = $uploadedByRequirement->get($requiredDocument->id);

            return [
                'requiredDocument' => $requiredDocument,
                'document' => $uploaded,
                'present' => $uploaded !== null,
            ];
        });

        return view('evaluator.applications.show', [
            'application' => $application,
            'requirementsBreakdown' => $this->evaluations->getRequirementBreakdown($application),
            'documentChecklist' => $documentChecklist,
            'hasCompleteDocuments' => $application->hasCompleteDocuments(),
        ]);
    }

    /** Stream an uploaded document for an application assigned to this evaluator. */
    public function document(ApplicationDocument $document): StreamedResponse
    {
        Gate::authorize('evaluate', $document->application);

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->response($document->file_path, $document->file_name);
    }
}
