<?php

declare(strict_types=1);

namespace App\MoonShine\Pages\Pages;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use MoonShine\Crud\JsonResponse;
use MoonShine\Laravel\Pages\Page;
use MoonShine\Support\Attributes\AsyncMethod;
use MoonShine\Support\Enums\ToastType;
use MoonShine\TinyMce\Fields\TinyMce;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Tabs;
use MoonShine\UI\Components\Tabs\Tab;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

class MasterCommPage extends Page
{
    public function getTitle(): string
    {
        return 'Мастер сложных коммуникаций';
    }

    private function getSetting(): Setting
    {
        return Setting::getGroup('master_comm');
    }

    #[AsyncMethod]
    public function store(Request $request): JsonResponse
    {
        $setting = $this->getSetting();

        $data = $request->except(['_token', '_method']);

        $data['stages']   = $this->storeJsonImages($request, 'stages', ['image'], $data['stages'] ?? [], 'content/master-comm');
        $data['audience'] = $this->storeJsonImages($request, 'audience', ['image'], $data['audience'] ?? [], 'content/master-comm');

        $hero = $this->storeSingleImage($request, 'hero_image', $data, 'content/master-comm');
        if ($hero === null) {
            unset($data['hero_image']);
        } else {
            $data['hero_image'] = $hero;
        }

        // hidden_* — служебные поля MoonShine, в настройках им не место
        $data = array_filter($data, static fn (string $key): bool => ! str_starts_with($key, 'hidden_'), ARRAY_FILTER_USE_KEY);

        $setting->data = $data;
        $setting->save();

        return JsonResponse::make()->toast('Сохранено', ToastType::SUCCESS);
    }

    /**
     * Картинки внутри строк Json. Прежнее значение берётся из hidden_<поле>,
     * а не из базы по индексу строки, — иначе при удалении или перестановке
     * строк картинка «переезжает» к соседней.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    private function storeJsonImages(Request $request, string $jsonKey, array $imageFields, array $items, string $dir): array
    {
        foreach ($items as $index => $row) {
            foreach ($imageFields as $field) {
                $uploaded = $request->file("$jsonKey.$index.$field");
                $kept     = $row["hidden_$field"] ?? null;

                if ($uploaded instanceof UploadedFile) {
                    $items[$index][$field] = $uploaded->store($dir, 'public');
                } elseif (is_string($kept) && $kept !== '') {
                    $items[$index][$field] = $kept;
                } else {
                    unset($items[$index][$field]);
                }

                unset($items[$index]["hidden_$field"]);
            }
        }

        return array_values($items);
    }

    /** Одиночная картинка: null означает «снято крестиком», ключ тогда удаляется */
    private function storeSingleImage(Request $request, string $field, array $data, string $dir): ?string
    {
        $uploaded = $request->file($field);

        if ($uploaded instanceof UploadedFile) {
            return $uploaded->store($dir, 'public');
        }

        $kept = $data["hidden_$field"] ?? null;

        return is_string($kept) && $kept !== '' ? $kept : null;
    }

