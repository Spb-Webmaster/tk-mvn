@php
    /**
     * Лендинг программы «Мастер сложных коммуникаций».
     * Весь текст правится в админке: Категории → Мастер сложных коммуникаций.
     * Пустые блоки не выводятся — что не заполнено, того на странице нет.
     */
    $mc = $mc ?? [];

    $facts    = collect($mc['hero_facts'] ?? [])->filter(fn($f) => trim($f['num'] ?? '') !== '')->values();
    $audience = collect($mc['audience'] ?? [])->filter(fn($a) => trim($a['title'] ?? '') !== '')->values();
    $tasks    = collect($mc['tasks'] ?? [])->filter(fn($t) => trim($t['title'] ?? '') !== '')->values();
    $results  = collect($mc['results'] ?? [])->filter(fn($r) => trim($r['title'] ?? '') !== '')->values();
    $stages   = collect($mc['stages'] ?? [])->filter(fn($s) => trim($s['title'] ?? '') !== '')->values();
    $exams    = collect($mc['exams'] ?? [])->filter(fn($e) => trim($e['title'] ?? '') !== '')->values();
    $faq      = collect($mc['faq'] ?? [])->filter(fn($q) => trim($q['question'] ?? '') !== '')->values();

    $heroImage = !empty($mc['hero_image']) ? Storage::url($mc['hero_image']) : null;

    // Картинка либо загружена в админке (путь внутри storage), либо лежит
    // в проекте и задана адресом от корня сайта — тогда отдаём её как есть.
    $mediaUrl = static function (?string $path): ?string {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        return str_starts_with($path, '/') || str_starts_with($path, 'http')
            ? $path
            : Storage::url($path);
    };

    // Скидка исчезает сама на следующий день после указанной даты
    $discount = trim($mc['discount_text'] ?? '');
    $until    = trim($mc['discount_until'] ?? '');
    if ($discount !== '' && $until !== '') {
        try {
            $discount = \Illuminate\Support\Carbon::parse($until)->endOfDay()->isPast() ? '' : $discount;
        } catch (\Throwable) {
            // некорректная дата в настройках — показываем строку как есть
        }
    }
@endphp

