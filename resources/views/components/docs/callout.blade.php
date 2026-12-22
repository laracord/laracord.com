@props(['type' => 'note'])

@php
  [$icon, $container, $accent] = match ($type) {
    'tip' => [
      'lucide-lightbulb',
      'border-emerald-600/20 bg-emerald-50 dark:border-emerald-400/15 dark:bg-emerald-400/5',
      'text-emerald-700 dark:text-emerald-400',
    ],
    'warning' => [
      'lucide-triangle-alert',
      'border-amber-600/25 bg-amber-50 dark:border-amber-400/15 dark:bg-amber-400/5',
      'text-amber-700 dark:text-amber-400',
    ],
    default => [
      'lucide-info',
      'border-blue-600/20 bg-blue-50 dark:border-blue-400/15 dark:bg-blue-400/5',
      'text-blue-700 dark:text-blue-400',
    ],
  };
@endphp

<div role="note" class="callout my-6 flex gap-3 rounded-lg border px-4 py-3.5 text-sm {{ $container }}">
  <x-dynamic-component :component="$icon" class="mt-0.5 size-4 shrink-0 {{ $accent }}" />

  <div class="min-w-0">
    <div class="font-semibold {{ $accent }}">{{ ucfirst($type) }}</div>

    {{ $slot }}
  </div>
</div>
