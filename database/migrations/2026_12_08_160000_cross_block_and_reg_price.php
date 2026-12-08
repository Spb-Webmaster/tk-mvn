<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 1. Текст блока, который со страниц отдельных тренингов ведёт
 *    на полный курс «Мастер сложных коммуникаций».
 * 2. Цена в форме записи на странице программы подготовки переговорщиков:
 *    раньше 36 000 ₽ были зашиты в шаблоне, теперь правятся в админке.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->patch('master_comm', [
            'cross_eyebrow' => 'Полная программа',
            'cross_title'   => 'Хотите освоить не только одну тему, а всю систему сложных коммуникаций?',
            'cross_desc'    => 'Посмотрите полную программу из четырёх тренингов, четырёх практик и восьми экзаменов.',
            'cross_btn'     => 'Смотреть программу',
            'course_link'   => '/trainings/master-slozhnyh-kommunikatsij',
        ]);

        $this->patch('master', [
            'reg_price' => '50000',
        ]);
    }

    public function down(): void
    {
        // Тексты и цена правятся в админке — обратного шага не делаем
    }

    /** Дописывает ключи в группу настроек, не трогая остальное */
    private function patch(string $group, array $values): void
    {
        $setting = DB::table('settings')->where('group', $group)->first();

        if (! $setting) {
            return;
        }

        $data = json_decode($setting->data ?? '[]', true) ?: [];

        foreach ($values as $key => $value) {
            // Уже заполненное вручную не перетираем
            if (! array_key_exists($key, $data) || $data[$key] === '' || $data[$key] === null) {
                $data[$key] = $value;
            }
        }

        DB::table('settings')->where('group', $group)->update([
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }
};
