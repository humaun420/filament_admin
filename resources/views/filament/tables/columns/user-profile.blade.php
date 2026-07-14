@php
    $record = $getRecord();
@endphp

<div class="fi-ta-text flex items-center gap-3" style="display: flex; gap: 10px">

    <div class="fi-circular fi-ta-image fi-inline" style="width: auto;">
        <img
            class="fi-w-10 fi-h-10 rounded-full object-cover"
            src="{{ $record->avatar
                ? Storage::disk('public')->url($record->avatar)
                : asset('images/user-placeholder.svg') }}"
            alt="{{ $record->name }}"
            style="height: 40px; width: 40px;"
        >
    </div>

    <div class="flex flex-col">

        <span class="fi-ta-text-item font-semibold">
            {{ $record->name }}
        </span>

        @if ($record->email_verified_at)
            <span class="fi-color fi-color-success fi-text-color-700 dark:fi-text-color-300 fi-badge fi-size-sm">
                Verified
            </span>
        @else
            <span class="fi-color fi-color-gray fi-text-color-700 dark:fi-text-color-300 fi-badge fi-size-sm">
                Not Verified
            </span>
        @endif

    </div class="flex flex-col">

</div>
