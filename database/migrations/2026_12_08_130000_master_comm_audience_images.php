<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Фотографии в карточках блока «Для кого эта программа».
 *
 * Файлы лежат в самом проекте (public/images/master-comm), а не в storage:
 * storage/app/public исключён из выкладки, и загруженное туда локально
 * на боевой сервер не попадает.
 *
 * Снимки подобраны по смыслу карточки, менять их можно в админке:
 * Обучение → Мастер сложных коммуникаций → «Для кого».
 */
return new class extends Migration
{
    /** Ключевое слово из названия карточки => файл */
    private const IMAGES = [
        'Собственники'  => '/images/master-comm/5.webp', // разговор на высоком уровне, внимательное слушание
        'Коммерческие'  => '/images/master-comm/4.webp', // встреча с клиентом за столом переговоров
        'закупок'       => '/images/master-comm/3.webp', // рукопожатие — достигнутая договорённость
        'подразделений' => '/images/master-comm/1.webp', // руководитель обдумывает решение
        'Консультанты'  => '/images/master-comm/2.webp', // аргументация в сложном разговоре
    ];

    public function up(): void
    {
        $setting = DB::table('settings')->where('group', 'master_comm')->first();

        if (! $setting) {
            return;
        }

        $data = json_decode($setting->data ?? '[]', true) ?: [];

        foreach ($data['audience'] ?? [] as $i => $item) {
            // Загруженную вручную картинку не трогаем
            if (! empty($item['image'])) {
                continue;
            }

            foreach (self::IMAGES as $needle => $file) {
                if (str_contains($item['title'] ?? '', $needle)) {
                    $data['audience'][$i]['image'] = $file;
                    break;
                }
            }
        }

        DB::table('settings')->where('group', 'master_comm')->update([
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        $setting = DB::table('settings')->where('group', 'master_comm')->first();

        if (! $setting) {
            return;
        }

        $data = json_decode($setting->data ?? '[]', true) ?: [];

        foreach ($data['audience'] ?? [] as $i => $item) {
            if (str_starts_with((string) ($item['image'] ?? ''), '/images/master-comm/')) {
                unset($data['audience'][$i]['image']);
            }
        }

        DB::table('settings')->where('group', 'master_comm')->update([
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }
};
