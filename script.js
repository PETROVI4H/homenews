/* =========================================================
   ЖК «Уютный» — script.js
   ========================================================= */

document.addEventListener('DOMContentLoaded', () => {

    /* ---- 1. Счётчик символов заголовка ---- */
    const titleInput   = document.getElementById('title');
    const titleCounter = document.getElementById('title-counter');
    if (titleInput && titleCounter) {
        const max = titleInput.maxLength || 200;
        const update = () => {
            const len = titleInput.value.length;
            titleCounter.textContent = `${len} / ${max}`;
            titleCounter.style.color = len > max * .9 ? '#c0392b' : '';
        };
        titleInput.addEventListener('input', update);
        update();
    }

    /* ---- 2. Радио-кнопки категорий ---- */
    document.querySelectorAll('.cat-radio').forEach(label => {
        const radio = label.querySelector('input[type=radio]');
        if (!radio) return;

        label.addEventListener('click', () => {
            // снять selected со всех
            document.querySelectorAll('.cat-radio').forEach(l => l.classList.remove('selected'));
            label.classList.add('selected');
            radio.checked = true;
        });
    });

    /* ---- 3. Авто-закрытие алертов ---- */
    document.querySelectorAll('.alert-success').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }, 4000);
    });

    /* ---- 4. Подсветка поискового запроса в карточках ---- */
    const urlParams = new URLSearchParams(window.location.search);
    const query = (urlParams.get('q') || '').trim();
    if (query) {
        const safeQ  = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        const regex  = new RegExp(`(${safeQ})`, 'gi');
        document.querySelectorAll('.ad-title').forEach(el => {
            el.innerHTML = el.textContent.replace(regex, '<mark>$1</mark>');
        });
    }

    /* ---- 5. Плавная прокрутка к форме регистрации ---- */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
        });
    });

});
