# Конструктор форм тестов и опросов

Стек: Apache, PHP 8.5, MySQL 8.4, Open Server Panel.

## Установка

1. Скопируйте `.env.example` → `.env`.
2. Импортируйте `db/schema.sql` в MySQL 8.4.
3. Выполните `composer install` и `composer dump-autoload`.
4. Настройте домен `otveti.local` в Open Server с **web-root** = `C:\OSPanel\home\otveti.local\public`.

## Запуск
Откройте http://otveti.local/