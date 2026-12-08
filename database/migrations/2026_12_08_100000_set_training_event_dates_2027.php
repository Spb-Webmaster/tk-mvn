<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Даты четырёх тренингов на 2027 год: они наполняют расписание
 * (/schedule) и блок «Ближайшие мероприятия» на главной.
 *
 * Тренинги уже есть в базе, меняются только даты — привязка к программе,
 * цены и тексты не трогаются.
 */
return new class extends Migration
{
    /** slug => [начало, конец] */
    private const DATES = [
        'osnovy-delovyh-kommunikatsiy'                => ['2027-02-25', '2027-02-26'],
        'peregovory-v-biznese-professionalnyy-podhod' => ['2027-03-25', '2027-03-26'],
        'stili-vedeniya-peregovorov'                  => ['2027-04-22', '2027-04-23'],
        'zhestkie-peregovory'                         => ['2027-05-20', '2027-05-21'],
    ];

    public function up(): void
    {
        foreach (self::DATES as $slug => [$from, $to]) {
            DB::table('trainings')->where('slug', $slug)->update([
                'ev_date_from' => $from,
                'ev_date_to'   => $to,
                'updated_at'   => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('trainings')->whereIn('slug', array_keys(self::DATES))->update([
            'ev_date_from' => null,
            'ev_date_to'   => null,
            'updated_at'   => now(),
        ]);
    }
};
