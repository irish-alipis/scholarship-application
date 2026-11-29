@extends('layouts.master')

@section('title', 'Evaluation Details')
@section('page-title', 'Completed Evaluation Details')

@push('styles')
    @include('evaluator.partials.styles')
@endpush

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <a href="{{ route('evaluator.evaluations.index') }}" class="ev-btn-outline">
            &larr; Back to Completed Evaluations
        </a>
        <a href="{{ route('evaluator.applications.show', $application) }}" class="ev-btn-navy">
            View Full Application
        </a>
    </div>

    <div class="ev-card p-6 max-w-4xl mb-5">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
            <div>
                <h5 class="font-semibold text-[1.125rem] text-[#0B2A5B] mb-1">{{ $application->scholarship->name }}</h5>
                <p class="text-[0.8375rem] text-slate-500 mb-0">
                    Applicant: {{ $application->applicant->user->name }} ({{ $application->applicant->student_no }})
                </p>
            </div>
            <span class="ev-pill {{ $evaluation->decision === \App\Enums\Decision::Approved ? 'ev-pill-green' : 'ev-pill-red' }}">
                {{ ucfirst($evaluation->decision->value) }}
            </span>
        </div>

        <div class="ev-row">
            <span class="ev-row-label">Evaluator</span>
            <span class="ev-row-value">{{ $evaluation->evaluator->user->name }}</span>
        </div>
        <div class="ev-row">
            <span class="ev-row-label">Score</span>
            <span class="ev-row-value">{{ $evaluation->score }} / 100</span>
        </div>
        <div class="ev-row">
            <span class="ev-row-label">Date Evaluated</span>
            <span class="ev-row-value">{{ $evaluation->evaluated_at?->format('M d, Y g:i A') ?? '-' }}</span>
        </div>
        <div class="ev-row">
            <span class="ev-row-label">Remarks</span>
            <span class="ev-row-value max-w-xl">{{ $evaluation->remarks ?: 'No remarks recorded.' }}</span>
        </div>
        @if ($evaluation->decision === \App\Enums\Decision::Rejected)
            <div class="ev-row">
                <span class="ev-row-label">Rejection Reason</span>
                <span class="ev-row-value text-red-700 max-w-xl">{{ $evaluation->rejection_reason ?: '-' }}</span>
            </div>
        @endif
    </div>
@endsection
