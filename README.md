# Theme.Bootstrap

Базовая тема для MODx Revolution на основе [Bootstrap 5](https://getbootstrap.com/).

## Возможности

- Bootstrap 5.3.8
- Интеграция с pdoTools (pdoMenu, pdoCrumbs, pdoTitle, pdoPage)
- Адаптивная навигация с dropdown
- Готовые чанки для меню, хлебных крошек, списков и пагинации
- Настройка jQuery: none / 3.7.1 / 4.0.0
- Сниппет ThemeSeoTitle для заголовка страницы

## Требования

| MODX | PHP | pdoTools |
|------|-----|----------|
| 2.8.x | 7.4+ | 2.14.1-pl+ |
| 3.0–3.2 | 8.1+ | 3.1.1-pl+ |

## Установка

1. Скачайте пакет и установите через Package Management в MODX.
2. Создайте шаблон на основе `Bootstrap` или назначьте его документам.
3. Подключите чанки: Head, Navbar, Footer, Crumbs, Content.

При обновлении с 4.0.x выберите в установщике чанки Head, Navbar, Footer, Crumbs и Scripts для перезаписи — иначе останется старый markup и JS. Старый Footer ссылался на `jquery-3.7.1.min.js`, который теперь снова поставляется, поэтому 404 больше не возникает.

### Настройки

| Ключ | Значение по умолчанию | Описание |
|------|----------------------|----------|
| `themebootstrap_use_jquery` | `false` | Совместимость со старыми сайтами |
| `themebootstrap_jquery` | `none` | `none`, `3.7.1`, `4.0.0`, `4.0.0+migrate` |
| `themebootstrap_menu_level` | `2` | Глубина pdoMenu |
| `themebootstrap_page_limit` | `9` | Элементов на странице в Content.List |
| `themebootstrap_container` | `container` | `container` или `container-fluid` |
| `themebootstrap_color_mode` | `light` | `light`, `dark`, `auto` |
| `themebootstrap_og_image` | `` | Изображение Open Graph по умолчанию |
| `themebootstrap_twitter_site` | `` | Twitter @username для карточек |

### Отладка

Блок со временем, запросами и памятью в Footer показывается только при `debug=1`.

### Обновление

Breaking-изменения 4.2.0:
- Удалён `<base href>` из Head. Относительные ссылки в контенте теперь разрешаются относительно URL страницы.
- Заголовок ресурса теперь `<h1>`, карточки остаются `<h2>`.
- Шаблон использует skip-link, `<header>`, `<main id="content">`.

### Тестирование

- `php -l` для всех PHP-файлов.
- `php _build/build.transport.php` на MODX 2.8/3.2.
- `php _build/test/smoke.php` после сборки.
- Ручной smoke-чеклист: `docs/testing.md`.

## Чанки

| Чанк | Назначение |
|------|------------|
| Head / Meta / Scripts | `<head>`, OG/canonical, JS |
| Navbar + Menu.* | Меню (`pdoMenu`) |
| Crumbs + Crumbs.* | Хлебные крошки (`pdoCrumbs`) |
| Content | Текст ресурса |
| Content.List + Tpl.Card | Список дочерних + карточки (`pdoPage`) |
| Page.* | Пагинация Bootstrap |

Для раздела-каталога в контент или шаблон добавьте `[[$Content.List]]`.

## Структура

```
core/components/themebootstrap/
├── elements/          — шаблоны, чанки, сниппеты
├── lexicon/           — переводы
└── docs/              — документация

assets/components/themebootstrap/
├── css/               — Bootstrap CSS
└── js/                — Bootstrap JS, jQuery (опционально)
```

## Версия

4.2.0 — Bootstrap 5.3.8, jQuery 3.7.1/4.0.0 (выбор), MODX 2.8/3.x, pdoTools 2.14/3.1.
