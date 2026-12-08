<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Правки по согласованию с заказчиком (переписка 08.12.2026):
 *
 * 1. Вступление в блоке «Какие задачи вы научитесь решать» — одним абзацем.
 * 2. Ответ на вопрос про один тренинг: посетить можно и один, и несколько.
 * 3. Названия этапов ведут на страницы соответствующих тренингов.
 */
return new class extends Migration
{
    /** Этап => адрес страницы тренинга */
    private const STAGE_LINKS = [
        'Этап 1' => '/trainings/master-kommunikatsij/osnovy-delovyh-kommunikatsiy',
        'Этап 2' => '/trainings/master-kommunikatsij/peregovory-v-biznese-professionalnyy-podhod',
        'Этап 3' => '/trainings/master-kommunikatsij/stili-vedeniya-peregovorov',
        'Этап 4' => '/trainings/master-kommunikatsij/zhestkie-peregovory',
    ];

    public function up(): void
    {
        $setting = DB::table('settings')->where('group', 'master_comm')->first();

        if (! $setting) {
            return;
        }

        $data = json_decode($setting->data ?? '[]', true) ?: [];

        // 1. Два абзаца сливаем в один
        $data['tasks_lead'] = '<p>Сложные переговоры редко идут по заранее подготовленному сценарию. '
            . 'Собеседник может давить, манипулировать, уходить от ответа, предъявлять необоснованные '
            . 'требования или занимать жёсткую позицию. Профессионализм переговорщика проявляется '
            . 'именно в таких ситуациях.</p>';

        // 2. Ответ про один тренинг
        foreach ($data['faq'] ?? [] as $i => $item) {
            if (str_contains($item['question'] ?? '', 'только один тренинг')) {
                $data['faq'][$i]['answer'] = '<p>Да, вы можете посетить один или несколько тренингов. '
                    . 'Полный курс из четырёх тренингов даёт системный результат, но каждый тренинг '
                    . 'самостоятелен и его можно пройти отдельно.</p>';
            }
        }

        // 3. Ссылки на страницы тренингов
        foreach ($data['stages'] ?? [] as $i => $stage) {
            $link = self::STAGE_LINKS[trim($stage['num'] ?? '')] ?? null;

            if ($link !== null) {
                $data['stages'][$i]['link'] = $link;
            }
        }

        DB::table('settings')->where('group', 'master_comm')->update([
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Текст возвращается правкой в админке — обратного шага не делаем
    }
};
