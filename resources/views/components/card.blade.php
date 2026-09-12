@props(['title' => null, 'footer' => null])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800']) }}>
    @if ($title)
        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
            <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</h2>
        </div>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>

    @if ($footer)
        <div class="border-t border-gray-200 px-6 py-4 dark:border-gray-700">
            {{ $footer }}
        </div>
    @endif
</div>
