<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * По письму заказчика от 08.12.2026: на страницах программ стоимость
 * не показываем, вместо неё — фраза о том, что она обсуждается
 * индивидуально.
 *
 * Цена снимается у всех программ, КРОМЕ тренингов «Программы подготовки
 * переговорщиков для бизнеса»: там цены назначены накануне, на них
 * завязаны расписание и форма записи.
 *
 * Прежние цены сохраняются в таблице-архиве — миграция обратима, и суммы
 * не теряются, если их понадобится вернуть.
 */
return new class extends Migration
{
    /** Программа, тренинги которой цену сохраняют */
    private const KEEP_CATEGORY = 'master-kommunikatsij';

    private const ARCHIVE = 'training_price_archive';

    private const PHRASE = 'Стоимость зависит от количества участников, продолжительности и обсуждается индивидуально с каждым Заказчиком.';

    public function up(): void
    {
        $keepIds = DB::table('training_training_category as tc')
            ->join('training_categories as c', 'c.id', '=', 'tc.training_category_id')
            ->where('c.slug', self::KEEP_CATEGORY)
            ->pluck('tc.training_id')
            ->all();

        $rows = DB::table('trainings')
            ->whereNotIn('id', $keepIds)
            ->where(function ($q) {
                $q->whereNotNull('ev_price_legal')->orWhereNotNull('ev_price_individual');
            })
            ->get(['id', 'ev_price_legal', 'ev_price_individual']);

        if (! DB::getSchemaBuilder()->hasTable(self::ARCHIVE)) {
            DB::getSchemaBuilder()->create(self::ARCHIVE, function ($table) {
                $table->unsignedBigInteger('training_id')->primary();
                $table->integer('ev_price_legal')->nullable();
                $table->integer('ev_price_individual')->nullable();
                $table->timestamp('archived_at')->nullable();
            });
        }

        foreach ($rows as $row) {
            DB::table(self::ARCHIVE)->updateOrInsert(
                ['training_id' => $row->id],
                [
                    'ev_price_legal'      => $row->ev_price_legal,
                    'ev_price_individual' => $row->ev_price_individual,
                    'archived_at'         => now(),
                ]
            );
        }

        DB::table('trainings')->whereIn('id', $rows->pluck('id'))->update([
            'ev_price_legal'      => null,
            'ev_price_individual' => null,
            'updated_at'          => now(),
        ]);

        // Фраза — в константы, чтобы правилась в админке
        $constants = DB::table('settings')->where('group', 'constants')->first();

        if ($constants) {
            $data = json_decode($constants->data ?? '[]', true) ?: [];

            if (trim((string) ($data['price_on_request'] ?? '')) === '') {
                $data['price_on_request'] = self::PHRASE;

                DB::table('settings')->where('group', 'constants')->update([
                    'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        if (! DB::getSchemaBuilder()->hasTable(self::ARCHIVE)) {
            return;
        }

        foreach (DB::table(self::ARCHIVE)->get() as $row) {
            DB::table('trainings')->where('id', $row->training_id)->update([
                'ev_price_legal'      => $row->ev_price_legal,
                'ev_price_individual' => $row->ev_price_individual,
            ]);
        }

        DB::getSchemaBuilder()->drop(self::ARCHIVE);
    }
};
