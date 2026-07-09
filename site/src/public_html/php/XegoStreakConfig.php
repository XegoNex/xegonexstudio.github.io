<?php

declare(strict_types=1);

final class XegoStreakConfig
{
    public const BASE = '../';
    public const PAGE_TITLE = 'XegoStreak — ежедневные награды и серии';
    public const DESCRIPTION = 'XegoStreak превращает ежедневный вход на сервер в увлекательную систему наград и игровых серий, мотивируя игроков возвращаться каждый день.';
    public const PLUGIN_NAME = 'XegoStreak';
    public const LOGO = 'plugins/XegoStrike (1).png';
    public const PHOTOS_URL = 'https://xegonex.github.io/xegostreak/';
    public const DOWNLOAD_URL = 'https://drive.google.com/file/d/16o9iS8nwGldI_Vx_SiAA-Rg80NnnioiE/view?usp=sharing';
    public const HOME_URL = '../';
    public const YEAR = 2026;
    public const GALLERY_COUNT = 7;

    public static function asset(string $path): string
    {
        return self::BASE . ltrim($path, '/');
    }

    public static function gallery(): array
    {
        $shots = [];
        for ($index = 1; $index <= self::GALLERY_COUNT; $index++) {
            $shots[] = self::asset('plugins/XegoStrike (' . $index . ').png');
        }
        return $shots;
    }

    public static function navigation(): array
    {
        return [
            ['id' => 'home', 'label' => 'Главная', 'href' => '../#home'],
            ['id' => 'services', 'label' => 'Услуги', 'href' => '../#services'],
            ['id' => 'projects', 'label' => 'Проекты', 'href' => '../#projects'],
            ['id' => 'process', 'label' => 'Процесс', 'href' => '../#process'],
            ['id' => 'contact', 'label' => 'Контакты', 'href' => '../#contact'],
        ];
    }

    public static function guiFeatures(): array
    {
        return [
            'Заполнение пустых слотов декоративными стеклянными панелями',
            'Использование кастомных голов',
            'Настраиваемый дизайн интерфейса',
        ];
    }

    public static function commands(): array
    {
        return [
            '/xego daily — открыть меню ежедневных наград',
            '/xego claim — открыть меню ежедневных наград',
            '/xdaily — сокращённая команда',
            '/xclaim — сокращённая команда',
            '/xego leaders — открыть таблицу лидеров',
            '/xego give <ник> — добавить день серии игроку (админ)',
            '/xego reload — перезагрузить конфигурацию (админ)',
        ];
    }

    public static function capabilities(): array
    {
        return [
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
    }

    public static function serverBenefits(): array
    {
        return [
            'Больше ежедневного онлайна',
            'Выше удержание игроков',
            'Дух соревнования благодаря таблице лидеров',
            'Дополнительная мотивация заходить каждый день',
        ];
    }
}
