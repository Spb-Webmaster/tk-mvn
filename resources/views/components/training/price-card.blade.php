@props([
    'price'    => null,
    'note'     => '',
    // Фраза для программ без фиксированной цены. Правится в админке:
    // Константы → Стоимость → «Фраза вместо цены».
    'fallback' => '',
    // Кнопка ведёт к форме записи — она есть только у программ с датой
    'button'   => true,
])

@if($price)
<div class="sb-card">
    <div class="sb-ttl">Стоимость участия</div>
    <div class="price-rows">
        <div class="pr">
            <span class="pr-type">Участие</span>
            <span class="pr-val">{{ price($price) }} <span class="pr-cur">{{ config('site.currency', '₽') }}</span></span>
        </div>
    </div>
    @if($note)
    <div class="price-note">{{ $note }}</div>
    @endif
    @if($button)
    <a href="#reg" class="btn-f">Записаться</a>
    @endif
</div>
@elseif(trim($fallback) !== '')
{{-- Цена не указана: стоимость обсуждается индивидуально --}}
<div class="sb-card sb-card--request">
    <div class="sb-ttl">Стоимость участия</div>
    <p class="price-request">{{ $fallback }}</p>
    @if($button)
    <a href="#reg" class="btn-f">Записаться</a>
    @endif
</div>
@endif
