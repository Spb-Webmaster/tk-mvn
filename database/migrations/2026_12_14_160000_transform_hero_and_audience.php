<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * «Программа трансформации мышления», правка Ольги от 14.12.2026:
 * в шапке — название программы, а «Для кого эта программа» — отдельным
 * блоком ниже.
 *
 * Тексты из шапки переезжают в новый блок дословно. Шапка меняется,
 * только если в ней ещё стоит прежний «рабочий вариант» — правленое
 * в админке не трогаем.
 */
return new class extends Migration
{
    private const OLD_HERO = [
        'hero_eyebrow' => 'Для кого эта программа',
        'hero_title'   => 'Для тех, чьи амбиции не закончились на уровне должности, а выходят далеко за пределы своего функционала. Лидером может стать абсолютно каждый человек!',
        'hero_lead'    => 'Программа предназначена для специалистов и руководителей, которые хотят изменить свой уровень мышления и научиться видеть окружающий мир глазами руководителя и лидера.',
    ];

    private const NEW_HERO = [
        'hero_eyebrow' => 'Мастерская Василия Никольского',
        'hero_title'   => 'Программа трансформации мышления',
        'hero_lead'    => 'Два тренинга, которые меняют уровень мышления: от исполнителя — к руководителю, от руководителя — к лидеру.',
    ];

    public function up(): void
    {
        $this->apply(function (array $data): array {
            // Новый блок — из прежних текстов шапки
            $data['audience_eyebrow'] ??= self::OLD_HERO['hero_eyebrow'];
            $data['audience_title']   ??= self::OLD_HERO['hero_title'];
            $data['audience_text']    ??= self::OLD_HERO['hero_lead'];

            foreach (self::NEW_HERO as $key => $value) {
                if (($data[$key] ?? null) === self::OLD_HERO[$key]) {
                    $data[$key] = $value;
                }
            }

            return $data;
        });
    }

    public function down(): void
    {
        $this->apply(function (array $data): array {
            foreach (self::OLD_HERO as $key => $value) {
                if (($data[$key] ?? null) === self::NEW_HERO[$key]) {
                    $data[$key] = $value;
                }
            }

            unset($data['audience_eyebrow'], $data['audience_title'], $data['audience_text']);

            return $data;
        });
    }

    private function apply(callable $change): void
    {
        $setting = DB::table('settings')->where('group', 'transform')->first();

        if (! $setting) {
            return;
        }

        $data = $change(json_decode($setting->data ?? '[]', true) ?: []);

        DB::table('settings')->where('group', 'transform')->update([
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }
};
