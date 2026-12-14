{{-- One member and everyone below. Native <details>, so it opens and closes without JavaScript. --}}
@php($person = $node['user'])
<li class="list-none">
    @if ($node['children'])
        <details @if ($open) open @endif class="group">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-2 rounded-xl border border-white/10 bg-night-900/60 px-3.5 py-2.5 text-sm transition hover:border-gold-400/30 hover:bg-white/5">
                <div class="flex min-w-0 flex-wrap items-center gap-2">
                    <span class="text-xs text-gold-300 transition group-open:rotate-90">▶</span>
                    @include('referrals.person', ['person' => $person])
                </div>
                <span class="shrink-0 rounded-full border border-purple-400/30 bg-purple-500/15 px-2.5 py-0.5 text-xs font-semibold text-purple-200">
                    {{ count($node['children']) }} {{ __('direct') }}
                </span>
            </summary>
            <ul class="ml-3 mt-2 space-y-2 border-l-2 border-purple-500/40 pl-3 sm:ml-5 sm:pl-4">
                @foreach ($node['children'] as $child)
                    @include('referrals.node', ['node' => $child, 'open' => false])
                @endforeach
            </ul>
        </details>
    @else
        <div class="flex items-center justify-between gap-2 rounded-xl border border-white/10 bg-night-900/40 px-3.5 py-2.5 text-sm">
            <div class="flex min-w-0 flex-wrap items-center gap-2">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-mist-400"></span>
                @include('referrals.person', ['person' => $person])
            </div>
        </div>
    @endif
</li>
