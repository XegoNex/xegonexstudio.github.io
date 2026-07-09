<?php

declare(strict_types=1);

final class XegoStreakSite
{
    private HtmlBuilder $html;

    public function __construct()
    {
        $this->html = new HtmlBuilder();
    }

    public function render(): string
    {
        $this->html->raw('<!DOCTYPE html>');
        $this->html->tag('html', ['lang' => 'ru'], $this->buildDocument());
        return $this->html->render();
    }

    private function buildDocument(): string
    {
        $inner = new HtmlBuilder();
        $inner->raw($this->buildHead());
        $inner->tag('body', [], $this->buildBody());
        return $inner->render();
    }

    private function buildHead(): string
    {
        $head = new HtmlBuilder();
        $head->tag('meta', ['charset' => 'UTF-8']);
        $head->tag('meta', ['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1.0']);
        $head->tag('meta', ['name' => 'description', 'content' => XegoStreakConfig::DESCRIPTION]);
        $head->tag('meta', ['name' => 'theme-color', 'content' => '#0b0f14']);
        $head->tag('meta', ['property' => 'og:title', 'content' => XegoStreakConfig::PLUGIN_NAME]);
        $head->tag('meta', ['property' => 'og:description', 'content' => XegoStreakConfig::DESCRIPTION]);
        $head->tag('meta', ['property' => 'og:image', 'content' => XegoStreakConfig::asset(XegoStreakConfig::LOGO)]);
        $head->tag('meta', ['property' => 'og:type', 'content' => 'website']);
        $head->tag('title', [], XegoStreakConfig::PAGE_TITLE);
        $head->tag('link', ['rel' => 'preconnect', 'href' => 'https://fonts.googleapis.com']);
        $head->tag('link', ['rel' => 'preconnect', 'href' => 'https://fonts.gstatic.com', 'crossorigin' => true]);
        $head->tag('link', [
            'rel' => 'stylesheet',
            'href' => 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Syne:wght@500;600;700;800&display=swap',
        ]);
        $head->tag('link', ['rel' => 'stylesheet', 'href' => XegoStreakConfig::asset('assets/css/main.css')]);
        $head->tag('link', ['rel' => 'icon', 'type' => 'image/png', 'href' => XegoStreakConfig::asset(Config::LOGO)]);
        return $head->render();
    }

    private function buildBody(): string
    {
        $body = new HtmlBuilder();
        $body->raw($this->buildAmbient());
        $body->raw($this->buildHeader());
        $body->tag('main', ['class' => 'spec-page', 'data-spec-page' => 'true'], implode('', [
            $this->buildHero(),
            $this->buildContent(),
            $this->buildGallery(),
        ]));
        $body->raw($this->buildFooter());
        $body->raw(ProjectGallery::modalMarkup());
        $body->tag('script', ['src' => XegoStreakConfig::asset('assets/js/app.js'), 'defer' => true]);
        return $body->render();
    }

    private function buildAmbient(): string
    {
        $ambient = new HtmlBuilder();
        $ambient->tag('div', ['class' => 'ambient', 'aria-hidden' => 'true'], implode('', [
            (new HtmlBuilder())->tag('div', ['class' => 'ambient__orb ambient__orb--one'])->render(),
            (new HtmlBuilder())->tag('div', ['class' => 'ambient__orb ambient__orb--two'])->render(),
            (new HtmlBuilder())->tag('div', ['class' => 'ambient__grid'])->render(),
            (new HtmlBuilder())->tag('div', ['class' => 'ambient__noise'])->render(),
        ]));
        $ambient->tag('div', ['class' => 'cursor-glow', 'aria-hidden' => 'true']);
        return $ambient->render();
    }

