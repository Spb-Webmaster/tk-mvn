@extends('layouts.layout')
<x-seo.meta
    title="{{ $home['metatitle'] }}"
    description="{{ $home['description'] }}"
    keywords="{{ $home['keywords'] }}"
/>
@section('content')

<div class="home-page" data-home="">
<!-- HERO -->
<x-modules.hero
    :eyebrow="$home['hero_eyebrow'] ?? ''"
    :title="$home['hero_title'] ?? ''"
    :subtitle="$home['hero_subtitle'] ?? ''"
    :desc="$home['hero_desc'] ?? ''"
/>

<!-- PROMO: анонс старта программы -->
<x-modules.promo
    :enabled="(bool) ($home['promo_enabled'] ?? false)"
    :eyebrow="$home['promo_eyebrow'] ?? ''"
    :title="$home['promo_title'] ?? ''"
    :lead="$home['promo_lead'] ?? ''"
    :facts="$home['promo_facts'] ?? []"
    :price="$home['promo_price'] ?? ''"
    :btn="$home['promo_btn'] ?? ''"
    :link="$home['promo_link'] ?? ''"
/>

<!-- STATS -->
<x-modules.stats :items="$constants['stats'] ?? []" />

<!-- EVENTS -->
<x-modules.events :events="$events" />

<!-- PROGRAMS -->
<x-modules.programs
    :eyebrow="$home['programs_eyebrow'] ?? ''"
    :title="$home['programs_title'] ?? ''"
    :lead="$home['programs_lead'] ?? ''"
/>

<!-- ABOUT -->
<x-modules.about
    :title="$home['about_title'] ?? ''"
    :body="$home['about_body'] ?? ''"
    :facts="$constants['stats_about'] ?? []"
/>

<!-- GALLERY -->
<x-modules.gallery />

<!-- CLIENTS -->
<x-modules.clients />

<!-- DESC -->
<x-modules.desc :content="$home['desc'] ?? ''" />

<!-- REVIEWS -->
<x-modules.reviews :letters="$letters" />

<!-- CTA / CONTACT -->
<x-modules.cta />

</div><!-- .home-page -->
@endsection