    private function form(): FormBuilder
    {
        return FormBuilder::make()
            ->asyncMethod('store')
            ->fill($this->getSetting()->data ?? [])
            ->fields([
                Box::make([
                    Tabs::make([

                        Tab::make('Первый экран', [
                            Box::make('Шапка', [
                                Text::make('Надзаголовок', 'hero_eyebrow')
                                    ->hint('Практическая программа профессионального развития'),
                                Text::make('Заголовок h1', 'hero_title')
                                    ->hint('Мастер сложных коммуникаций'),
                                Text::make('Подзаголовок', 'hero_subtitle')->unescape()
                                    ->hint('Управляйте диалогом. Влияйте на решения.'),
                                Textarea::make('Описание', 'hero_lead')->unescape(),
                                Image::make('Фоновое изображение', 'hero_image')
                                    ->disk('public')->dir('content/master-comm')
                                    ->allowedExtensions(['jpg', 'png', 'jpeg', 'webp'])
                                    ->removable(),
                            ]),
                            Box::make('Факты о программе (плитка)', [
                                Json::make('', 'hero_facts')->fields([
                                    Text::make('Значение', 'num')->hint('4 или 200 000 ₽'),
                                    Text::make('Подпись', 'label')->hint('двухдневных тренинга'),
                                ])->vertical()->creatable(limit: 6)->removable(),
                            ]),
                            Box::make('Скидка, кнопка и даты', [
                                Text::make('Строка о скидке', 'discount_text')->unescape()
                                    ->hint('Скидка за раннюю оплату до 31 декабря 2026 года — 10%'),
                                Text::make('Скидка действует до', 'discount_until')
                                    ->hint('ГГГГ-ММ-ДД, например 2026-12-31. После этой даты строка со скидкой пропадёт сама'),
                                Text::make('Текст кнопки', 'hero_btn')->hint('Записаться на курс'),
                                Text::make('Даты проведения', 'dates')->hint('25 февраля — 21 мая 2027 г.'),
                                Text::make('Место', 'location')->hint('Санкт-Петербург, место проведения уточняется'),
                            ]),
                        ])->icon('home'),

                        Tab::make('Для кого', [
                            Box::make('Заголовок блока', [
                                Text::make('Надзаголовок', 'audience_eyebrow')->hint('Для кого эта программа'),
                                Text::make('Заголовок', 'audience_title'),
                                Textarea::make('Описание', 'audience_lead')->unescape(),
                            ]),
                            Box::make('Аудитории', [
                                Json::make('', 'audience')->fields([
                                    Text::make('Кто', 'title')->unescape(),
                                    Textarea::make('Описание', 'desc')->unescape(),
                                    Image::make('Картинка', 'image')
                                        ->disk('public')->dir('content/master-comm')
                                        ->allowedExtensions(['jpg', 'png', 'jpeg', 'webp'])
                                        ->removable()
                                        ->hint('Горизонтальная, примерно 16:9. Пока не загружена — на сайте стоит заглушка'),
                                ])->vertical()->creatable(limit: 10)->removable(),
                            ]),
                        ])->icon('user-group'),

                        Tab::make('Задачи и результат', [
                            Box::make('Какие задачи научитесь решать', [
                                Text::make('Надзаголовок', 'tasks_eyebrow'),
                                Text::make('Заголовок', 'tasks_title'),
                                TinyMce::make('Вступление', 'tasks_lead'),
                                Json::make('Пункты', 'tasks')->fields([
                                    Text::make('Заголовок', 'title')->unescape(),
                                    Textarea::make('Описание', 'desc')->unescape(),
                                ])->vertical()->creatable(limit: 12)->removable(),
                            ]),
                            Box::make('Что вы получите', [
                                Text::make('Надзаголовок', 'results_eyebrow'),
                                Text::make('Заголовок', 'results_title'),
                                TinyMce::make('Вступление', 'results_lead'),
                                Json::make('Пункты', 'results')->fields([
                                    Text::make('Заголовок', 'title')->unescape(),
                                    Textarea::make('Описание', 'desc')->unescape(),
                                ])->vertical()->creatable(limit: 12)->removable(),
                                Textarea::make('Вывод под блоком', 'results_outro')->unescape(),
                            ]),
                        ])->icon('check-circle'),

                        Tab::make('Этапы программы', [
                            Box::make('Заголовок блока', [
                                Text::make('Надзаголовок', 'stages_eyebrow')->hint('Программа курса'),
                                Text::make('Заголовок', 'stages_title'),
                                Textarea::make('Описание', 'stages_lead')->unescape(),
                                Textarea::make('Условия проведения', 'stages_note')->unescape()
                                    ->hint('Все четыре модуля проходят очно. Каждый тренинг — два полных дня…'),
                            ]),
                            Box::make('Этапы', [
                                Json::make('', 'stages')->fields([
                                    Text::make('Номер этапа', 'num')->hint('Этап 1'),
                                    Text::make('Даты', 'dates')->hint('25–26 февраля 2027 г.'),
                                    Text::make('Название', 'title')->unescape(),
                                    Text::make('Подзаголовок', 'subtitle')->unescape(),
                                    Textarea::make('Описание', 'desc')->unescape(),
                                    Textarea::make('Ключевые результаты', 'results')->unescape()
                                        ->hint('По одному пункту на строку'),
                                    Text::make('Закрепление', 'exam')->unescape()
                                        ->hint('Практика и два экзамена: теоретический и практический'),
                                    Text::make('Ссылка на страницу тренинга', 'link')
                                        ->hint('Название этапа станет ссылкой. Например: /trainings/master-kommunikatsij/zhestkie-peregovory'),
                                    Image::make('Изображение', 'image')
                                        ->disk('public')->dir('content/master-comm')
                                        ->allowedExtensions(['jpg', 'png', 'jpeg', 'webp'])
                                        ->removable(),
                                ])->vertical()->creatable(limit: 10)->removable(),
                            ]),
                        ])->icon('academic-cap'),

                        Tab::make('Экзамены и цена', [
                            Box::make('Практика и экзамены', [
                                Text::make('Надзаголовок', 'exams_eyebrow'),
                                Text::make('Заголовок', 'exams_title'),
                                TinyMce::make('Описание', 'exams_lead'),
                                Json::make('Виды экзаменов', 'exams')->fields([
                                    Text::make('Название', 'title')->unescape(),
                                    Textarea::make('Описание', 'desc')->unescape(),
                                ])->vertical()->creatable(limit: 6)->removable(),
                                Textarea::make('Вывод', 'exams_outro')->unescape(),
                            ]),
                            Box::make('Стоимость', [
                                Text::make('Надзаголовок', 'price_eyebrow')->hint('Стоимость участия'),
                                Text::make('Название программы', 'price_title')->unescape(),
                                Text::make('Цена', 'price_value')->hint('200 000 ₽'),
                                Textarea::make('Пояснение', 'price_desc')->unescape(),
                                Text::make('Текст кнопки', 'price_btn')->hint('Забронировать место на курсе'),
                            ]),
                        ])->icon('currency-dollar'),

                        Tab::make('Вопросы и финал', [
                            Box::make('Ответы на вопросы', [
                                Text::make('Заголовок', 'faq_title')->hint('Ответы на вопросы'),
                                Json::make('Вопросы', 'faq')->fields([
                                    Text::make('Вопрос', 'question')->unescape(),
                                    TinyMce::make('Ответ', 'answer')->addOption('height', 250),
                                ])->vertical()->creatable(limit: 20)->removable(),
                            ]),
                            Box::make('Блок перед формой', [
                                Text::make('Надзаголовок', 'final_eyebrow'),
                                Text::make('Заголовок', 'final_title')->unescape(),
                                Textarea::make('Текст', 'final_lead')->unescape(),
                                Text::make('Заголовок формы', 'form_title')->hint('Оставить заявку на участие'),
                            ]),
                        ])->icon('question-mark-circle'),

                        // Блок-перелинковка со страниц отдельных тренингов.
                        // Появляется на странице тренинга, если на неё
                        // ссылается этап программы (вкладка «Этапы»).
                        Tab::make('Блок на страницах тренингов', [
                            Box::make('Текст', [
                                Text::make('Надзаголовок', 'cross_eyebrow')
                                    ->hint('Полная программа'),
                                Textarea::make('Заголовок', 'cross_title')->unescape()
                                    ->hint('Хотите освоить не только одну тему, а всю систему сложных коммуникаций?'),
                                Textarea::make('Описание', 'cross_desc')->unescape()
                                    ->hint('Посмотрите полную программу из четырёх тренингов, четырёх практик и восьми экзаменов.'),
                                Text::make('Текст кнопки', 'cross_btn')
                                    ->hint('Смотреть программу'),
                                Text::make('Ссылка на программу', 'course_link')
                                    ->hint('/trainings/master-slozhnyh-kommunikatsij'),
                            ]),
                        ])->icon('arrow-top-right-on-square'),

                        Tab::make('SEO', [
                            Text::make('Мета-заголовок', 'metatitle')->unescape(),
                            Text::make('Мета-описание', 'description')->unescape(),
                            Text::make('Ключевые слова', 'keywords')->unescape(),
                        ])->icon('magnifying-glass'),

                    ]),
                ]),
            ])
            ->submit('Сохранить', ['class' => 'btn-primary']);
    }

    protected function components(): iterable
    {
        yield $this->form();
    }
}