    private function buildHeader(): string
    {
        $header = new HtmlBuilder();
        $navLinks = '';
        foreach (XegoStreakConfig::navigation() as $item) {
            $navLinks .= (new HtmlBuilder())->tag('a', [
                'href' => $item['href'],
                'class' => 'nav__link',
                'data-nav' => $item['id'],
            ], $item['label'])->render();
        }

        $header->tag('header', ['class' => 'header'], (new HtmlBuilder())->tag('div', ['class' => 'header__inner container'], implode('', [
            (new HtmlBuilder())->tag('a', ['href' => XegoStreakConfig::HOME_URL, 'class' => 'brand'], implode('', [
                (new HtmlBuilder())->tag('img', [
                    'src' => XegoStreakConfig::asset(Config::LOGO),
                    'alt' => Config::SITE_NAME,
                    'class' => 'brand__logo',
                    'width' => '48',
                    'height' => '48',
                ], null, true)->render(),
                (new HtmlBuilder())->tag('span', ['class' => 'brand__text'], Config::SITE_NAME)->render(),
            ]))->render(),
            (new HtmlBuilder())->tag('nav', ['class' => 'nav', 'aria-label' => 'Основная навигация'], $navLinks)->render(),
            (new HtmlBuilder())->tag('a', ['href' => '../#contact', 'class' => 'btn btn--primary btn--sm header__cta'], 'Начать проект')->render(),
            (new HtmlBuilder())->tag('button', [
                'class' => 'burger',
                'type' => 'button',
                'aria-label' => 'Открыть меню',
                'aria-expanded' => 'false',
                'data-burger' => 'true',
            ], implode('', [
                (new HtmlBuilder())->tag('span')->render(),
                (new HtmlBuilder())->tag('span')->render(),
                (new HtmlBuilder())->tag('span')->render(),
            ]))->render(),
        ]))->render()));

        $mobileLinks = '';
        foreach (XegoStreakConfig::navigation() as $item) {
            $mobileLinks .= (new HtmlBuilder())->tag('a', [
                'href' => $item['href'],
                'class' => 'mobile-nav__link',
            ], $item['label'])->render();
        }
        $header->tag('div', ['class' => 'mobile-nav', 'data-mobile-nav' => 'true', 'hidden' => true], implode('', [
            (new HtmlBuilder())->tag('nav', ['class' => 'mobile-nav__panel'], $mobileLinks)->render(),
        ]));

