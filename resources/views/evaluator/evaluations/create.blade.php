@extends('layouts.master')

@section('title', 'Evaluate Application')
@section('page-title', 'Evaluation Decision')

@push('styles')
    @include('evaluator.partials.styles')
@endpush

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('evaluator.applications.show', $application) }}" class="ev-btn-outline">
            &larr; Back to Application Review
        </a>
        @include('evaluator.partials.eligibility-badge', ['result' => $application->eligibility_result])
    </div>

    <div class="grid grid-cols-12 gap-6 mb-5">
        <div class="col-span-12 xl:col-span-8">
            <div class="ev-card p-6">
                <div class="mb-5 pb-4 border-b border-slate-100">
                    <h5 class="font-semibold text-[1.125rem] text-[#0B2A5B] mb-1">
                        {{ $application->applicant->user->name }} &mdash; {{ $application->scholarship->name }}
                    </h5>
                    <p class="text-[0.8375rem] text-slate-500 mb-0">
                        Student No: {{ $application->applicant->student_no }} &bull;
                        Submitted: {{ $application->submitted_at?->format('M d, Y') ?? '-' }}
                    </p>
                </div>

                @if ($isFinalized)
                    <div class="ev-info-box mb-5">
                        <strong>Evaluation Finalized:</strong> This evaluation has already been finalized and can no longer be edited.
                    </div>

                    @if ($evaluation)
                        <div class="ev-row">
                            <span class="ev-row-label">Decision</span>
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
                        <div class="ev-row">
                            <span class="ev-row-label">Remarks</span>
                            <span class="ev-row-value">{{ $evaluation->remarks ?: '-' }}</span>
                        </div>
                        @if ($evaluation->decision === \App\Enums\Decision::Rejected)
                            <div class="ev-row">
                                <span class="ev-row-label">Rejection Reason</span>
                                <span class="ev-row-value text-red-700">{{ $evaluation->rejection_reason ?: '-' }}</span>
                            </div>
                        @endif
                    @endif
                @else
                    <form method="POST"
                          action="{{ route('evaluator.applications.decide', $application) }}"
                          data-confirm="Once finalized, this evaluation decision cannot be changed. Are you sure you want to submit?">
                        @csrf

                        <div class="mb-4">
                            <label for="score" class="form-label font-semibold text-slate-700">Score (0&ndash;100) <span class="text-red-600">*</span></label>
                            <input id="score" name="score" type="number" min="0" max="100" step="1"
                                   value="{{ old('score') }}" class="form-control @error('score') border-red-500 @enderror" required>
                            @error('score')
                                <p class="text-[0.8rem] text-red-600 mt-1 mb-0">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="remarks" class="form-label font-semibold text-slate-700">Remarks</label>
                            <textarea id="remarks" name="remarks" rows="3"
                                      class="form-control @error('remarks') border-red-500 @enderror"
                                      placeholder="Optional notes about the applicant's qualifications...">{{ old('remarks') }}</textarea>
                            @error('remarks')
                                <p class="text-[0.8rem] text-red-600 mt-1 mb-0">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <span class="form-label font-semibold text-slate-700 block mb-2">Decision <span class="text-red-600">*</span></span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="flex items-center gap-2.5 p-3 rounded-lg border border-slate-200 cursor-pointer hover:bg-emerald-50/50">
                                    <input type="radio" name="decision" value="approved"
                                           @checked(old('decision') === 'approved') required>
                                    <span class="font-semibold text-emerald-800">Approve</span>
                                </label>
                                <label class="flex items-center gap-2.5 p-3 rounded-lg border border-slate-200 cursor-pointer hover:bg-red-50/50">
                                    <input type="radio" name="decision" value="rejected"
                                           @checked(old('decision') === 'rejected') required>
                                    <span class="font-semibold text-red-800">Reject</span>
                                </label>
                            </div>
                            @error('decision')
                                <p class="text-[0.8rem] text-red-600 mt-1 mb-0">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="rejection-reason-group" class="mb-5 {{ old('decision') === 'rejected' ? '' : 'hidden' }}">
                            <label for="rejection_reason" class="form-label font-semibold text-slate-700">
                                Rejection Reason <span class="text-red-600">*</span>
                            </label>
                            <textarea id="rejection_reason" name="rejection_reason" rows="3"
                                      class="form-control @error('rejection_reason') border-red-500 @enderror"
                                      placeholder="Explain why this application is being rejected...">{{ old('rejection_reason') }}</textarea>
                            @error('rejection_reason')
                                <p class="text-[0.8rem] text-red-600 mt-1 mb-0">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="ev-info-box mb-5 text-[0.8375rem]">
                            Finalizing this evaluation locks the score and decision permanently and notifies the applicant.
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" class="ev-btn-navy">
                                <i class="ri-check-line"></i> Finalize Evaluation
                            </button>
                            <a href="{{ route('evaluator.applications.show', $application) }}" class="ev-btn-outline">Cancel</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="col-span-12 xl:col-span-4">
            <div class="ev-card p-5">
                <h6 class="font-semibold text-[1rem] text-[#0B2A5B] mb-3">Submission Snapshot</h6>
                <div class="ev-row">
                    <span class="ev-row-label">GWA</span>
                    <span class="ev-row-value">{{ $application->gwa !== null ? number_format($application->gwa, 2) : '-' }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Annual Income</span>
                    <span class="ev-row-value">
                        {{ $application->annual_family_income !== null ? '₱'.number_format($application->annual_family_income, 2) : '-' }}
                    </span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Year Level</span>
                    <span class="ev-row-value">{{ $application->year_level ?? '-' }}</span>
                </div>
                <div class="ev-row">
                    <span class="ev-row-label">Scholarship Slots</span>
                    <span class="ev-row-value">{{ $application->scholarship->slots }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('input[name="decision"]');
    const reasonGroup = document.getElementById('rejection-reason-group');
    const reasonInput = document.getElementById('rejection_reason');

    if (!reasonGroup || !reasonInput) return;

    function syncRejectionReason() {
        const selected = document.querySelector('input[name="decision"]:checked');
        const isRejected = selected && selected.value === 'rejected';
        reasonGroup.classList.toggle('hidden', !isRejected);
        reasonInput.required = isRejected;
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', syncRejectionReason);
    });

    syncRejectionReason();
});
</script>
@endpush
