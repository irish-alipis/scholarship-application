@extends('layouts.master')

@section('title', 'Evaluator Dashboard')
@section('page-title', 'Evaluator Dashboard')

@push('styles')
    @include('evaluator.partials.styles')
@endpush

@section('content')
    <p class="text-[0.875rem] text-slate-600 -mt-4 mb-6">
        Review and manage your assigned scholarship applications.
    </p>

    {{-- Four Stat Cards --}}
    <div class="grid grid-cols-12 gap-5 mb-6">
        <div class="col-span-12 sm:col-span-6 xl:col-span-3">
            <div class="ev-stat-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[0.8125rem] font-medium text-slate-500 mb-1">Pending Reviews</p>
                        <h3 class="text-[1.75rem] font-bold text-[#0B2A5B] mb-0">{{ $progress['pending'] }}</h3>
                    </div>
                    <span class="ev-stat-icon bg-amber-50 text-amber-600">
                        <i class="ri-time-line"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-span-12 sm:col-span-6 xl:col-span-3">
            <div class="ev-stat-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[0.8125rem] font-medium text-slate-500 mb-1">Completed Evaluations</p>
                        <h3 class="text-[1.75rem] font-bold text-[#0B2A5B] mb-0">{{ $progress['completed'] }}</h3>
                    </div>
                    <span class="ev-stat-icon bg-emerald-50 text-emerald-600">
                        <i class="ri-check-double-line"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-span-12 sm:col-span-6 xl:col-span-3">
            <div class="ev-stat-card">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[0.8125rem] font-medium text-slate-500 mb-1">Total Assigned</p>
                        <h3 class="text-[1.75rem] font-bold text-[#0B2A5B] mb-0">{{ $progress['total'] }}</h3>
                    </div>
                    <span class="ev-stat-icon bg-blue-50 text-[#0B2A5B]">
                        <i class="ri-file-list-3-line"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-span-12 sm:col-span-6 xl:col-span-3">
            <div class="ev-stat-card">
                <div class="flex items-start justify-between gap-3">
                    <div class="w-full">
                        <p class="text-[0.8125rem] font-medium text-slate-500 mb-1">Progress</p>
                        <h3 class="text-[1.75rem] font-bold text-[#0B2A5B] mb-2">{{ $progress['progress'] }}%</h3>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-[#0B2A5B] h-2 rounded-full" style="width: {{ $progress['progress'] }}%;"></div>
                        </div>
                    </div>
                    <span class="ev-stat-icon bg-slate-100 text-[#0B2A5B] shrink-0">
                        <i class="ri-pie-chart-line"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Assigned Applications Table --}}
    @php
        $nextDir = ($sort === 'applicant' && $direction === 'asc') ? 'desc' : 'asc';
    @endphp
    <div class="ev-card mb-6">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">
            <h6 class="font-semibold text-[1rem] text-[#0B2A5B] mb-0">Assigned Applications</h6>
            <a href="{{ route('evaluator.applications.index') }}" class="text-[0.8125rem] font-semibold text-[#0B2A5B] hover:underline">
                View All &rarr;
            </a>
        </div>

        <div class="p-5 overflow-x-auto">
            <table class="table whitespace-nowrap min-w-full">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 text-[0.75rem] uppercase tracking-wider">
                        <th class="py-3 text-start font-semibold">
                            <a href="{{ route('evaluator.dashboard', ['sort' => 'applicant', 'direction' => $nextDir]) }}" class="inline-flex items-center gap-1 text-slate-600 hover:text-[#0B2A5B]">
                                Applicant
                                @if ($sort === 'applicant')
                                    <i class="{{ $direction === 'asc' ? 'ri-arrow-up-s-line' : 'ri-arrow-down-s-line' }}"></i>
                                @else
                                    <i class="ri-arrow-up-down-line opacity-50"></i>
                                @endif
                            </a>
                        </th>
                        <th class="py-3 text-start font-semibold">Scholarship</th>
                        <th class="py-3 text-start font-semibold">Date Submitted</th>
                        <th class="py-3 text-start font-semibold">Eligibility</th>
                        <th class="py-3 text-start font-semibold">Status</th>
                        <th class="py-3 text-end font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        @php
                            $isPending = $application->status === \App\Enums\ApplicationStatus::UnderEvaluation;
                        @endphp
                        <tr class="border-b border-slate-100 hover:bg-slate-50/70">
                            <td class="py-3 font-medium text-slate-900">
                                {{ $application->applicant->user->name }}
                            </td>
                            <td class="py-3 text-slate-700">{{ $application->scholarship->name }}</td>
                            <td class="py-3 text-slate-600">{{ $application->submitted_at?->format('M d, Y') ?? '-' }}</td>
                            <td class="py-3">
                                @include('evaluator.partials.eligibility-badge', ['result' => $application->eligibility_result])
                            </td>
                            <td class="py-3">
                                @include('evaluator.partials.status-badge', ['status' => $application->status])
                            </td>
                            <td class="py-3 text-end">
                                @if ($isPending)
                                    <a href="{{ route('evaluator.applications.show', $application) }}" class="ev-btn-navy">
                                        Review
                                    </a>
                                @else
                                    <a href="{{ route('evaluator.applications.show', $application) }}" class="ev-btn-outline">
                                        View
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">
                                No applications have been assigned to you yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Evaluation Reminder Info Box --}}
    <div class="ev-info-box flex items-start gap-3">
        <i class="ri-information-line text-[1.25rem] mt-0.5 shrink-0"></i>
        <div>
            <div class="font-semibold text-[0.9rem] mb-0.5">Evaluation Reminder</div>
            <p class="mb-0 text-[0.8375rem] text-[#0B2A5B]/90">
                Check applicant information and required documents before finalizing your decision. Rejection decisions require a reason.
            </p>
        </div>
    </div>
@endsection
