@extends('layouts.master')

@section('title', 'Completed Evaluations')
@section('page-title', 'Completed Evaluations')

@push('styles')
    @include('evaluator.partials.styles')
@endpush

@section('content')
    <div class="ev-card mb-5 p-4">
        <form method="GET" action="{{ route('evaluator.evaluations.index') }}" class="space-y-3">
            <div class="grid grid-cols-12 gap-3">
                <div class="col-span-12 md:col-span-8">
                    <label for="q" class="form-label text-[0.75rem] font-semibold text-slate-600 mb-1">Search</label>
                    <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}"
                           class="form-control" placeholder="Applicant name, student no., or scholarship...">
                </div>

                <div class="col-span-12 md:col-span-4">
                    <label for="decision" class="form-label text-[0.75rem] font-semibold text-slate-600 mb-1">Decision</label>
                    <select id="decision" name="decision" class="form-control">
                        <option value="">All Decisions</option>
                        <option value="approved" @selected(($filters['decision'] ?? '') === 'approved')>Approved</option>
                        <option value="rejected" @selected(($filters['decision'] ?? '') === 'rejected')>Rejected</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="ev-btn-navy">Filter</button>
                <a href="{{ route('evaluator.evaluations.index') }}" class="ev-btn-outline">Reset</a>
            </div>
        </form>
    </div>

    <div class="ev-card mb-5">
        <div class="p-5 overflow-x-auto">
            <table class="table whitespace-nowrap min-w-full">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 text-[0.75rem] uppercase tracking-wider">
                        <th class="py-3 text-start font-semibold">Applicant</th>
                        <th class="py-3 text-start font-semibold">Scholarship</th>
                        <th class="py-3 text-start font-semibold">Decision</th>
                        <th class="py-3 text-start font-semibold">Score</th>
                        <th class="py-3 text-start font-semibold">Date Evaluated</th>
                        <th class="py-3 text-end font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($evaluations as $evaluation)
                        <tr class="border-b border-slate-100 hover:bg-slate-50/70">
                            <td class="py-3">
                                <div class="font-medium text-slate-900">{{ $evaluation->application->applicant->user->name }}</div>
                                <div class="text-[0.75rem] text-slate-500">{{ $evaluation->application->applicant->student_no }}</div>
                            </td>
                            <td class="py-3 text-slate-700">{{ $evaluation->application->scholarship->name }}</td>
                            <td class="py-3">
                                <span class="ev-pill {{ $evaluation->decision === \App\Enums\Decision::Approved ? 'ev-pill-green' : 'ev-pill-red' }}">
                                    {{ ucfirst($evaluation->decision->value) }}
                                </span>
                            </td>
                            <td class="py-3 font-semibold text-slate-800">{{ $evaluation->score }} / 100</td>
                            <td class="py-3 text-slate-600">{{ $evaluation->evaluated_at?->format('M d, Y') ?? '-' }}</td>
                            <td class="py-3 text-end">
                                <a href="{{ route('evaluator.evaluations.show', $evaluation) }}" class="ev-btn-outline ev-btn-action">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">No completed evaluations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $evaluations->links() }}
            </div>
        </div>
    </div>
@endsection