<div class="mc-page">

    {{-- ПЕРВЫЙ ЭКРАН --}}
    <section class="mc-hero @if($heroImage) mc-hero--image @endif"
             @if($heroImage) style="--mc-hero-bg: url('{{ $heroImage }}');" @endif>
        <div class="mc-hero__inner">
            <div class="block_content__breadcrumbs">
                <div class="breadcrumb">{{ Breadcrumbs::render(Route::currentRouteName()) }}</div>
            </div>

            @if(!empty($mc['hero_eyebrow']))
                <div class="s-eye">{{ $mc['hero_eyebrow'] }}</div>
            @endif

            @if(!empty($mc['hero_title']))
                <h1 class="mc-hero__title">{!! $mc['hero_title'] !!}</h1>
            @endif

            @if(!empty($mc['hero_subtitle']))
                <div class="mc-hero__subtitle">{!! $mc['hero_subtitle'] !!}</div>
            @endif

            @if(!empty($mc['hero_lead']))
                <p class="mc-hero__lead">{!! $mc['hero_lead'] !!}</p>
            @endif

            @if($facts->isNotEmpty())
                <div class="mc-facts">
                    @foreach($facts as $fact)
                        <div class="mc-fact">
                            <div class="mc-fact__num">{{ $fact['num'] }}</div>
                            @if(!empty($fact['label']))
                                <div class="mc-fact__label">{{ $fact['label'] }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if($discount !== '')
                <div class="mc-discount">{!! $discount !!}</div>
            @endif

            @if(!empty($mc['hero_btn']))
                <a href="#mc-form" class="btn-primary mc-hero__btn">{{ $mc['hero_btn'] }}</a>
            @endif

            @if(!empty($mc['dates']) || !empty($mc['location']))
                <div class="mc-hero__meta">
                    @if(!empty($mc['dates']))<strong>{{ $mc['dates'] }}</strong>@endif
                    @if(!empty($mc['dates']) && !empty($mc['location']))<span class="mc-hero__sep">·</span>@endif
                    @if(!empty($mc['location'])){{ $mc['location'] }}@endif
                </div>
            @endif
        </div>
    </section>

    {{-- ДЛЯ КОГО --}}
    @if($audience->isNotEmpty())
        <section class="mc-audience home-section">
            <div class="container">
                <div class="section-head">
                    @if(!empty($mc['audience_eyebrow']))<div class="s-eye">{{ $mc['audience_eyebrow'] }}</div>@endif
                    @if(!empty($mc['audience_title']))<h2 class="section-title">{{ $mc['audience_title'] }}</h2>@endif
                    @if(!empty($mc['audience_lead']))<p class="section-lead">{!! $mc['audience_lead'] !!}</p>@endif
                </div>
                <div class="mc-audience__grid">
                    @foreach($audience as $item)
                        <div class="mc-audience__item">
                            <div class="mc-audience__media">
                                <img src="{{ $mediaUrl($item['image'] ?? null) ?? asset('images/master-comm/audience-placeholder.svg') }}"
                                     alt="{{ strip_tags($item['title']) }}" loading="lazy">
                            </div>
                            <div class="mc-audience__body">
                                <div class="mc-audience__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="mc-audience__title">{!! $item['title'] !!}</div>
                                @if(!empty($item['desc']))<div class="mc-audience__desc">{!! $item['desc'] !!}</div>@endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- КАКИЕ ЗАДАЧИ НАУЧИТЕСЬ РЕШАТЬ --}}
    @if($tasks->isNotEmpty())
        <section class="mc-tasks home-section">
            <div class="container">
                <div class="section-head">
                    @if(!empty($mc['tasks_eyebrow']))<div class="s-eye">{{ $mc['tasks_eyebrow'] }}</div>@endif
                    @if(!empty($mc['tasks_title']))<h2 class="section-title">{{ $mc['tasks_title'] }}</h2>@endif
                    @if(!empty($mc['tasks_lead']))<div class="section-lead">{!! $mc['tasks_lead'] !!}</div>@endif
                </div>
                <div class="mc-tasks__grid">
                    @foreach($tasks as $task)
                        <div class="mc-task">
                            <div class="mc-task__title">{!! $task['title'] !!}</div>
                            @if(!empty($task['desc']))<div class="mc-task__desc">{!! $task['desc'] !!}</div>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ЧТО ВЫ ПОЛУЧИТЕ --}}
    @if($results->isNotEmpty())
        <section class="mc-results home-section">
            <div class="container">
                <div class="section-head">
                    @if(!empty($mc['results_eyebrow']))<div class="s-eye">{{ $mc['results_eyebrow'] }}</div>@endif
                    @if(!empty($mc['results_title']))<h2 class="section-title">{{ $mc['results_title'] }}</h2>@endif
                    @if(!empty($mc['results_lead']))<div class="section-lead">{!! $mc['results_lead'] !!}</div>@endif
                </div>
                @php
                    // Иконки по смыслу пунктов из ТЗ: система переговоров,
                    // влияние, сложный собеседник, конфликт, результат,
                    // подтверждённый уровень. Если пунктов добавят больше —
                    // последняя иконка повторяется.
                    $resultIcons = [
                        '<path d="M4 5h16M4 12h10M4 19h7"/><circle cx="18.5" cy="16.5" r="3.5"/><path d="M21 19l2 2"/>',
                        '<path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"/><circle cx="12" cy="12" r="4"/>',
                        '<circle cx="8.5" cy="8" r="3"/><path d="M3 20c0-3.3 2.5-5.5 5.5-5.5S14 16.7 14 20"/><path d="M16 5h6v5l-2.2-1.6H16z"/>',
                        '<path d="M12 3l8 4.5v5c0 4.3-3.2 7.8-8 8.5-4.8-.7-8-4.2-8-8.5v-5z"/><path d="M9.5 12.5l1.8 1.8 3.4-3.6"/>',
                        '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="1"/>',
                        '<path d="M8 4h8v6a4 4 0 11-8 0z"/><path d="M8 5H5v2a3 3 0 003 3M16 5h3v2a3 3 0 01-3 3"/><path d="M9 20h6M12 14v6"/>',
                    ];
                @endphp
                <div class="mc-results__grid">
                    @foreach($results as $item)
                        <div class="mc-result">
                            <div class="mc-result__icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $resultIcons[min($loop->index, count($resultIcons) - 1)] !!}
                                </svg>
                            </div>
                            <div class="mc-result__title">{!! $item['title'] !!}</div>
                            @if(!empty($item['desc']))<div class="mc-result__desc">{!! $item['desc'] !!}</div>@endif
                        </div>
                    @endforeach
                </div>
                @if(!empty($mc['results_outro']))
                    <div class="mc-outro">{!! $mc['results_outro'] !!}</div>
                @endif
            </div>
        </section>
    @endif

    {{-- ЭТАПЫ ПРОГРАММЫ --}}
    @if($stages->isNotEmpty())
        <section class="mc-stages home-section" id="program">
            <div class="container">
                <div class="section-head">
                    @if(!empty($mc['stages_eyebrow']))<div class="s-eye">{{ $mc['stages_eyebrow'] }}</div>@endif
                    @if(!empty($mc['stages_title']))<h2 class="section-title">{{ $mc['stages_title'] }}</h2>@endif
                    @if(!empty($mc['stages_lead']))<p class="section-lead">{!! $mc['stages_lead'] !!}</p>@endif
                </div>

                @if(!empty($mc['stages_note']))
                    <div class="mc-stages__note">{!! $mc['stages_note'] !!}</div>
                @endif

                <div class="mc-stages__list">
                    @foreach($stages as $stage)
                        <article class="mc-stage">
                            <div class="mc-stage__side">
                                @if(!empty($stage['num']))<div class="mc-stage__num">{{ $stage['num'] }}</div>@endif
                                @if(!empty($stage['dates']))<div class="mc-stage__dates">{{ $stage['dates'] }}</div>@endif
                                @if(!empty($stage['image']))
                                    <div class="mc-stage__media">
                                        <img src="{{ $mediaUrl($stage['image']) }}" alt="{{ strip_tags($stage['title']) }}" loading="lazy">
                                    </div>
                                @endif
                            </div>
                            <div class="mc-stage__body">
                                <h3 class="mc-stage__title">
                                    @if(!empty($stage['link']))
                                        <a href="{{ $stage['link'] }}"><span>{!! $stage['title'] !!}</span><svg class="mc-stage__link-icon" width="17" height="17" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 12L12 6"/><path d="M6.8 5.6H12.4V11.2"/></svg></a>
                                    @else
                                        {!! $stage['title'] !!}
                                    @endif
                                </h3>
                                @if(!empty($stage['subtitle']))<div class="mc-stage__subtitle">{!! $stage['subtitle'] !!}</div>@endif
                                @if(!empty($stage['desc']))<div class="mc-stage__desc">{!! $stage['desc'] !!}</div>@endif

                                @php
                                    $points = collect(preg_split('~\r\n|\r|\n~', (string) ($stage['results'] ?? '')))
                                        ->map(fn($p) => trim(ltrim(trim($p), '-— ')))
                                        ->filter()
                                        ->values();
                                @endphp
                                @if($points->isNotEmpty())
                                    <div class="mc-stage__label">Ключевой результат этапа</div>
                                    <ul class="mc-stage__points">
                                        @foreach($points as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                @if(!empty($stage['exam']))
                                    <div class="mc-stage__exam">{!! $stage['exam'] !!}</div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ПРАКТИКА И ЭКЗАМЕНЫ --}}
    @if($exams->isNotEmpty())
        <section class="mc-exams home-section">
            <div class="container">
                <div class="section-head">
                    @if(!empty($mc['exams_eyebrow']))<div class="s-eye">{{ $mc['exams_eyebrow'] }}</div>@endif
                    @if(!empty($mc['exams_title']))<h2 class="section-title">{{ $mc['exams_title'] }}</h2>@endif
                    @if(!empty($mc['exams_lead']))<div class="section-lead">{!! $mc['exams_lead'] !!}</div>@endif
                </div>
                <div class="mc-exams__grid">
                    @foreach($exams as $exam)
                        <div class="mc-exam">
                            <div class="mc-exam__title">{!! $exam['title'] !!}</div>
                            @if(!empty($exam['desc']))<div class="mc-exam__desc">{!! $exam['desc'] !!}</div>@endif
                        </div>
                    @endforeach
                </div>
                @if(!empty($mc['exams_outro']))
                    <div class="mc-outro">{!! $mc['exams_outro'] !!}</div>
                @endif
            </div>
        </section>
    @endif

    {{-- СТОИМОСТЬ --}}
    @if(!empty($mc['price_value']))
        <section class="mc-price home-section" id="price">
            <div class="container">
                <div class="mc-price__card">
                    @if(!empty($mc['price_eyebrow']))<div class="s-eye">{{ $mc['price_eyebrow'] }}</div>@endif
                    @if(!empty($mc['price_title']))<div class="mc-price__title">{!! $mc['price_title'] !!}</div>@endif
                    <div class="mc-price__value">{{ $mc['price_value'] }}</div>
                    @if(!empty($mc['price_desc']))<p class="mc-price__desc">{!! $mc['price_desc'] !!}</p>@endif
                    @if($discount !== '')<div class="mc-price__discount">{!! $discount !!}</div>@endif
                    @if(!empty($mc['price_btn']))
                        <a href="#mc-form" class="btn-primary">{{ $mc['price_btn'] }}</a>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- О ТРЕНЕРЕ — общий блок с главной --}}
    <x-modules.about
        :title="$home['about_title'] ?? ''"
        :body="$home['about_body'] ?? ''"
        :facts="$constants['stats_about'] ?? []"
    />

    {{-- ОТЗЫВЫ --}}
    <x-modules.reviews :letters="$letters ?? collect()" />

    {{-- ВОПРОСЫ --}}
    @if($faq->isNotEmpty())
        <section class="mc-faq home-section">
            <div class="container">
                <div class="section-head">
                    @if(!empty($mc['faq_title']))<h2 class="section-title">{{ $mc['faq_title'] }}</h2>@endif
                </div>
                <div class="mc-faq__list">
                    @foreach($faq as $item)
                        <div class="mc-faq__item">
                            <button type="button" class="mc-faq__q" onclick="mcToggleFaq(this)">
                                <span>{!! $item['question'] !!}</span>
                                <svg class="mc-faq__icon" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M3 6l5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <div class="mc-faq__a">
                                <div class="mc-faq__a-inner">
                                    <div class="mc-faq__a-pad">{!! $item['answer'] ?? '' !!}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ФИНАЛЬНЫЙ БЛОК И ФОРМА --}}
    <section class="mc-final home-section" id="mc-form">
        <div class="container">
            @if(!empty($mc['final_title']) || !empty($mc['final_lead']))
                <div class="mc-final__head">
                    @if(!empty($mc['final_eyebrow']))<div class="s-eye">{{ $mc['final_eyebrow'] }}</div>@endif
                    @if(!empty($mc['final_title']))<h2 class="section-title">{!! $mc['final_title'] !!}</h2>@endif
                    @if(!empty($mc['final_lead']))<p class="mc-final__lead">{!! $mc['final_lead'] !!}</p>@endif
                </div>
            @endif

            <x-form.master-comm :title="$mc['form_title'] ?? 'Оставить заявку на участие'" />
        </div>
    </section>

</div><!-- .mc-page -->

<script>
    function mcToggleFaq(btn) {
        btn.parentElement.classList.toggle('open');
    }
</script>
