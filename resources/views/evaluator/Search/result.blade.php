@extends('layouts.master')

@section('title', 'Search')
@section('page-title', 'Search')

@php
    $badge = fn ($value) => match ($value) {
        'under_evaluation' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger',
        default => 'secondary',
    };
    $pill = fn ($value) => \Illuminate\Support\Str::headline((string) $value);
@endphp

@section('content')
   

    @if (! $hasProfile)
        <div class="alert alert-info">This account has no evaluator profile yet, so there is nothing assigned to search. You can still find pages below.</div>
    @endif

    @if ($term === '')
        <div class="alert alert-info">Type a page name such as "Reports", an applicant name, a student number, a scholarship, a status such as "approved", or a word from your remarks.</div>
    @elseif ($tooShort)
        <div class="alert alert-info">Type at least 2 characters to search.</div>
    @else
        <p class="text-textmuted" style="margin-bottom:16px;">Results for "{{ $term }}"</p>

        {{-- Sidebar pages --}}
        <div class="box">
            <div class="box-header"><div class="box-title">Pages ({{ count($pages) }})</div></div>
            <div class="box-body">
                @forelse ($pages as $page)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e6eaf3;">
                        <span>
                            <a href="{{ $page['url'] }}" class="underline font-semibold">{{ $page['label'] }}</a>
                            <span class="text-textmuted">&middot; {{ $page['section'] }}</span>
                        </span>
                        <a href="{{ $page['url'] }}" class="text-primary text-[0.8125rem]">Open &rarr;</a>
                    </div>
                @empty
                    <p class="mb-0 text-textmuted">No matching pages.</p>
                @endforelse
            </div>
        </div>

        {{-- Assigned applications --}}
        <div class="box">
            <div class="box-header">
                <div class="box-title">Assigned applications ({{ $applications->count() }})</div>
                <a href="{{ route('evaluator.applications.index', ['q' => $term]) }}" class="text-primary text-[0.8125rem]">See all</a>
            </div>
            <div class="box-body">
                @forelse ($applications as $application)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e6eaf3;">
                        <span>
                            <a href="{{ route('evaluator.applications.show', $application) }}" class="underline font-semibold">{{ $application->applicant?->user?->name ?? 'Unknown applicant' }}</a>
                            <span class="text-textmuted">&middot; {{ $application->scholarship?->name }}</span>
                        </span>
                        <span class="badge bg-{{ $badge($application->status->value) }}/10 text-{{ $badge($application->status->value) }}">{{ $application->status->label() }}</span>
                    </div>
                @empty
                    <p class="mb-0 text-textmuted">No assigned applications found.</p>
                @endforelse
            </div>
        </div>

        {{-- My evaluations --}}
        <div class="box">
            <div class="box-header">
                <div class="box-title">My evaluations ({{ $evaluations->count() }})</div>
                <a href="{{ route('evaluator.evaluations.index') }}" class="text-primary text-[0.8125rem]">Open evaluations</a>
            </div>
            <div class="box-body">
                @forelse ($evaluations as $evaluation)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e6eaf3;">
                        <span>
                            <a href="{{ route('evaluator.evaluations.show', $evaluation) }}" class="underline font-semibold">{{ $evaluation->application?->applicant?->user?->name ?? 'Unknown applicant' }}</a>
                            <span class="text-textmuted">&middot; {{ $evaluation->application?->scholarship?->name }}</span>
                            @if ($evaluation->remarks)
                                <br><small class="text-textmuted">{{ \Illuminate\Support\Str::limit($evaluation->remarks, 110) }}</small>
                            @endif
                        </span>
                        <span>
                            @if ($evaluation->decision)
                                <span class="badge bg-{{ $badge($evaluation->decision->value) }}/10 text-{{ $badge($evaluation->decision->value) }}">{{ $pill($evaluation->decision->value) }}</span>
                            @else
                                <span class="badge bg-secondary/10 text-secondary">No decision yet</span>
                            @endif
                        </span>
                    </div>
                @empty
                    <p class="mb-0 text-textmuted">No evaluations found.</p>
                @endforelse
            </div>
        </div>

        {{-- Scholarships --}}
        <div class="box">
            <div class="box-header"><div class="box-title">Scholarships ({{ $scholarships->count() }})</div></div>
            <div class="box-body">
                @forelse ($scholarships as $scholarship)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e6eaf3;">
                        <span>
                            <a href="{{ route('evaluator.applications.index', ['q' => $scholarship->name]) }}" class="underline font-semibold">{{ $scholarship->name }}</a>
                            <span class="text-textmuted">&middot; {{ $pill($scholarship->type->value) }}</span>
                        </span>
                        <span class="text-textmuted">{{ $scholarship->my_applications_count }} assigned to you</span>
                    </div>
                @empty
                    <p class="mb-0 text-textmuted">No scholarships found.</p>
                @endforelse
            </div>
        </div>
    @endif
@endsection
