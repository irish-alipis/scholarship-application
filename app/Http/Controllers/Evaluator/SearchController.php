<?php

namespace App\Http\Controllers\Evaluator;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Evaluation;
use App\Models\Scholarship;
use App\Support\SidebarPages;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The search bar in the evaluator header. One box searches what the evaluator owns:
 * the applications assigned to them, their evaluations and the scholarships those applications belong to.
 */
class SearchController extends Controller
{
    private const LIMIT = 8;

    public function __invoke(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']]);

        $term = trim((string) $request->query('q', ''));
        $evaluator = $request->user()->evaluator;

        $pages = SidebarPages::search(Role::Evaluator, $term);
        $applications = collect();
        $evaluations = collect();
        $scholarships = collect();

        if ($evaluator && mb_strlen($term) >= 2) {
            $like = "%{$term}%";
            $slug = '%'.str_replace(' ', '_', strtolower($term)).'%';

            $applications = Application::query()
                ->with(['applicant.user', 'scholarship'])
                ->where('assigned_evaluator_id', $evaluator->id)
                ->whereIn('status', [
                    ApplicationStatus::UnderEvaluation->value,
                    ApplicationStatus::Approved->value,
                    ApplicationStatus::Rejected->value,
                ])
                ->where(fn ($q) => $q
                    ->whereHas('applicant.user', fn ($u) => $u->where('name', 'like', $like))
                    ->orWhereHas('applicant', fn ($a) => $a->where('student_no', 'like', $like)->orWhere('course', 'like', $like))
                    ->orWhereHas('scholarship', fn ($s) => $s->where('name', 'like', $like))
                    ->orWhere('status', 'like', $slug))
                ->latest()
                ->limit(self::LIMIT)
                ->get();

            $evaluations = Evaluation::query()
                ->with(['application.scholarship', 'application.applicant.user'])
                ->where('evaluator_id', $evaluator->id)
                ->where(fn ($q) => $q->where('remarks', 'like', $like)
                    ->orWhere('decision', 'like', $slug)
                    ->orWhereHas('application.scholarship', fn ($s) => $s->where('name', 'like', $like))
                    ->orWhereHas('application.applicant.user', fn ($u) => $u->where('name', 'like', $like)))
                ->latest()
                ->limit(self::LIMIT)
                ->get();

            $scholarships = Scholarship::query()
                ->whereHas('applications', fn ($q) => $q->where('assigned_evaluator_id', $evaluator->id))
                ->withCount(['applications as my_applications_count' => fn ($q) => $q->where('assigned_evaluator_id', $evaluator->id)])
                ->where(fn ($q) => $q->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('type', 'like', $slug))
                ->orderBy('name')
                ->limit(self::LIMIT)
                ->get();
        }

        return view('evaluator.search.result', [
            'term' => $term,
            'tooShort' => $term !== '' && mb_strlen($term) < 2,
            'hasProfile' => $evaluator !== null,
            'pages' => $pages,
            'applications' => $applications,
            'evaluations' => $evaluations,
            'scholarships' => $scholarships,
        ]);
    }
}
