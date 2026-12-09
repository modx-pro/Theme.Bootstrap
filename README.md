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

Опция jQuery: `none`, `3.7.1` (совместимость со старыми плагинами) или `4.0.0` (современный вариант). По умолчанию `none`.

Дополнительные настройки (4.2.0): уровень меню, лимит страницы, класс контейнера, цветовая схема (light/dark/auto), изображение OG и Twitter-аккаунт. Удалён `<base href>` из Head (breaking).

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
