@extends('layouts.master')

@section('title', 'Review Application')
@section('page-title', 'Application Review')

@push('styles')
    @include('evaluator.partials.styles')
@endpush

@section('content')
    @php
        $applicant = $application->applicant;
        $scholarship = $application->scholarship;
        $evaluation = $application->evaluation;
        $canEvaluate = $application->status === \App\Enums\ApplicationStatus::UnderEvaluation
            && (int) $application->assigned_evaluator_id === (int) auth()->user()->evaluator?->id;
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('evaluator.applications.index') }}" class="ev-btn-outline">&larr; Back to Assigned Applications</a>
            @include('evaluator.partials.status-badge', ['status' => $application->status])
            @include('evaluator.partials.eligibility-badge', ['result' => $application->eligibility_result])
        </div>

        @if ($canEvaluate)
            <a href="{{ route('evaluator.applications.evaluate', $application) }}" class="ev-btn-navy">
                <i class="ri-edit-box-line"></i> Proceed to Evaluation Form
            </a>
        @endif
    </div>

    <div class="grid grid-cols-12 gap-6 mb-5">
        <div class="col-span-12 xl:col-span-7 space-y-6">
            {{-- Applicant & Submission Snapshot --}}
            <div class="ev-card p-5">
                <h6 class="font-semibold text-[1rem] text-[#0B2A5B] mb-4">Applicant Information &amp; Submission Snapshot</h6>

                <div class="ev-row">
                    <span class="ev-row-label">Full Name</span>
                    <span class="ev-row-value">{{ $applicant->user->name }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Email</span>
                    <span class="ev-row-value">{{ $applicant->user->email }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Student Number</span>
                    <span class="ev-row-value">{{ $applicant->student_no }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Course</span>
                    <span class="ev-row-value">{{ $applicant->course }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Submitted GWA (Snapshot)</span>
                    <span class="ev-row-value">{{ $application->gwa !== null ? number_format($application->gwa, 2) : '-' }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Submitted Annual Family Income (Snapshot)</span>
                    <span class="ev-row-value">
                        {{ $application->annual_family_income !== null ? '₱'.number_format($application->annual_family_income, 2) : '-' }}
                    </span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Submitted Year Level (Snapshot)</span>
                    <span class="ev-row-value">{{ $application->year_level ?? '-' }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Submitted On</span>
                    <span class="ev-row-value">{{ $application->submitted_at?->format('M d, Y g:i A') ?? '-' }}</span>
                </div>
            </div>

            {{-- Eligibility Breakdown --}}
            <div class="ev-card p-5">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h6 class="font-semibold text-[1rem] text-[#0B2A5B] mb-0">System Eligibility Check</h6>
                    @include('evaluator.partials.eligibility-badge', ['result' => $application->eligibility_result])
                </div>

                @if ($application->eligibilityReasonList())
                    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-[0.8375rem]">
                        <div class="font-semibold mb-1">Recorded Eligibility Reasons:</div>
                        <ul class="list-disc ps-5 mb-0 space-y-0.5">
                            @foreach ($application->eligibilityReasonList() as $reason)
                                <li>{{ $reason }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h6 class="font-semibold text-[0.875rem] text-slate-700 mb-2">Criteria &amp; Requirements Breakdown</h6>
                @forelse ($requirementsBreakdown as $item)
                    <div class="ev-row">
                        <div>
                            <div class="font-medium text-slate-800">{{ $item['description'] }}</div>
                            @if (! $item['met'] && $item['reason'])
                                <div class="text-[0.78rem] text-red-700 mt-0.5">{{ $item['reason'] }}</div>
                            @endif
                        </div>
                        <span class="ev-pill {{ $item['met'] ? 'ev-pill-green' : 'ev-pill-red' }}">
                            {{ $item['met'] ? 'Met' : 'Not Met' }}
                        </span>
                    </div>
                @empty
                    <p class="text-[0.875rem] text-slate-500 mb-0">No numeric eligibility requirements configured for this scholarship.</p>
                @endforelse
            </div>
        </div>

        <div class="col-span-12 xl:col-span-5 space-y-6">
            {{-- Scholarship Summary --}}
            <div class="ev-card p-5">
                <h6 class="font-semibold text-[1rem] text-[#0B2A5B] mb-4">Scholarship Details</h6>
                <div class="ev-row">
                    <span class="ev-row-label">Scholarship</span>
                    <span class="ev-row-value">{{ $scholarship->name }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Type</span>
                    <span class="ev-row-value">{{ ucfirst($scholarship->type->value) }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Total Slots</span>
                    <span class="ev-row-value">{{ $scholarship->slots }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Deadline</span>
                    <span class="ev-row-value">{{ $scholarship->deadline->format('M d, Y') }}</span>
                </div>
            </div>

            {{-- Document Completeness & Files --}}
            <div class="ev-card p-5">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h6 class="font-semibold text-[1rem] text-[#0B2A5B] mb-0">Document Completeness</h6>
                    <span class="ev-pill {{ $hasCompleteDocuments ? 'ev-pill-green' : 'ev-pill-red' }}">
                        {{ $hasCompleteDocuments ? 'All Required Present' : 'Incomplete Documents' }}
                    </span>
                </div>

                @forelse ($documentChecklist as $entry)
                    @php
                        $reqDoc = $entry['requiredDocument'];
                        $uploadedDoc = $entry['document'];
                    @endphp
                    <div class="ev-row">
                        <div>
                            <div class="font-medium text-slate-800">
                                {{ $reqDoc->name }}
                                <span class="text-[0.75rem] text-slate-500">({{ $reqDoc->is_required ? 'Required' : 'Optional' }})</span>
                            </div>
                            @if ($uploadedDoc)
                                <a href="{{ $uploadedDoc->getUrl() }}" target="_blank" class="text-[0.8125rem] text-[#0B2A5B] underline">
                                    {{ $uploadedDoc->file_name }}
                                </a>
                            @endif
                        </div>
                        <span class="ev-pill {{ $entry['present'] ? 'ev-pill-green' : 'ev-pill-red' }}">
                            {{ $entry['present'] ? 'Present' : 'Missing' }}
                        </span>
                    </div>
                @empty
                    <p class="text-[0.875rem] text-slate-500 mb-0">No required documents listed for this scholarship.</p>
                @endforelse
            </div>

            {{-- Finalized Evaluation Summary (when already decided) --}}
            @if ($evaluation && $evaluation->isFinalized())
                <div class="ev-card p-5">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <h6 class="font-semibold text-[1rem] text-[#0B2A5B] mb-0">Finalized Evaluation</h6>
                        <span class="ev-pill {{ $evaluation->decision === \App\Enums\Decision::Approved ? 'ev-pill-green' : 'ev-pill-red' }}">
                            {{ ucfirst($evaluation->decision->value) }}
                        </span>
                    </div>

                    <div class="ev-row">
                        <span class="ev-row-label">Score</span>
                        <span class="ev-row-value">{{ $evaluation->score }} / 100</span>
                    </div>
                    <div class="ev-row">
                        <span class="ev-row-label">Evaluated On</span>
                        <span class="ev-row-value">{{ $evaluation->evaluated_at?->format('M d, Y g:i A') ?? '-' }}</span>
                    </div>
                    @if ($evaluation->remarks)
                        <div class="ev-row">
                            <span class="ev-row-label">Remarks</span>
                            <span class="ev-row-value">{{ $evaluation->remarks }}</span>
                        </div>
                    @endif
                    @if ($evaluation->decision === \App\Enums\Decision::Rejected && $evaluation->rejection_reason)
                        <div class="ev-row">
                            <span class="ev-row-label">Rejection Reason</span>
                            <span class="ev-row-value text-red-700">{{ $evaluation->rejection_reason }}</span>
                        </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('evaluator.evaluations.show', $evaluation) }}" class="ev-btn-outline w-full">
                            Open Evaluation Record
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
