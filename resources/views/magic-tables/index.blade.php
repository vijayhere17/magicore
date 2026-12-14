@php($goesTo = [1 => __('Club Fund'), 2 => __('Activation Fund'), 3 => __('Your income')])

<x-app-layout>
    <x-slot name="title">{{ __('Magic Tables') }}</x-slot>

    <x-slot name="header">
        <x-hero :title="__('Magic Tables')" :subtitle="__('15 global tables with three positions each (Club Fund, Activation Fund, Your Income).')" />
    </x-slot>

    <div class="space-y-12">
        <div class="grid grid-flow-dense grid-cols-2 gap-3 md:gap-x-6 md:gap-y-12 md:pt-2 md:grid-cols-[repeat(auto-fill,minmax(min(100%,17rem),1fr))]">
            @foreach ($items as ['circle' => $circle, 'table' => $table, 'ahead' => $ahead])
                @php($count = $table?->positions->count() ?? 0)
                <x-orb-card :level="$circle->level" :name="__('Table :n', ['n' => $circle->level])" :amount="number_format((float) $circle->amount)"
                            :ribbon="$table ? $table->status->label() : __('Not started')" :started="(bool) $table" :done="$table && ! $table->isActive()" :count="$count"
                            :seats="$table ? collect([1, 2, 3])->mapWithKeys(fn ($no) => [$no => $no <= $count ? 'filled' : ($no === $count + 1 ? 'next' : 'empty')])->all() : []">
                    <div class="mb-2 flex items-center justify-center gap-2">
                        <span class="rounded-full border border-gold-400/40 bg-gold-400/10 px-2.5 py-0.5 text-[11px] font-bold text-gold-300">
                            {{ __(':n / 3 Filled', ['n' => $count]) }}
                        </span>
                        @if ($table && ! $table->isActive())
                            <span class="rounded-full border border-emerald-400/40 bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-bold text-emerald-300">
                                {{ __('Completed') }}
                            </span>
                        @endif
                    </div>

                    <dl class="w-full max-w-[16rem] space-y-1 text-sm">
                        @foreach ([
                            [__('Amount'), number_format((float) $circle->amount).' USDT'],
                            [__('Opened'), $table?->opened_at?->format('d M Y') ?? '—'],
                        ] as [$term, $value])
                            <div class="flex justify-between gap-3"><dt class="text-mist-300">{{ $term }}</dt><dd class="font-semibold text-white">{{ $value }}</dd></div>
                        @endforeach
                    </dl>

                    <ol class="mt-2.5 w-full max-w-[16rem] space-y-1.5 border-t border-white/10 pt-2.5 text-left text-[11px]">
                        @foreach ($goesTo as $no => $account)
                            @php($seat = $table?->positions->firstWhere('position_no', $no))
                            <li class="flex items-center gap-1.5 rounded-lg bg-white/5 px-2 py-1">
                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full text-[10px] font-bold {{ $seat ? 'bg-gold-400 text-night-900' : 'bg-white/10 text-mist-300' }}">{{ $no }}</span>
                                <span class="truncate {{ $seat ? 'text-mist-100' : 'text-mist-300' }}">{{ $account }}</span>
                                <span class="ml-auto min-w-0 truncate font-semibold {{ $seat ? 'text-gold-300' : 'text-mist-400' }}">{{ $seat?->filledBy->name ?? __('Empty') }}</span>
                            </li>
                        @endforeach
                    </ol>

                    <p class="mt-3 max-w-[16rem] text-xs text-mist-300">
                        @if (! $table)
                            {{ __('Starts when position 1 of your first Circle :n board fills.', ['n' => $circle->level]) }}
                        @elseif (! $table->isActive())
                            {{ __('All three positions are filled.') }}
                        @elseif ($ahead)
                            {{ trans_choice(':count table is before yours in the global line.|:count tables are before yours in the global line.', $ahead) }}
                        @else
                            {{ __('Your table is next in the global line.') }}
                        @endif
                    </p>
                </x-orb-card>
            @endforeach
        </div>
    </div>
</x-app-layout>
