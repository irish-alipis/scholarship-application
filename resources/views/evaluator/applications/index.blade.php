@extends('layouts.master')

@section('title', 'Assigned Applications')
@section('page-title', 'Assigned Applications')

@push('styles')
    @include('evaluator.partials.styles')
@endpush

@section('content')
    <div class="ev-card mb-5 p-4">
        <form method="GET" action="{{ route('evaluator.applications.index') }}" class="space-y-3">
            <div class="grid grid-cols-12 gap-3">
                <div class="col-span-12 md:col-span-6">
                    <label for="q" class="form-label text-[0.75rem] font-semibold text-slate-600 mb-1">Search</label>
                    <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}"
                           class="form-control" placeholder="Applicant name, student no., or scholarship...">
                </div>

                <div class="col-span-12 md:col-span-3">
                    <label for="status" class="form-label text-[0.75rem] font-semibold text-slate-600 mb-1">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Pending Review</option>
                        <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>Completed</option>
                        <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Approved</option>
                        <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Rejected</option>
                    </select>
                </div>

                <div class="col-span-12 md:col-span-3">
                    <label for="eligibility" class="form-label text-[0.75rem] font-semibold text-slate-600 mb-1">Eligibility</label>
                    <select id="eligibility" name="eligibility" class="form-control">
                        <option value="">All Eligibility</option>
                        <option value="eligible" @selected(($filters['eligibility'] ?? '') === 'eligible')>Eligible</option>
                        <option value="ineligible" @selected(($filters['eligibility'] ?? '') === 'ineligible')>Ineligible</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="ev-btn-navy">Filter</button>
                <a href="{{ route('evaluator.applications.index') }}" class="ev-btn-outline">Reset</a>
            </div>
        </form>
    </div>

    @php
        $sort = $filters['sort'] ?? null;
        $direction = $filters['direction'] ?? 'asc';
        $nextDir = ($sort === 'applicant' && $direction === 'asc') ? 'desc' : 'asc';
    @endphp

    <div class="ev-card mb-5">
        <div class="p-5 overflow-x-auto">
            <table class="table whitespace-nowrap min-w-full">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 text-[0.75rem] uppercase tracking-wider">
                        <th class="py-3 text-start font-semibold">
                            <a href="{{ route('evaluator.applications.index', array_merge(request()->query(), ['sort' => 'applicant', 'direction' => $nextDir])) }}"
                               class="inline-flex items-center gap-1 text-slate-600 hover:text-[#0B2A5B]">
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
                            <td class="py-3">
                                <div class="font-medium text-slate-900">{{ $application->applicant->user->name }}</div>
                                <div class="text-[0.75rem] text-slate-500">{{ $application->applicant->student_no }}</div>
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
                                    <a href="{{ route('evaluator.applications.show', $application) }}" class="ev-btn-navy ev-btn-action">Review</a>
                                @else
                                    <a href="{{ route('evaluator.applications.show', $application) }}" class="ev-btn-outline ev-btn-action">View</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">No assigned applications match your filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $applications->links() }}
            </div>
        </div>
    </div>
@endsection
