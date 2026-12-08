/**
 * Блок «перейти на полный курс» на странице тренинга.
 *
 * Пока блок виден на своём месте — он обычная карточка. Как только уходит
 * вверх за шапку, прилипает под неё узкой полосой во всю ширину окна:
 * остаются заголовок и кнопка, описание скрывается. При прокрутке назад
 * возвращается на место.
 *
 * Чтобы страница не дёргалась в момент прилипания, на месте блока остаётся
 * распорка той же высоты.
 */
export function courseSticky() {
    const block = document.querySelector('.to-course');

    if (!block) return;

    // На телефоне полоса съедала бы треть экрана — прилипание только
    // на планшете и шире
    const wide = window.matchMedia('(min-width: 768px)');

    const spacer = document.createElement('div');
    spacer.className = 'to-course__spacer';
    spacer.hidden = true;
    block.after(spacer);

    const navHeight = () => {
        const nav = document.querySelector('.site-nav');

        return nav ? Math.round(nav.getBoundingClientRect().height) : 0;
    };

    let stuck = false;
    // Запоминаем точку, где блок стоит в потоке: в прилипшем состоянии
    // сам блок уже не на месте и спросить его позицию нельзя
    let anchorTop = 0;

    const measure = () => {
        if (stuck) return;

        anchorTop = window.scrollY + block.getBoundingClientRect().top;
        spacer.style.height = block.offsetHeight + 'px';
    };

    const stick = () => {
        if (stuck) return;

        stuck = true;
        spacer.hidden = false;
        block.classList.add('to-course--stuck');
        block.style.top = navHeight() + 'px';
    };

    const unstick = () => {
        if (!stuck) return;

        stuck = false;
        block.classList.remove('to-course--stuck');
        block.style.top = '';
        spacer.hidden = true;
        measure();
    };

    const update = () => {
        if (!wide.matches) {
            unstick();

            return;
        }

        if (!stuck) measure();

        // Отпускаем чуть раньше, чем доходим до исходной точки: иначе
        // на границе блок успевает дёрнуться туда-обратно
        if (window.scrollY + navHeight() > anchorTop) {
            stick();
        } else {
            unstick();
        }
    };

    measure();
    update();

    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', () => {
        unstick();
        update();
    });
    wide.addEventListener('change', update);
}
