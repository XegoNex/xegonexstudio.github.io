const fs = require('fs');
const path = require('path');

const gallery = Array.from({ length: 7 }, (_, i) => `../plugins/XegoStrike (${i + 1}).png`);
const galleryJson = JSON.stringify(gallery);

const guiFeatures = [
  'Заполнение пустых слотов декоративными стеклянными панелями',
  'Использование кастомных голов',
  'Настраиваемый дизайн интерфейса',
];

const commands = [
  '/xego daily — открыть меню ежедневных наград',
  '/xego claim — открыть меню ежедневных наград',
  '/xdaily — сокращённая команда',
  '/xclaim — сокращённая команда',
  '/xego leaders — открыть таблицу лидеров',
  '/xego give <ник> — добавить день серии игроку (админ)',
  '/xego reload — перезагрузить конфигурацию (админ)',
];

const capabilities = [
  'Система ежедневных наград',
  'Игровые серии (стриков)',
  'Полностью анимированные GUI',
  'Красивые звуки и визуальные эффекты',
  'Таблица лидеров по сериям',
  'Ручное начисление дней администрацией',
  'Горячая перезагрузка конфигурации',
  'Настройка через конфигурационные файлы',
  'Поддержка HEX-цветов и градиентов',
  'Permissions для административных команд',
];

const benefits = [
  'Больше ежедневного онлайна',
  'Выше удержание игроков',
  'Дух соревнования благодаря таблице лидеров',
  'Дополнительная мотивация заходить каждый день',
];

const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

const textBlock = (cls, text, delay) =>
  `<p class="${cls} reveal" style="--reveal-delay:${delay}ms">${esc(text)}</p>`;

const listItems = (items) =>
  items.map((item, i) =>
    `<li class="spec-list__item reveal" style="--reveal-delay:${i * 55}ms">${esc(item)}</li>`
  ).join('');

const checklistItems = (items) =>
  items.map((item, i) =>
    `<li class="spec-checklist__item reveal" style="--reveal-delay:${i * 70}ms"><span class="spec-checklist__mark" aria-hidden="true">✅</span><span>${esc(item)}</span></li>`
  ).join('');

const galleryItems = gallery.map((src, i) =>
  `<figure class="spec-gallery__item reveal project-card--gallery" style="--reveal-delay:${i * 60}ms" data-project-gallery='${galleryJson}' data-project-title="XegoStreak" tabindex="0" role="button"><img src="${src}" alt="XegoStreak — скриншот ${i + 1}" class="spec-gallery__img" loading="${i < 4 ? 'eager' : 'lazy'}"></figure>`
).join('');

