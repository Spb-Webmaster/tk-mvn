@props([
    'enabled' => false,
    'eyebrow' => '',
    'title'   => '',
    'lead'    => '',
    'facts'   => [],
    'price'   => '',
    'btn'     => '',
    'link'    => '',
])

@php
    // Анонс старта программы. Правится на главной: Страницы → Главная →
    // вкладка «Анонс программы». Выключается там же переключателем.
    $facts = collect($facts)->filter(fn($f) => trim($f['num'] ?? '') !== '')->values();
@endphp

@if($enabled && trim($title) !== '')
<section class="home-promo home-section" id="promo">
    <div class="container">
        <div class="home-promo__card">
            <div class="home-promo__main">
                @if($eyebrow)
                    <div class="s-eye">{{ $eyebrow }}</div>
                @endif

                <h2 class="home-promo__title">{!! $title !!}</h2>

                @if($lead)
                    <p class="home-promo__lead">{!! $lead !!}</p>
                @endif

                @if($facts->isNotEmpty())
                    <div class="home-promo__facts">
                        @foreach($facts as $fact)
                            <div class="home-promo__fact">
                                <div class="home-promo__num">{{ $fact['num'] }}</div>
                                @if(!empty($fact['label']))
                                    <div class="home-promo__label">{{ $fact['label'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($price || $btn)
                <div class="home-promo__side">
                    @if($price)
                        <div class="home-promo__price">{!! $price !!}</div>
                    @endif
                    @if($btn && $link)
                        <a href="{{ $link }}" class="btn-primary home-promo__btn">{{ $btn }}</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
@endif
