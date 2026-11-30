<?php

namespace App\Support;

use App\Enums\Role;
use Illuminate\Support\Facades\Route;

/**
 * The pages a user can reach from the sidebar, so the header search can also answer
 * "where is the Scholarships page?" and not only look inside the data.
 */
final class SidebarPages
{
    /**
     * @return array<int, array{label:string, section:string, route:string, keywords:string}>
     */
    private static function catalog(Role $role): array
    {
        return match ($role) {
            Role::Admin => [
                ['label' => 'Dashboard',        'section' => 'Main',       'route' => 'admin.dashboard',          'keywords' => 'home overview statistics summary'],
                ['label' => 'Users',            'section' => 'Management', 'route' => 'admin.users.index',        'keywords' => 'user accounts roles applicants evaluators activate deactivate'],
                ['label' => 'Add user',         'section' => 'Management', 'route' => 'admin.users.create',       'keywords' => 'create user new user new account'],
                ['label' => 'Scholarships',     'section' => 'Management', 'route' => 'admin.scholarships.index', 'keywords' => 'scholarship programs requirements documents slots deadline'],
                ['label' => 'Add scholarship',  'section' => 'Management', 'route' => 'admin.scholarships.create', 'keywords' => 'create scholarship new scholarship'],
                ['label' => 'Applications',     'section' => 'Management', 'route' => 'admin.applications.index', 'keywords' => 'application assign evaluator submitted review'],
                ['label' => 'Reports',          'section' => 'Monitoring', 'route' => 'admin.reports.index',      'keywords' => 'report print export csv statistics'],
                ['label' => 'Audit Logs',       'section' => 'Monitoring', 'route' => 'admin.audit-logs.index',   'keywords' => 'audit log logs history activity trail'],
            ],
            Role::Evaluator => [
                ['label' => 'Dashboard',              'section' => 'Main',       'route' => 'evaluator.dashboard',            'keywords' => 'home overview progress'],
                ['label' => 'Assigned Applications',  'section' => 'Evaluation', 'route' => 'evaluator.applications.index',  'keywords' => 'application assigned review pending evaluate'],
                ['label' => 'Completed Evaluations',  'section' => 'Evaluation', 'route' => 'evaluator.evaluations.index',   'keywords' => 'evaluation decision approved rejected remarks'],
                ['label' => 'Reports',                'section' => 'Monitoring', 'route' => 'evaluator.reports.evaluations',  'keywords' => 'report print export statistics'],
            ],
            default => [],
        };
    }

    /**
     * Pages whose name or keywords match the typed text ("scholarship" finds Scholarships and Add scholarship).
     *
     * @return array<int, array{label:string, section:string, url:string}>
     */
    public static function search(Role $role, string $term): array
    {
        $term = mb_strtolower(trim($term));

        if (mb_strlen($term) < 2) {
            return [];
        }

        $found = [];

        foreach (self::catalog($role) as $page) {
            if (! Route::has($page['route'])) {
                continue;
            }

            $haystack = mb_strtolower($page['label'].' '.$page['keywords']);

            $matches = str_contains($haystack, $term);

            // Also match when the typed text is longer, e.g. "scholarships page" or "scholarships".
            if (! $matches) {
                foreach (explode(' ', $haystack) as $word) {
                    if (in_array($word, ['create', 'new', 'page', 'user', 'users'], true)) {
                        continue; // too generic to decide a match on their own
                    }

                    if (mb_strlen($word) >= 4 && str_contains($term, $word)) {
                        $matches = true;
                        break;
                    }
                }
            }

            if ($matches) {
                $found[] = [
                    'label' => $page['label'],
                    'section' => $page['section'],
                    'url' => route($page['route']),
                ];
            }
        }

        return $found;
    }
}
