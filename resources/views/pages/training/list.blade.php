@extends('layouts.layout')
<x-seo.meta-paginated :page="$page" :items="$items" />
@section('content')

@php
    // Шаблоны-лендинги: всё содержимое задаётся в админке, привязанных
    // программ у категории может не быть вовсе — заглушку «в разработке»
    // для них показывать нельзя. Хлебные крошки они рисуют сами.
    $standaloneTemplates = [
        \App\Enums\Resources\TeaserTemplate::Master,
        \App\Enums\Resources\TeaserTemplate::MasterComm,
        \App\Enums\Resources\TeaserTemplate::Transform,
    ];
    $isStandalone = in_array($teaser_template, $standaloneTemplates, true);
@endphp

@if($items->count() || $isStandalone)
    <div class="content_page">
        <div class="container">
            @unless($isStandalone)
                <div class="block_content__breadcrumbs">{{ Breadcrumbs::render(Route::currentRouteName()) }}</div>
            @endunless
        </div>

        @include($teaser_template->view($section), ['items' => $items, 'route' => $route])

        @include($template->view($section))
    </div>
@else
    <x-modules.in-development
        :title="$page->title"
        :lead="$page->description"
        :desc="$page->desc"
    />
@endif

@endsection
