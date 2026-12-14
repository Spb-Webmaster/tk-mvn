@php
    // Шаблон многоэтапной программы: «Программа подготовки переговорщиков»,
    // «Программа трансформации мышления» и любые следующие такого же вида.
    //
    // Тексты берутся из своей группы настроек. Запасные тексты в коде
    // написаны для переговорщиков и подставляются только им ($masterDefaults):
    // у другой программы пустое поле так и остаётся пустым, а блок без
    // содержимого не выводится — иначе на чужой странице всплыли бы тексты
    // про переговоры.
    $ms  = $masterSettings ?? [];
    $def = $masterDefaults ?? true;
    $t   = static fn (string $key, string $fallback = ''): string
        => (string) (($ms[$key] ?? null) ?? ($def ? $fallback : ''));

    // Подпись у номера: «Уровень 1» у переговорщиков, «Этап 1» у других
    $levelWord = $t('levels_word', 'Уровень') ?: 'Уровень';

    $heroTitle = $t('hero_title', 'Многоуровневая программа подготовки переговорщиков <br>«<em>Программа подготовки переговорщиков для бизнеса</em>»');
    $heroLead  = $t('hero_lead', 'Системный курс развития переговорных компетенций — от основ делового общения до мастерства в жёстких коммуникациях.');

    $aboutTitle  = $t('about_title', 'Переговоры — это профессия');
    $aboutText   = $t('about_text', '<p>Любой бизнес начинается и заканчивается за столом переговоров. От того, кто сядет за этот стол, зависит не только сохранение ресурсов организации, но и возможно судьба самого бизнеса и его собственников.</p><p>Программа «Программа подготовки переговорщиков для бизнеса» — это поэтапный путь от базовых навыков делового общения до уровня опытного переговорщика, способного работать в жёстких условиях и управлять сложными коммуникациями любого уровня.</p>');
    $aboutQuote  = $t('about_quote', 'Тренинг личная эффективность поможет научиться быть человеком, который всегда добивается поставленной цели.');
    $aboutAuthor = $t('about_quote_author', '— Василий Никольский, бизнес-тренер');

    // Блок «Для кого эта программа» под шапкой. Запасного текста нет ни
    // у одной программы: незаполненный блок просто не выводится.
    $audienceEyebrow = trim((string) ($ms['audience_eyebrow'] ?? ''));
    $audienceTitle   = trim((string) ($ms['audience_title'] ?? ''));
    $audienceText    = trim((string) ($ms['audience_text'] ?? ''));

    $methodCards = $ms['method_cards'] ?? ($def ? [
        ['title' => 'Практика, а не лекция', 'desc' => '80% времени — упражнения, ролевые игры, кейсы участников. Тренер не читает — он тренирует.'],
        ['title' => 'Малые группы',          'desc' => 'Оптимальный состав — 12 человек. Каждый участник получает личную обратную связь от тренера.'],
        ['title' => 'Видеоразбор',           'desc' => 'Ролевые игры записываются и анализируются. Участник видит себя со стороны — это ускоряет рост.'],
    ] : []);
    $methodCards = array_values(array_filter((array) $methodCards, fn ($c) => trim($c['title'] ?? '') !== ''));
@endphp

