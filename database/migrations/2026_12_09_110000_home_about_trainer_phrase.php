<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Блок «О тренере» на главной: по письму заказчика от 08.12.2026 фраза
 * про турниры для Газпром Нефти заменена на программу подготовки
 * переговорщиков.
 *
 * Меняется только эта фраза — остальной текст блока, набранный
 * в админке, остаётся как есть.
 */
return new class extends Migration
{
    private const OLD = 'Автор и ведущий межрегиональных турниров переговорщиков для Газпром Нефти.';

    private const NEW = 'Автор и ведущий многоуровневой программы подготовки переговорщиков для бизнеса.';

    public function up(): void
    {
        $this->swap(self::OLD, self::NEW);
    }

    public function down(): void
    {
        $this->swap(self::NEW, self::OLD);
    }

    private function swap(string $from, string $to): void
    {
        $setting = DB::table('settings')->where('group', 'home')->first();

        if (! $setting) {
            return;
        }

        $data = json_decode($setting->data ?? '[]', true) ?: [];

        if (! is_string($data['about_body'] ?? null) || ! str_contains($data['about_body'], $from)) {
            return;
        }

        $data['about_body'] = str_replace($from, $to, $data['about_body']);

        DB::table('settings')->where('group', 'home')->update([
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }
};
