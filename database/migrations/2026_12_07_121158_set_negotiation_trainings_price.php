<?php

use App\Models\Setting;
use App\Models\TrainingCategory;
use Illuminate\Database\Migrations\Migration;

/**
 * Новая стоимость тренингов программы подготовки переговорщиков — 50 000 ₽,
 * одинаково для юридических и физических лиц.
 *
 * Берём только уровни 1–3 — это сами тренинги. Уровень 4 «Практика · Турниры»
 * не трогаем: переговорные поединки идут вечерним форматом за 4 000 ₽,
 * у турнира своя цена.
 *
 * Заодно обновляем константу стоимости модуля: она показывается в карточке
 * на странице программы и иначе разошлась бы с ценами самих тренингов.
 */
return new class extends Migration
{
    private const PRICE = 50000;

    private const CATEGORY = 'master-kommunikatsij';

    /** Уровни, которые считаются тренингами */
    private const LEVELS = [1, 2, 3];

    public function up(): void
    {
        $category = TrainingCategory::where('slug', self::CATEGORY)->first();

        if (! $category) {
            return;
        }

        $category->trainings()
            ->whereHas('trainingLevel', fn ($q) => $q->whereIn('number', self::LEVELS))
            ->update([
                'ev_price_legal'      => self::PRICE,
                'ev_price_individual' => self::PRICE,
            ]);

        $setting = Setting::getGroup('constants');
        $data    = $setting->data ?? [];

        $data['master_price_legal']      = self::PRICE;
        $data['master_price_individual'] = self::PRICE;

        $setting->data = $data;
        $setting->save();
    }

    public function down(): void
    {
        // Прежние цены не восстанавливаем — они задаются в админке.
    }
};
