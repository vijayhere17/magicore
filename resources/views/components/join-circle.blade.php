{{-- The only way into the circles: the 5 USDT activation. Hidden once the ID is active. --}}
@php($member = auth()->user())
@unless ($member->isActivated())
    @php($obstacle = app(\App\Services\Referral\MemberJoinService::class)->joinObstacle($member))
    <div {{ $attributes }}>
        <form method="POST" action="{{ route('circles.join') }}" data-submit-once style="margin: 0">
            @csrf
            <button type="submit" @disabled($obstacle) onclick="return confirm(@js(__('Activate your ID with 5 demo USDT? This can be done only once.')))"
                    style="display: block; width: 100%; height: 40px; border: 0; border-radius: 12px; background: linear-gradient(180deg, #ffe27a, #e9a60c); color: #3b0614; font-size: 13px; font-weight: 700; box-shadow: 0 0 14px rgba(255,193,40,.4); cursor: {{ $obstacle ? 'not-allowed' : 'pointer' }}; opacity: {{ $obstacle ? '.55' : '1' }};">
                {{ __('ACTIVATE ID – 5 USDT (DEMO)') }}
            </button>
        </form>
        {{-- Shown only when activation is blocked, so the member knows why --}}
        @if ($obstacle)
            <p style="margin: 6px 4px 0; text-align: center; font-size: 11.5px; line-height: 1.35; color: #fde68a">{{ $obstacle }}</p>
        @endif
    </div>
@endunless