const content = [
  textBlock('spec-line spec-line--hook', 'Игроки заходят один раз и пропадают?', 0),
  textBlock('spec-line', 'Вчера был онлайн...', 80),
  textBlock('spec-line', 'Сегодня уже нет.', 160),
  textBlock('spec-line spec-line--accent', 'Знакомая ситуация? Тогда у нас есть решение.', 240),
  textBlock('spec-line spec-line--title', 'XegoStreak — ежедневные награды и серии, которые заставляют возвращаться', 320),
  textBlock('spec-line', 'XegoStreak — это плагин от студии XegoNexStudio, который превращает ежедневный вход на сервер в увлекательную систему наград и игровых серий.', 400),
  `<div class="spec-meta"><div class="spec-meta__item reveal" style="--reveal-delay:0ms"><div class="spec-meta__head"><span class="spec-meta__emoji">💰</span><span class="spec-meta__label">ЦЕНА</span></div><div class="spec-meta__body"><span class="spec-meta__value">БЕСПЛАТНО</span></div></div><div class="spec-meta__item reveal" style="--reveal-delay:90ms"><div class="spec-meta__head"><span class="spec-meta__emoji">📎</span><span class="spec-meta__label">Фото плагина</span></div><div class="spec-meta__body"><a href="https://xegonex.github.io/xegostreak/" class="spec-meta__value spec-meta__link" target="_blank" rel="noopener noreferrer">xegonex.github.io/xegostreak/</a></div></div><div class="spec-meta__item reveal" style="--reveal-delay:180ms"><div class="spec-meta__head"><span class="spec-meta__emoji">💠</span><span class="spec-meta__label">Версия</span></div><div class="spec-meta__body"><span class="spec-meta__value">1.21.1 Paper/Spigot</span></div></div><div class="spec-meta__item spec-meta__item--download reveal" style="--reveal-delay:270ms"><div class="spec-meta__download"><span class="spec-meta__download-emoji">🍕</span><a href="https://drive.google.com/file/d/16o9iS8nwGldI_Vx_SiAA-Rg80NnnioiE/view?usp=sharing" class="spec-meta__download-btn" target="_blank" rel="noopener noreferrer">Скачать</a></div></div></div>`,
  textBlock('spec-line', 'Каждый новый день приближает игрока к следующей награде и увеличивает его личную серию посещений.', 480),
  textBlock('spec-line', 'Чем дольше серия — тем выше мотивация не пропустить ни одного дня.', 560),
  '<h2 class="spec-heading reveal" style="--reveal-delay:620ms">Что есть в плагине?</h2>',
  '<h3 class="spec-subheading reveal" style="--reveal-delay:680ms">🎁 Система ежедневных наград</h3>',
  textBlock('spec-line spec-line--muted', 'Игрок может получать награды каждый день через красивое интерактивное меню.', 720),
  textBlock('spec-line spec-line--muted', 'Доступный день автоматически выделяется эффектом зачарования, а после получения награды воспроизводятся праздничные звуки и красивые партиклы.', 780),
  '<h3 class="spec-subheading reveal" style="--reveal-delay:840ms">✨ Полностью анимированные GUI</h3>',
  textBlock('spec-line spec-line--muted', 'Все меню открываются с плавной анимацией. Предметы появляются постепенно, создавая приятный эффект открытия интерфейса и делая взаимодействие с плагином более живым.', 880),
  textBlock('spec-line spec-line--muted', 'Меню поддерживает:', 940),
  `<ul class="spec-list">${listItems(guiFeatures)}</ul>`,
  '<h3 class="spec-subheading reveal" style="--reveal-delay:1020ms">🏆 Таблица лидеров</h3>',
  textBlock('spec-line spec-line--muted', 'Команда /xego leaders показывает игроков с самыми длинными сериями посещений. Игроки могут соревноваться друг с другом и стремиться попасть на вершину рейтинга.', 1060),
  '<h3 class="spec-subheading reveal" style="--reveal-delay:1120ms">⚙️ Административные возможности</h3>',
  textBlock('spec-line spec-line--muted', 'Для удобства администрации предусмотрены специальные команды.', 1160),
  textBlock('spec-line spec-line--muted', '/xego give <ник> — позволяет вручную добавить день серии любому игроку. Полезно после технических работ, ошибок сервера или других форс-мажорных ситуаций. После успешного выполнения команды администратор получает звуковое подтверждение, а игрок — уведомление в чате.', 1220),
  textBlock('spec-line spec-line--muted', '/xego reload — мгновенно перезагружает конфигурацию плагина без перезапуска сервера. Все изменения применяются на лету без потери данных игроков.', 1280),
  '<h2 class="spec-heading reveal" style="--reveal-delay:1340ms">Команды</h2>',
  `<ul class="spec-list">${listItems(commands)}</ul>`,
  '<h2 class="spec-heading reveal" style="--reveal-delay:1400ms">Возможности</h2>',
  `<ul class="spec-checklist">${checklistItems(capabilities)}</ul>`,
  '<h2 class="spec-heading reveal" style="--reveal-delay:1460ms">Почему это полезно для сервера?</h2>',
  textBlock('spec-line', 'На большинстве серверов игроки быстро теряют привычку регулярно заходить.', 1520),
  textBlock('spec-line', 'С XegoStreak каждый пропущенный день становится ценным, а желание сохранить свою серию мотивирует игроков возвращаться снова и снова.', 1580),
  `<ul class="spec-checklist">${checklistItems(benefits)}</ul>`,
].join('');

