@props(['position' => null, 'no'])

{{-- One of the three seats of a board. --}}
<li class="min-w-0 overflow-hidden rounded-xl border border-white/15 bg-night-900/60 p-3.5 text-white">
    @if ($position && ! $position->isAvailable())
        <details class="group">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-2">
                <div class="min-w-0 flex-1">
                    <span class="text-sm font-semibold text-white">{{ __('Position :no', ['no' => $no]) }}</span>
                    <p class="mt-0.5 truncate text-xs text-mist-200">{{ $position->outcome }}</p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <span class="rounded-full border border-gold-400/40 bg-gold-400/10 px-2.5 py-0.5 text-[11px] font-semibold text-gold-300">
                        {{ $position->status->label() }}
                    </span>
                    <svg class="h-4 w-4 text-mist-300 transition group-open:rotate-90" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                    </svg>
                </div>
            </summary>

            <dl class="mt-3 space-y-1.5 border-t border-white/10 pt-3 text-xs text-mist-200">
                @foreach ([
                    [__('Filled by'), $position->filledBy ? $position->filledBy->name.' #'.$position->filled_by_user_id : null],
                    [__('How'), $position->source?->label()],
                    [__('Join number'), $position->filledBy?->join_sequence ? '#'.$position->filledBy->join_sequence : null],
                    [__('When'), $position->filled_at?->format('d M Y, H:i')],
                ] as [$term, $value])
                    @if ($value)
                        <div class="flex justify-between gap-3"><dt class="text-mist-400">{{ $term }}</dt><dd class="min-w-0 break-words text-right font-medium text-white">{{ $value }}</dd></div>
                    @endif
                @endforeach
            </dl>
            <div class="mt-3 space-y-1 border-t border-white/10 pt-2.5 text-xs text-mist-200">
                @forelse ($position->ledgerEntries as $entry)
                    <p class="flex justify-between gap-3"><span>{{ $entry->category->label() }} &rarr; {{ $entry->toAccount->label() }}</span><strong class="whitespace-nowrap text-gold-300">{{ number_format((float) $entry->amount, 2) }} USDT</strong></p>
                @empty
                    <p class="text-mist-300">{{ __('The amount moved on with the ID to another member\'s board.') }}</p>
                @endforelse
            </div>
        </details>
    @else
        <div class="flex items-center justify-between gap-2">
            <span class="text-sm font-semibold text-white">{{ __('Position :no', ['no' => $no]) }}</span>
            <span class="text-xs font-semibold text-mist-300">{{ $position?->status->label() ?? __('Not started') }}</span>
        </div>
        @if ($position)
            <p class="mt-2 text-xs text-mist-300">{{ __('Empty. It fills when the next ID arrives.') }}</p>
        @endif
    @endif
</li>
