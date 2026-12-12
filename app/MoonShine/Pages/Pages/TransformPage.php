<?php

declare(strict_types=1);

namespace App\MoonShine\Pages\Pages;

/**
 * «Программа трансформации мышления»: та же страница программы, что
 * у переговорщиков, со своими текстами. Этапы и их тренинги правятся
 * в разделах «Обучение → Уровни» и «Обучение → Страницы».
 */
class TransformPage extends MasterPage
{
    protected string $settingsGroup = 'transform';

    public function getTitle(): string
    {
        return 'Программа трансформации мышления';
    }
}
