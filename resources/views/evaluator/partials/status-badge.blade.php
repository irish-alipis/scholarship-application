{{-- Pass: $status (ApplicationStatus) --}}
@php
    $isPending = $status === \App\Enums\ApplicationStatus::UnderEvaluation;
@endphp
<span class="ev-pill {{ $isPending ? 'ev-pill-amber' : 'ev-pill-grey' }}">
    {{ $isPending ? 'Pending Review' : 'Completed' }}
</span>