<div class="training-page master-page">
    <div class="news-page-header pad_t0_important  pad_b0_important">

    <div class="news-ph-inner">
        <div class="block_content__breadcrumbs"><div class="breadcrumb">{{ Breadcrumbs::render(Route::currentRouteName()) }}</div></div>
        <div class="ph-inner pad_l0_important pad_r0_important ">
            <div class="ph-left">

                <div class="ph-left-pad">
                    @if($t('hero_eyebrow', 'Флагманская программа') !== '')
                    <div class="page-eyebrow">{{ $t('hero_eyebrow', 'Флагманская программа') }}</div>
                    @endif
                    <h1 class="page-title">{!! $heroTitle !== '' ? $heroTitle : e($category->title ?? '') !!}</h1>
                    @if($heroLead !== '')
                    <p class="page-lead">{{ $heroLead }}</p>
                    @endif
                    @php
                        // Незаполненные поля мета-строки не выводятся совсем:
                        // ни подставленного значения по умолчанию, ни висящего разделителя.
                        $metaLevelsStrong   = trim($ms['meta_levels_strong'] ?? '');
                        $metaLevelsRest     = trim($ms['meta_levels_rest'] ?? '');
                        $metaLocationStrong = trim($ms['meta_location_strong'] ?? '');
                        $metaLocationRest   = trim($ms['meta_location_rest'] ?? '');
                        $metaStatus         = trim($ms['meta_status'] ?? '');
                    @endphp
                    @if($metaLevelsStrong !== '' || $metaLocationStrong !== '' || $metaStatus !== '')
                    <div class="hdr-meta">
                        @if($metaLevelsStrong !== '')
                        <div class="hm">
                            <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="7" r="5.5"/><path d="M7 4v3l2 1.5"/></svg>
                            <strong>{{ $metaLevelsStrong }}</strong>@if($metaLevelsRest !== '')&nbsp;· {{ $metaLevelsRest }}@endif
                        </div>
                        @endif
                        @if($metaLocationStrong !== '')
                        <div class="hm">
                            <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 1.5C4.5 1.5 2.5 3.5 2.5 6c0 3.5 4.5 6.5 4.5 6.5S11.5 9.5 11.5 6c0-2.5-2-4.5-4.5-4.5z"/><circle cx="7" cy="6" r="1.5"/></svg>
                            <strong>{{ $metaLocationStrong }}</strong>@if($metaLocationRest !== '')&nbsp;· {{ $metaLocationRest }}@endif
                        </div>
                        @endif
                        @if($metaStatus !== '')
                        <div class="hm">
                            <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="10" height="9" rx="1"/><path d="M5 1.5v3M9 1.5v3M2 6.5h10"/></svg>
                            <strong>{{ $metaStatus }}</strong>&nbsp;· {{ date("Y") }}
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>




    <!-- MAIN LAYOUT -->
    <div class="page-wrap">
        <div class="main-col">

            <!-- ДЛЯ КОГО ЭТА ПРОГРАММА -->
            @if($audienceTitle !== '' || $audienceText !== '')
            <div class="blk audience-blk">
                <div class="s-eye">{{ $audienceEyebrow !== '' ? $audienceEyebrow : 'Для кого эта программа' }}</div>
                @if($audienceTitle !== '')
                <h2 class="s-ttl">{{ $audienceTitle }}</h2>
                @endif
                @if($audienceText !== '')
                <p class="blk-lead">{{ $audienceText }}</p>
                @endif
            </div>
            @endif

            <!-- О ПРОГРАММЕ -->
            @if($aboutTitle !== '' || trim(strip_tags($aboutText)) !== '')
            <div class="about">
                <div class="s-eye">{{ $t('about_eyebrow', 'О программе') }}</div>
                @if($aboutTitle !== '')
                <h2 class="s-ttl">{{ $aboutTitle }}</h2>
                @endif
                {!! $aboutText !!}
                @if($aboutQuote !== '')
                <div class="about-quote">
                    «{{ $aboutQuote }}»
                    @if($aboutAuthor !== '')
                    <span>{{ $aboutAuthor }}</span>
                    @endif
                </div>
                @endif
            </div>
            @endif

            <!-- STRUCTURE -->
            <div class="blk">
                <div class="s-eye">{{ $t('levels_eyebrow', 'Структура программы') }}</div>
                <h2 class="s-ttl">{{ $t('levels_title', 'Уровни подготовки') }}</h2>
                @if($t('levels_lead', 'Каждый уровень — самостоятельный тренинг, который можно пройти отдельно. Вместе они составляют полный путь переговорщика.') !== '')
                <p class="blk-lead">{{ $t('levels_lead', 'Каждый уровень — самостоятельный тренинг, который можно пройти отдельно. Вместе они составляют полный путь переговорщика.') }}</p>
                @endif

                <div class="levels" id="levels">

                    @php
                        $iconPairs = [
                            // Уровень 1
                            [
                                '<path d="M9 2a5 5 0 100 10A5 5 0 009 2z"/><path d="M5 14h8M9 12v4"/>',
                                '<path d="M3 9h12M9 3l6 6-6 6"/>',
                            ],
                            // Уровень 2
                            [
                                '<circle cx="9" cy="9" r="7"/><path d="M6 9h6M9 6l3 3-3 3"/>',
                                '<path d="M9 2l2 5h5l-4 3 1.5 5L9 12l-4.5 3L6 10 2 7h5z"/>',
                            ],
                            // Уровень 3
                            [
                                '<circle cx="9" cy="7" r="3.5"/><path d="M4 16c0-3 2.2-5 5-5s5 2 5 5"/><path d="M14 8l2 2-2 2"/>',
                                '<path d="M9 2c-2.5 0-4 1.5-4 3.5 0 1.5 1 3 2.5 3.5L9 10l1.5-1C12 8.5 13 7 13 5.5 13 3.5 11.5 2 9 2z"/><path d="M6 14c0-2 1.3-3.5 3-3.5s3 1.5 3 3.5"/><line x1="9" y1="12" x2="9" y2="16"/>',
                            ],
                            // Уровень 4
                            [
                                '<circle cx="9" cy="9" r="7"/><circle cx="9" cy="9" r="3"/><line x1="9" y1="2" x2="9" y2="4"/><line x1="9" y1="14" x2="9" y2="16"/>',
                                '<path d="M11 2L5 10h5l-1 6 7-8H11z"/>',
                            ],
                        ];
                    @endphp

                    {{-- Номер считается по порядку внутри программы, а не берётся
                         из поля «номер уровня»: у второй программы этапы тоже
                         должны начинаться с единицы --}}
                    @foreach ($masterLevels as $level)
                    @php $levelPos = $loop->iteration; @endphp
                    <div class="level-block" id="level-{{ $levelPos }}">
                        <div class="level-header">
                            @if($level->alternative)
                            <div class="level-num-col level-num-col--alt">
                                <div class="level-num level-num--practice">{!! nl2br(e($level->alternative)) !!}</div>
                            </div>
                            @else
                            <div class="level-num-col">
                                <div class="level-label">{{ $levelWord }}</div>
                                <div class="level-num">{{ $levelPos }}</div>
                            </div>
                            @endif
                            <div class="level-info-col">
                                <div class="level-tag">{{ $level->label ?: $level->title }}</div>
                                <div class="level-courses">

                                    @foreach ($level->trainings as $training)
                                    @php
                                        $categorySlug = $training->categories->first()?->slug ?? 'programma';
                                        $trainingUrl  = route('training.show', [$categorySlug, $training->slug]);
                                    @endphp
                                    <a class="level-course" href="{{ $trainingUrl }}">
                                        @php
                                            $pairIdx = ($levelPos - 1) % count($iconPairs);
                                            $iconPath = $iconPairs[$pairIdx][$loop->index % 2];
                                        @endphp
                                        <div class="level-course-icon">
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="var(--gold)" stroke-width="1.5" stroke-linecap="round">{!! $iconPath !!}</svg>
                                        </div>
                                        <div class="level-course-body">
                                            <div class="level-course-title">{{ $training->title }}</div>
                                            <div class="level-course-desc">{{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($training->short_desc)), 120) }}</div>
                                            <div class="level-course-meta">
                                                @if($training->ev_date_from)
                                                    <span>{{ $training->ev_day_month }} {{ $training->ev_date_from->year }}</span>
                                                @endif
                                                @if($training->ev_duration_days)
                                                    <span>{{ $training->ev_duration_days }}</span>
                                                @elseif($training->ev_time)
                                                    <span>{{ $training->ev_time }}</span>
                                                @endif
                                                @if($training->ev_price_legal)
                                                    <span>{{ number_format($training->ev_price_legal, 0, '.', ' ') }}&nbsp;₽</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="level-course-arrow">›</div>
                                    </a>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div><!-- /levels -->
            </div>

            <!-- METHODOLOGY -->
            @if(count($methodCards))
            <div class="blk">
                <div class="s-eye">{{ $t('method_eyebrow', 'Методология') }}</div>
                <h2 class="s-ttl">{{ $t('method_title', 'Как проходит обучение') }}</h2>
                <div class="format-grid">
                    @php
                        $methodIcons = [
                            '<rect x="4" y="6" width="24" height="20" rx="2"/><path d="M10 6V4M22 6V4M4 12h24"/><path d="M10 18h4M10 22h8"/>',
                            '<circle cx="16" cy="10" r="5"/><path d="M6 28c0-6 4.5-10 10-10s10 4 10 10"/><path d="M22 14l4 4-4 4"/>',
                            '<path d="M6 24l6-8 5 4 5-6 4 10"/><circle cx="8" cy="10" r="3"/>',
                        ];
                    @endphp
                    @foreach ($methodCards as $i => $card)
                    <div class="format-card card-hover">
                        <div class="format-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="format-icon">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="var(--gold)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{!! $methodIcons[$i] ?? '' !!}</svg>
                        </div>
                        <div class="format-title">{{ $card['title'] }}</div>
                        <div class="format-desc">{{ $card['desc'] ?? '' }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- REGISTRATION FORM -->
            @if($hasUpcomingEvents ?? false)
            <x-training.registration :price="(int) ($ms['reg_price'] ?? 0) ?: null" />
            @endif
        </div><!-- /main-col -->

        <!-- SIDEBAR -->
        <div class="sidebar">

            @if($hasUpcomingEvents ?? false)
                @php $masterPrices = \App\Models\Setting::getGroup('constants')->data ?? []; @endphp
                <x-training.price-card
                    :price="$def ? ($masterPrices['master_price_legal'] ?? null) : ((int) ($ms['reg_price'] ?? 0) ?: null)"
                    :fallback="$constants['price_on_request'] ?? ''"
                    note="За один модуль (2 дня). Для бронирования места — предоплата 50%."
                />
            @else
                {{-- Заглушка «мероприятия не планируются» заменена формой запроса --}}
                <x-form.sidebar-request />
            @endif

            <div class="sb-card">
                <div class="sb-nav-ttl pad_b15_important">Модули программы</div>
                <ul class="sb-nav">
                    @foreach ($masterLevels as $level)
                        @foreach ($level->trainings as $training)
                            @php
                                $sbCategorySlug = $training->categories->first()?->slug ?? 'programma';
                                $sbUrl = route('training.show', [$sbCategorySlug, $training->slug]);
                            @endphp
                            <li><a href="{{ $sbUrl }}">{{ $training->title }}</a></li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
@if($hasUpcomingEvents ?? false)
<x-modules.sb-card

    :title="$ms['sidebar_corp_title'] ?? null"
    :desc="$ms['sidebar_corp_text'] ?? null"
    :link="$ms['sidebar_corp_btn'] ?? null"

/>
@endif


        </div><!-- /sidebar -->
    </div><!-- /page-wrap -->

</div><!-- /training-page master-page -->

<script>
    function masterToggle(id, courseEl) {
        const detail = document.getElementById(id);
        const isOpen = detail.classList.contains('open');
        const levelBlock = courseEl.closest('.level-block');
        levelBlock.querySelectorAll('.program-detail').forEach(d => d.classList.remove('open'));
        levelBlock.querySelectorAll('.level-course-arrow').forEach(a => a.textContent = '›');
        if (!isOpen) {
            detail.classList.add('open');
            courseEl.querySelector('.level-course-arrow').textContent = '‹';
        }
    }
</script>
