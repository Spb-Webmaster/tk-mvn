@props([
    'title'  => 'Оставить заявку на участие',
    'source' => 'Мастер сложных коммуникаций',
])

{{--
    Заявка на курс «Мастер сложных коммуникаций».
    Классы .sbf* оставлены намеренно: их уже обслуживает
    resources/js/include/site/sidebar-request-form.js — отправка на /send-request,
    валидация и показ «Запрос отправлен!». Отличается только раскладка полей.
--}}
<div class="sbf mc-form">
    <form class="sbf-form" novalidate>
        <x-form.timestamp />
        <x-form.honeypot />
        <input type="hidden" name="source" value="{{ $source }}">

        <div class="mc-form__title">{{ $title }}</div>
        <p class="sbf-desc">Мы свяжемся с&nbsp;вами в&nbsp;течение рабочего дня, ответим на&nbsp;вопросы и&nbsp;забронируем место на&nbsp;курсе.</p>

        <div class="mc-form__grid">
            <div class="sbf-field">
                <label for="mcf-name">Имя</label>
                <input type="text" id="mcf-name" name="name" placeholder="Ваше имя" autocomplete="name" required>
            </div>
            <div class="sbf-field">
                <label for="mcf-phone">Телефон</label>
                <input type="tel" id="mcf-phone" name="phone" placeholder="+7(000)000-00-00" autocomplete="tel" class="imask" required>
            </div>
            <div class="sbf-field">
                <label for="mcf-email">E-mail</label>
                <input type="email" id="mcf-email" name="email" placeholder="name@company.ru" autocomplete="email">
            </div>
            <div class="sbf-field">
                <label for="mcf-position">Должность</label>
                <input type="text" id="mcf-position" name="position" placeholder="Коммерческий директор" autocomplete="organization-title">
            </div>
        </div>

        <x-form.agree />

        <button type="submit" class="sbf-submit">Записаться на курс</button>
    </form>

    <div class="sbf-success">
        <div class="sbf-success__title">Заявка отправлена!</div>
        <p class="sbf-desc">Мы получили вашу заявку и&nbsp;свяжемся с&nbsp;вами в&nbsp;течение рабочего дня.</p>
    </div>
</div>
