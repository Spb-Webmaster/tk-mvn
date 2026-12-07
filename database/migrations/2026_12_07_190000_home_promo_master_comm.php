<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Анонс старта программы «Мастер сложных коммуникаций» на главной.
 *
 * Заполняет и включает блок, который выводится сразу под первым экраном.
 * Дальше он правится в админке: Страницы → Главная → «Анонс программы»,
 * там же выключается, когда набор закроется.
 */
return new class extends Migration
{
    public function up(): void
    {
        $setting = DB::table('settings')->where('group', 'home')->first();

        if (! $setting) {
            return;
        }

        $data = json_decode($setting->data ?? '[]', true) ?: [];

        // Если блок уже настраивали руками — не перетираем
        if (array_key_exists('promo_title', $data)) {
            return;
        }

        $data = array_merge($data, [
            'promo_enabled' => 1,
            'promo_eyebrow' => 'Старт новой программы',
            'promo_title'   => 'Стартует программа «Мастер сложных коммуникаций»',
            'promo_lead'    => 'Два уровня, четыре двухдневных тренинга и четыре полноценные практики. После каждого тренинга — два экзамена: теоретический и практический.',
            'promo_facts'   => [
                ['num' => '2', 'label' => 'уровня'],
                ['num' => '4', 'label' => 'тренинга'],
                ['num' => '4', 'label' => 'практики'],
                ['num' => '8', 'label' => 'экзаменов'],
            ],
            'promo_price' => 'Стоимость курса<br><strong>200 000 ₽</strong>',
            'promo_btn'   => 'Подробнее о программе',
            'promo_link'  => '/trainings/master-slozhnyh-kommunikatsij',
        ]);

        DB::table('settings')->where('group', 'home')->update([
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        $setting = DB::table('settings')->where('group', 'home')->first();

        if (! $setting) {
            return;
        }

        $data = json_decode($setting->data ?? '[]', true) ?: [];

        foreach (['promo_enabled', 'promo_eyebrow', 'promo_title', 'promo_lead', 'promo_facts', 'promo_price', 'promo_btn', 'promo_link'] as $key) {
            unset($data[$key]);
        }

        DB::table('settings')->where('group', 'home')->update([
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }
};
