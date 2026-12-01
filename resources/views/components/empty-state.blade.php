@props([
    'icon' => 'inbox',
    'message' => 'Belum ada data tersedia.',
    'actionText' => null,
    'actionUrl' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed border-stone-200 bg-stone-50/70']) }}>
  <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center mb-2.5">
    <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
  </div>
  <p class="text-xs font-medium text-stone-600 max-w-xs">{{ $message }}</p>
  @if($actionText && $actionUrl)
    <a href="{{ $actionUrl }}"
      class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition-colors">
      <span>{{ $actionText }}</span>
      <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
    </a>
  @endif
</div>
