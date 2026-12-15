@use('App\Enums\LegalStatus')

@props(['status'])

@php
    $legalStatus = $status instanceof LegalStatus
        ? $status
        : (is_string($status) ? (LegalStatus::tryFrom($status) ?? LegalStatus::InProgress) : LegalStatus::InProgress);
@endphp

<span class="{{ $legalStatus->badgeClasses() }}">
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $legalStatus->label() }}
</span>
