@extends('layouts.master')

@section('title', $title)
@section('page-title', $title)

@push('styles')
    @include('evaluator.partials.styles')
@endpush

@section('content')
    {{-- Summary Cards --}}
    <div class="grid grid-cols-12 gap-5 mb-6">
        <div class="col-span-12 md:col-span-4">
            <div class="ev-stat-card">
                <p class="text-[0.8125rem] font-medium text-slate-500 mb-1">Approved (in range)</p>
                <h3 class="ev-stat-value mb-0">{{ $summary['approved'] }}</h3>
            </div>
        </div>
        <div class="col-span-12 md:col-span-4">
            <div class="ev-stat-card">
                <p class="text-[0.8125rem] font-medium text-slate-500 mb-1">Rejected (in range)</p>
                <h3 class="ev-stat-value mb-0">{{ $summary['rejected'] }}</h3>
            </div>
        </div>
        <div class="col-span-12 md:col-span-4">
            <div class="ev-stat-card">
                <p class="text-[0.8125rem] font-medium text-slate-500 mb-1">Pending Reviews</p>
                <h3 class="ev-stat-value mb-0">{{ $summary['pending'] }}</h3>
            </div>
        </div>
    </div>

    {{-- Date Filter Form --}}
    <div class="ev-card mb-6 p-4 ev-no-print">
        @if ($errors->any())
            <div class="mb-3 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (request()->hasAny(['from', 'to']))
            <div class="mb-3 p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-700 text-sm">
                Report generated for <strong>{{ $from->format('M d, Y') }}</strong> to <strong>{{ $to->format('M d, Y') }}</strong> &mdash; {{ count($rows) }} record(s) found.
            </div>
        @endif

        <form method="GET" action="" class="flex flex-wrap items-end gap-3">
            <div class="w-full sm:w-48">
                <label for="from" class="form-label text-[0.75rem] font-semibold text-slate-600 mb-1">From</label>
                <input id="from" type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="form-control">
            </div>

            <div class="w-full sm:w-48">
                <label for="to" class="form-label text-[0.75rem] font-semibold text-slate-600 mb-1">To</label>
                <input id="to" type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="form-control">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="ev-btn-navy">Generate Report</button>
                <a href="/{{ request()->path() }}" class="ev-btn-outline">Reset</a>
                <button type="button" onclick="window.print()" class="ev-btn-outline">
                    <i class="ri-printer-line"></i> Print Report
                </button>
            </div>
        </form>
    </div>

    {{-- Printable Report Table --}}
    <div class="ev-card">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h6 class="font-semibold text-[1rem] text-[#0B2A5B] mb-0.5">{{ $title }}</h6>
                <p class="text-[0.8rem] text-slate-500 mb-0">
                    Period: {{ $from->format('M d, Y') }} to {{ $to->format('M d, Y') }} &bull; {{ count($rows) }} record(s)
                </p>
            </div>
        </div>

        <div class="p-5 overflow-x-auto">
            <table class="table whitespace-nowrap min-w-full">
                @if (count($rows))
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 text-[0.75rem] uppercase tracking-wider">
                            @foreach (array_keys($rows[0]) as $heading)
                                <th class="py-3 text-start font-semibold">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                @endif
                <tbody>
                    @forelse ($rows as $row)
                        <tr class="border-b border-slate-100">
                            @foreach ($row as $value)
                                <td class="py-3 text-slate-700">{{ $value }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">
                                No completed evaluations found in this date range.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