const html = `<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="XegoStreak превращает ежедневный вход на сервер в увлекательную систему наград и игровых серий, мотивируя игроков возвращаться каждый день.">
<meta name="theme-color" content="#0b0f14">
<meta property="og:title" content="XegoStreak">
<meta property="og:description" content="XegoStreak превращает ежедневный вход на сервер в увлекательную систему наград и игровых серий, мотивируя игроков возвращаться каждый день.">
<meta property="og:image" content="../plugins/XegoStrike (1).png">
<meta property="og:type" content="website">
<title>XegoStreak — ежедневные награды и серии</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Syne:wght@500;600;700;800&display=swap">
<link rel="stylesheet" href="../assets/css/main.css">
<link rel="icon" type="image/png" href="../assets/img/xegonex.png">
</head>
<body>
<div class="ambient" aria-hidden="true"><div class="ambient__orb ambient__orb--one"></div><div class="ambient__orb ambient__orb--two"></div><div class="ambient__grid"></div><div class="ambient__noise"></div></div><div class="cursor-glow" aria-hidden="true"></div>
<header class="header"><div class="header__inner container"><a href="../" class="brand"><img src="../assets/img/xegonex.png" alt="XegoNexStudio" class="brand__logo" width="48" height="48"><span class="brand__text">XegoNexStudio</span></a><nav class="nav" aria-label="Основная навигация"><a href="../#home" class="nav__link" data-nav="home">Главная</a><a href="../#services" class="nav__link" data-nav="services">Услуги</a><a href="../#projects" class="nav__link" data-nav="projects">Проекты</a><a href="../#process" class="nav__link" data-nav="process">Процесс</a><a href="../#contact" class="nav__link" data-nav="contact">Контакты</a></nav><a href="../#contact" class="btn btn--primary btn--sm header__cta">Начать проект</a><button class="burger" type="button" aria-label="Открыть меню" aria-expanded="false" data-burger="true"><span></span><span></span><span></span></button></div></header>
<div class="mobile-nav" data-mobile-nav="true" hidden><nav class="mobile-nav__panel"><a href="../#home" class="mobile-nav__link">Главная</a><a href="../#services" class="mobile-nav__link">Услуги</a><a href="../#projects" class="mobile-nav__link">Проекты</a><a href="../#process" class="mobile-nav__link">Процесс</a><a href="../#contact" class="mobile-nav__link">Контакты</a></nav></div>
<main class="spec-page" data-spec-page="true">
<section class="spec-hero section"><div class="container"><div class="spec-hero__bar reveal"><div class="hero__logo-wrap spec-hero__logo-wrap"><div class="hero__ring hero__ring--outer"></div><div class="hero__ring hero__ring--inner"></div><img src="../assets/img/xegonex.png" alt="XegoNexStudio" class="hero__logo" width="320" height="320"></div><div class="spec-hero__aside"><a href="../" class="spec-home-btn"><span class="spec-home-btn__icon" aria-hidden="true"></span><span class="spec-home-btn__text">Вернуться в главное меню сайта</span></a><a href="#spec-content" class="spec-scroll-hint"><span class="spec-scroll-hint__text">Листай вниз</span><span class="spec-scroll-hint__arrow" aria-hidden="true"></span></a></div></div></div></section>
<section class="spec-content section" id="spec-content"><div class="container"><div class="spec-frame reveal"><div class="spec-frame__glow" aria-hidden="true"></div><div class="spec-frame__inner">${content}</div></div></div></section>
<section class="spec-gallery section"><div class="container"><div class="section-head reveal"><p class="eyebrow">Скриншоты</p><h2 class="section-head__title">XegoStreak в игре</h2></div><div class="spec-gallery__grid">${galleryItems}</div></div></section>
</main>
<footer class="footer"><div class="container footer__inner"><div class="footer__brand"><img src="../assets/img/xegonex.png" alt="" class="footer__logo" width="32" height="32" aria-hidden="true"><span>XegoNexStudio</span></div><p class="footer__copy">© 2026 XegoNexStudio. Все права защищены.</p><a href="../" class="footer__top">На главную</a></div></footer>
<div class="project-gallery" data-project-gallery-root="true" hidden aria-hidden="true"><div class="project-gallery__backdrop" data-gallery-backdrop="true"></div><div class="project-gallery__dialog" data-gallery-dialog="true" role="dialog" aria-modal="true"><div class="project-gallery__head"><h3 class="project-gallery__title" data-gallery-title="true"></h3><button type="button" class="project-gallery__close" data-gallery-close="true" aria-label="Закрыть"><span aria-hidden="true"></span><span aria-hidden="true"></span></button></div><div class="project-gallery__body"><div class="project-gallery__track" data-gallery-track="true"></div></div></div></div>
<script src="../assets/js/app.js" defer></script>
</body>
</html>
`;

const out = path.join(__dirname, 'index.html');
fs.writeFileSync(out, html, 'utf8');
console.log('Written:', out);
