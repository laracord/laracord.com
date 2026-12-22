@props(['title' => null])

<div
  class="code-block relative my-5 overflow-hidden rounded-lg border border-[#333333]/50 bg-[#121212]"
  x-data="{ copied: false }"
>
  @if ($title)
    <div class="flex items-center gap-2 border-b border-[#333333]/50 bg-white/3 py-2.5 pr-12 pl-4 font-mono text-xs text-white/50">
      <x-lucide-file-code class="size-3.5 shrink-0" />
      <span class="truncate">{{ $title }}</span>
    </div>
  @endif

  {{ $slot }}

  <div @class([
    'copy absolute right-0 flex justify-end pr-2.5 pl-6',
    'top-1' => $title,
    'top-3 bg-linear-to-l from-[#121212] from-75%' => ! $title,
  ])>
    <button
      type="button"
      aria-label="Copy"
      class="inline-flex size-7 items-center justify-center rounded-md text-white/40 transition-colors hover:bg-white/8 hover:text-white"
      x-on:click="
        $clipboard($root.querySelector('pre').textContent);
        copied = true;
        setTimeout(() => copied = false, 2000);
      "
    >
      <x-lucide-copy x-show="! copied" class="size-3.5" />
      <x-lucide-check x-cloak x-show="copied" class="size-3.5 text-emerald-400" />
    </button>
  </div>
</div>