        return $header->render();
    }

    private function buildHero(): string
    {
        $studioLogo = XegoStreakConfig::asset(Config::LOGO);
        $hero = new HtmlBuilder();
        $hero->tag('section', ['class' => 'spec-hero section'], (new HtmlBuilder())->tag('div', ['class' => 'container'], (new HtmlBuilder())->tag('div', ['class' => 'spec-hero__bar reveal'], implode('', [
            (new HtmlBuilder())->tag('div', ['class' => 'hero__logo-wrap spec-hero__logo-wrap'], implode('', [
                (new HtmlBuilder())->tag('div', ['class' => 'hero__ring hero__ring--outer'])->render(),
                (new HtmlBuilder())->tag('div', ['class' => 'hero__ring hero__ring--inner'])->render(),
                (new HtmlBuilder())->tag('img', [
                    'src' => $studioLogo,
                    'alt' => Config::SITE_NAME,
                    'class' => 'hero__logo',
                    'width' => '320',
                    'height' => '320',
                ], null, true)->render(),
            ]))->render(),
            (new HtmlBuilder())->tag('div', ['class' => 'spec-hero__aside'], implode('', [
                (new HtmlBuilder())->tag('a', [
                    'href' => XegoStreakConfig::HOME_URL,
                    'class' => 'spec-home-btn',
                ], implode('', [
                    (new HtmlBuilder())->tag('span', ['class' => 'spec-home-btn__icon', 'aria-hidden' => 'true'])->render(),
                    (new HtmlBuilder())->tag('span', ['class' => 'spec-home-btn__text'], 'Вернуться в главное меню сайта')->render(),
                ]))->render(),
                (new HtmlBuilder())->tag('a', [
                    'href' => '#spec-content',
                    'class' => 'spec-scroll-hint',
                ], implode('', [
                    (new HtmlBuilder())->tag('span', ['class' => 'spec-scroll-hint__text'], 'Листай вниз')->render(),
                    (new HtmlBuilder())->tag('span', ['class' => 'spec-scroll-hint__arrow', 'aria-hidden' => 'true'])->render(),
                ]))->render(),
            ]))->render(),
        ]))->render())->render());
        return $hero->render();
    }

    private function buildContent(): string
    {
        $guiList = $this->buildList(XegoStreakConfig::guiFeatures());
        $commandsList = $this->buildList(XegoStreakConfig::commands());
        $capabilities = $this->buildChecklist(XegoStreakConfig::capabilities());
        $benefits = $this->buildChecklist(XegoStreakConfig::serverBenefits());

        $frame = (new HtmlBuilder())->tag('div', ['class' => 'spec-frame reveal'], implode('', [
            (new HtmlBuilder())->tag('div', ['class' => 'spec-frame__glow', 'aria-hidden' => 'true'])->render(),
            (new HtmlBuilder())->tag('div', ['class' => 'spec-frame__inner'], implode('', [
                $this->buildTextBlock('spec-line spec-line--hook', 'Игроки заходят один раз и пропадают?', 0),
                $this->buildTextBlock('spec-line', 'Вчера был онлайн...', 80),
                $this->buildTextBlock('spec-line', 'Сегодня уже нет.', 160),
                $this->buildTextBlock('spec-line spec-line--accent', 'Знакомая ситуация? Тогда у нас есть решение.', 240),
                $this->buildTextBlock('spec-line spec-line--title', 'XegoStreak — ежедневные награды и серии, которые заставляют возвращаться', 320),
                $this->buildTextBlock('spec-line', 'XegoStreak — это плагин от студии XegoNexStudio, который превращает ежедневный вход на сервер в увлекательную систему наград и игровых серий.', 400),
                $this->buildMeta(),
                $this->buildTextBlock('spec-line', 'Каждый новый день приближает игрока к следующей награде и увеличивает его личную серию посещений.', 480),
                $this->buildTextBlock('spec-line', 'Чем дольше серия — тем выше мотивация не пропустить ни одного дня.', 560),
                (new HtmlBuilder())->tag('h2', ['class' => 'spec-heading reveal', 'style' => '--reveal-delay:620ms'], 'Что есть в плагине?')->render(),
                (new HtmlBuilder())->tag('h3', ['class' => 'spec-subheading reveal', 'style' => '--reveal-delay:680ms'], '🎁 Система ежедневных наград')->render(),
                $this->buildTextBlock('spec-line spec-line--muted', 'Игрок может получать награды каждый день через красивое интерактивное меню.', 720),
                $this->buildTextBlock('spec-line spec-line--muted', 'Доступный день автоматически выделяется эффектом зачарования, а после получения награды воспроизводятся праздничные звуки и красивые партиклы.', 780),
                (new HtmlBuilder())->tag('h3', ['class' => 'spec-subheading reveal', 'style' => '--reveal-delay:840ms'], '✨ Полностью анимированные GUI')->render(),
                $this->buildTextBlock('spec-line spec-line--muted', 'Все меню открываются с плавной анимацией. Предметы появляются постепенно, создавая приятный эффект открытия интерфейса и делая взаимодействие с плагином более живым.', 880),
                $this->buildTextBlock('spec-line spec-line--muted', 'Меню поддерживает:', 940),
                (new HtmlBuilder())->tag('ul', ['class' => 'spec-list'], $guiList)->render(),
                (new HtmlBuilder())->tag('h3', ['class' => 'spec-subheading reveal', 'style' => '--reveal-delay:1020ms'], '🏆 Таблица лидеров')->render(),
                $this->buildTextBlock('spec-line spec-line--muted', 'Команда /xego leaders показывает игроков с самыми длинными сериями посещений. Игроки могут соревноваться друг с другом и стремиться попасть на вершину рейтинга.', 1060),
                (new HtmlBuilder())->tag('h3', ['class' => 'spec-subheading reveal', 'style' => '--reveal-delay:1120ms'], '⚙️ Административные возможности')->render(),
                $this->buildTextBlock('spec-line spec-line--muted', 'Для удобства администрации предусмотрены специальные команды.', 1160),
                $this->buildTextBlock('spec-line spec-line--muted', '/xego give <ник> — позволяет вручную добавить день серии любому игроку. Полезно после технических работ, ошибок сервера или других форс-мажорных ситуаций. После успешного выполнения команды администратор получает звуковое подтверждение, а игрок — уведомление в чате.', 1220),
                $this->buildTextBlock('spec-line spec-line--muted', '/xego reload — мгновенно перезагружает конфигурацию плагина без перезапуска сервера. Все изменения применяются на лету без потери данных игроков.', 1280),
                (new HtmlBuilder())->tag('h2', ['class' => 'spec-heading reveal', 'style' => '--reveal-delay:1340ms'], 'Команды')->render(),
                (new HtmlBuilder())->tag('ul', ['class' => 'spec-list'], $commandsList)->render(),
                (new HtmlBuilder())->tag('h2', ['class' => 'spec-heading reveal', 'style' => '--reveal-delay:1400ms'], 'Возможности')->render(),
                (new HtmlBuilder())->tag('ul', ['class' => 'spec-checklist'], $capabilities)->render(),
                (new HtmlBuilder())->tag('h2', ['class' => 'spec-heading reveal', 'style' => '--reveal-delay:1460ms'], 'Почему это полезно для сервера?')->render(),
                $this->buildTextBlock('spec-line', 'На большинстве серверов игроки быстро теряют привычку регулярно заходить.', 1520),
                $this->buildTextBlock('spec-line', 'С XegoStreak каждый пропущенный день становится ценным, а желание сохранить свою серию мотивирует игроков возвращаться снова и снова.', 1580),
                (new HtmlBuilder())->tag('ul', ['class' => 'spec-checklist'], $benefits)->render(),
            ]))->render(),
        ]))->render();

        return (new HtmlBuilder())->tag('section', ['class' => 'spec-content section', 'id' => 'spec-content'], (new HtmlBuilder())->tag('div', ['class' => 'container'], $frame))->render();
    }

    private function buildMeta(): string
    {
        $price = (new HtmlBuilder())->tag('div', [
            'class' => 'spec-meta__item reveal',
            'style' => '--reveal-delay:0ms',
        ], implode('', [
            (new HtmlBuilder())->tag('div', ['class' => 'spec-meta__head'], implode('', [
                (new HtmlBuilder())->tag('span', ['class' => 'spec-meta__emoji'], '💰')->render(),
                (new HtmlBuilder())->tag('span', ['class' => 'spec-meta__label'], 'ЦЕНА')->render(),
            ]))->render(),
            (new HtmlBuilder())->tag('div', ['class' => 'spec-meta__body'], (new HtmlBuilder())->tag('span', ['class' => 'spec-meta__value'], 'БЕСПЛАТНО')->render())->render(),
        ]))->render();

        

        $version = (new HtmlBuilder())->tag('div', [
            'class' => 'spec-meta__item reveal',
            'style' => '--reveal-delay:180ms',
        ], implode('', [
            (new HtmlBuilder())->tag('div', ['class' => 'spec-meta__head'], implode('', [
                (new HtmlBuilder())->tag('span', ['class' => 'spec-meta__emoji'], '💠')->render(),
                (new HtmlBuilder())->tag('span', ['class' => 'spec-meta__label'], 'Версия')->render(),
            ]))->render(),
            (new HtmlBuilder())->tag('div', ['class' => 'spec-meta__body'], (new HtmlBuilder())->tag('span', ['class' => 'spec-meta__value'], '1.21.1 Paper/Spigot')->render())->render(),
        ]))->render();

        $download = (new HtmlBuilder())->tag('div', [
            'class' => 'spec-meta__item spec-meta__item--download reveal',
            'style' => '--reveal-delay:270ms',
        ], (new HtmlBuilder())->tag('div', ['class' => 'spec-meta__download'], implode('', [
            (new HtmlBuilder())->tag('span', ['class' => 'spec-meta__download-emoji'], '🍕')->render(),
            (new HtmlBuilder())->tag('a', [
                'href' => XegoStreakConfig::DOWNLOAD_URL,
                'class' => 'spec-meta__download-btn',
                'target' => '_blank',
                'rel' => 'noopener noreferrer',
            ], 'Скачать')->render(),
        ]))->render())->render();

        return (new HtmlBuilder())->tag('div', ['class' => 'spec-meta'], $price . $photos . $version . $download)->render();
    }

    private function buildGallery(): string
    {
        $gallery = XegoStreakConfig::gallery();
        $json = json_encode($gallery, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $items = '';

        foreach ($gallery as $index => $src) {
            $items .= (new HtmlBuilder())->tag('figure', [
                'class' => 'spec-gallery__item reveal project-card--gallery',
                'style' => '--reveal-delay:' . ($index * 60) . 'ms',
                'data-project-gallery' => $json,
                'data-project-title' => XegoStreakConfig::PLUGIN_NAME,
                'tabindex' => '0',
                'role' => 'button',
            ], (new HtmlBuilder())->tag('img', [
                'src' => $src,
                'alt' => XegoStreakConfig::PLUGIN_NAME . ' — скриншот ' . ($index + 1),
                'class' => 'spec-gallery__img',
                'loading' => $index < 4 ? 'eager' : 'lazy',
            ], null, true)->render())->render();
        }

        return (new HtmlBuilder())->tag('section', ['class' => 'spec-gallery section'], (new HtmlBuilder())->tag('div', ['class' => 'container'], implode('', [
            (new HtmlBuilder())->tag('div', ['class' => 'section-head reveal'], implode('', [
                (new HtmlBuilder())->tag('p', ['class' => 'eyebrow'], 'Скриншоты')->render(),
                (new HtmlBuilder())->tag('h2', ['class' => 'section-head__title'], 'XegoStreak в игре')->render(),
            ]))->render(),
            (new HtmlBuilder())->tag('div', ['class' => 'spec-gallery__grid'], $items)->render(),
        ]))->render());
    }

    private function buildFooter(): string
    {
        return (new HtmlBuilder())->tag('footer', ['class' => 'footer'], (new HtmlBuilder())->tag('div', ['class' => 'container footer__inner'], implode('', [
            (new HtmlBuilder())->tag('div', ['class' => 'footer__brand'], implode('', [
                (new HtmlBuilder())->tag('img', [
                    'src' => XegoStreakConfig::asset(Config::LOGO),
                    'alt' => '',
                    'class' => 'footer__logo',
                    'width' => '32',
                    'height' => '32',
                    'aria-hidden' => 'true',
                ], null, true)->render(),
                (new HtmlBuilder())->tag('span', [], Config::SITE_NAME)->render(),
            ]))->render(),
            (new HtmlBuilder())->tag('p', ['class' => 'footer__copy'], '© ' . XegoStreakConfig::YEAR . ' ' . Config::SITE_NAME . '. Все права защищены.')->render(),
            (new HtmlBuilder())->tag('a', ['href' => XegoStreakConfig::HOME_URL, 'class' => 'footer__top'], 'На главную')->render(),
        ]))->render();
    }

    private function buildTextBlock(string $class, string $text, int $delay): string
    {
        return (new HtmlBuilder())->tag('p', [
            'class' => $class . ' reveal',
            'style' => '--reveal-delay:' . $delay . 'ms',
        ], $text)->render();
    }

    private function buildList(array $items): string
    {
        $markup = '';
        foreach ($items as $index => $item) {
            $markup .= (new HtmlBuilder())->tag('li', [
                'class' => 'spec-list__item reveal',
                'style' => '--reveal-delay:' . ($index * 55) . 'ms',
            ], $item)->render();
        }
        return $markup;
    }

    private function buildChecklist(array $items): string
    {
        $markup = '';
        foreach ($items as $index => $item) {
            $markup .= (new HtmlBuilder())->tag('li', [
                'class' => 'spec-checklist__item reveal',
                'style' => '--reveal-delay:' . ($index * 70) . 'ms',
            ], implode('', [
                (new HtmlBuilder())->tag('span', ['class' => 'spec-checklist__mark', 'aria-hidden' => 'true'], '✅')->render(),
                (new HtmlBuilder())->tag('span', [], $item)->render(),
            ]))->render();
        }
        return $markup;
    }
}
