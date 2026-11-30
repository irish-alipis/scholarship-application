@extends('layouts.master')

@section('title', 'Search')
@section('page-title', 'Search')

@php
    $badge = fn ($value) => match ($value) {
        'submitted', 'open' => 'info',
        'under_evaluation', 'pending' => 'warning',
        'approved', 'active' => 'success',
        'rejected', 'deactivated', 'suspended' => 'danger',
        default => 'secondary',
    };
    $pill = fn ($value) => \Illuminate\Support\Str::headline((string) $value);
@endphp

@section('content')
    

    @if ($term === '')
        <div class="alert alert-info">Type a name, an email, a scholarship, a student number, a status such as "approved", or a word from an audit log.</div>
    @elseif ($tooShort)
        <div class="alert alert-info">Type at least 2 characters to search.</div>
    @else
        <p class="text-textmuted" style="margin-bottom:16px;">Results for "{{ $term }}"</p>

        {{-- Users --}}
        <div class="box">
            <div class="box-header"><div class="box-title">Users ({{ $users->count() }})</div></div>
            <div class="box-body">
                @forelse ($users as $user)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e6eaf3;">
                        <span>
                            <a href="{{ route('admin.users.edit', $user) }}" class="underline font-semibold">{{ $user->name }}</a>
                            <span class="text-textmuted">&middot; {{ $user->email }}</span>
                        </span>
                        <span>
                            <span class="badge bg-primary/10 text-primary">{{ $pill($user->role->value) }}</span>
                            <span class="badge bg-{{ $badge($user->status->value) }}/10 text-{{ $badge($user->status->value) }}">{{ $pill($user->status->value) }}</span>
                        </span>
                    </div>
                @empty
                    <p class="mb-0 text-textmuted">No users found.</p>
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
                            <a href="{{ route('admin.scholarships.show', $scholarship) }}" class="underline font-semibold">{{ $scholarship->name }}</a>
                            <span class="text-textmuted">&middot; deadline {{ $scholarship->deadline?->format('M d, Y') ?? '-' }}</span>
                        </span>
                        <span class="badge bg-{{ $badge($scholarship->status->value) }}/10 text-{{ $badge($scholarship->status->value) }}">{{ $pill($scholarship->status->value) }}</span>
                    </div>
                @empty
                    <p class="mb-0 text-textmuted">No scholarships found.</p>
                @endforelse
            </div>
        </div>

        {{-- Applications --}}
        <div class="box">
            <div class="box-header">
                <div class="box-title">Applications ({{ $applications->count() }})</div>
                <a href="{{ route('admin.applications.index', ['q' => $term]) }}" class="text-primary text-[0.8125rem]">See all</a>
            </div>
            <div class="box-body">
                @forelse ($applications as $application)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e6eaf3;">
                        <span>
                            <a href="{{ route('admin.applications.show', $application) }}" class="underline font-semibold">{{ $application->applicant?->user?->name ?? 'Unknown applicant' }}</a>
                            <span class="text-textmuted">&middot; {{ $application->scholarship?->name }}</span>
                        </span>
                        <span class="badge bg-{{ $badge($application->status->value) }}/10 text-{{ $badge($application->status->value) }}">{{ $application->status->label() }}</span>
                    </div>
                @empty
                    <p class="mb-0 text-textmuted">No applications found.</p>
                @endforelse
            </div>
        </div>

        {{-- Audit logs --}}
        <div class="box">
            <div class="box-header">
                <div class="box-title">Audit logs ({{ $logs->count() }})</div>
                <a href="{{ route('admin.audit-logs.index') }}" class="text-primary text-[0.8125rem]">Open audit logs</a>
            </div>
            <div class="box-body">
                @forelse ($logs as $log)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e6eaf3;">
                        <span>
                            <span class="font-semibold">{{ $pill($log->action->value) }}</span>
                            <span class="text-textmuted">{{ $pill($log->entity_type->value) }} &middot; {{ $log->details }}</span>
                            <br><small class="text-textmuted">by {{ $log->user?->name ?? 'System' }}</small>
                        </span>
                        <span class="text-textmuted">{{ $log->created_at?->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="mb-0 text-textmuted">No audit log entries found.</p>
                @endforelse
            </div>
        </div>
    @endif
@endsection
