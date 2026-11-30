<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Scholarship;
use App\Models\User;
use App\Support\SidebarPages;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The search bar in the admin header. One box searches everything an admin manages:
 * pages in the sidebar, users, scholarships, applications and audit log entries.
 */
class SearchController extends Controller
{
    private const LIMIT = 8;

    public function __invoke(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']]);

        $term = trim((string) $request->query('q', ''));

        $pages = [];
        $users = collect();
        $scholarships = collect();
        $applications = collect();
        $logs = collect();

        if (mb_strlen($term) >= 2) {
            $pages = SidebarPages::search(Role::Admin, $term);

            $like = "%{$term}%";
            $slug = '%'.str_replace(' ', '_', strtolower($term)).'%'; // "under evaluation" -> under_evaluation

            $users = User::query()
                ->where(fn ($q) => $q->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('role', 'like', $slug)
                    ->orWhere('status', 'like', $slug))
                ->orderBy('name')
                ->limit(self::LIMIT)
                ->get();

            $scholarships = Scholarship::query()
                ->where(fn ($q) => $q->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('type', 'like', $slug)
                    ->orWhere('status', 'like', $slug))
                ->latest()
                ->limit(self::LIMIT)
                ->get();

            $applications = Application::query()
                ->with(['applicant.user', 'scholarship'])
                ->where('status', '!=', ApplicationStatus::Draft->value)
                ->where(fn ($q) => $q
                    ->whereHas('applicant.user', fn ($u) => $u->where('name', 'like', $like))
                    ->orWhereHas('applicant', fn ($a) => $a->where('student_no', 'like', $like))
                    ->orWhereHas('scholarship', fn ($s) => $s->where('name', 'like', $like))
                    ->orWhere('status', 'like', $slug))
                ->latest('submitted_at')
                ->limit(self::LIMIT)
                ->get();

            $logs = AuditLog::query()
                ->with('user')
                ->where(fn ($q) => $q->where('details', 'like', $like)
                    ->orWhere('action', 'like', $slug)
                    ->orWhere('entity_type', 'like', $slug)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)))
                ->latest()
                ->limit(self::LIMIT)
                ->get();
        }

        return view('Admin.search.results', [
            'term' => $term,
            'tooShort' => $term !== '' && mb_strlen($term) < 2,
            'pages' => $pages,
            'users' => $users,
            'scholarships' => $scholarships,
            'applications' => $applications,
            'logs' => $logs,
        ]);
    }
}
