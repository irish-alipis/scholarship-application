{{-- Pass: $result (?EligibilityResult) --}}
@if ($result === \App\Enums\EligibilityResult::Eligible)
    <span class="ev-pill ev-pill-green">Eligible</span>
@elseif ($result === \App\Enums\EligibilityResult::Ineligible)
    <span class="ev-pill ev-pill-red">Ineligible</span>
@else
    <span class="ev-pill ev-pill-grey">Not Checked</span>
@endif
