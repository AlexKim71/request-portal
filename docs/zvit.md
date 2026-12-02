# Звіт про усунення зауважень до курсової роботи

## Виконані зміни

- Додано інтеграційні тести, які перевіряють заборону перегляду чужого звернення, приховування внутрішнього коментаря від клієнта та збереження запису історії разом зі зміною статусу.
- У документації маршрутів описано перегляд звернення менеджером і маршрути додавання коментарів клієнтом та менеджером.
- ER-модель містить `number (UK)`, `from_status (NULL)`, `is_internal (DEFAULT false)` і nullable `manager_id`.
- У діаграмі послідовності виправлено назви учасників і підписано кожне повідомлення, зокрема `POST /my/requests`, валідацію, `BEGIN`/`COMMIT` і записи до обох таблиць у транзакції.
- Фактичний стек для опису реалізації: PHP 8.2 і Laravel 12; драйвер БД задається конфігурацією середовища (у `.env.example` вказано SQLite).

## ER-модель

![ER-модель бази даних](er-model.png)

`client_requests.number` має обмеження `UNIQUE`. У `request_histories` поле `from_status` допускає `NULL` для початкового запису, а `is_internal` за замовчуванням дорівнює `false`.
У `client_requests.manager_id` допускається `NULL`, доки менеджера не призначено.

## Діаграма послідовності створення звернення

![Діаграма послідовності створення звернення](sequence-diagram.png)

## Узгоджений текст анотацій

Наведені тексти описують однакові призначення, ролі, правила статусів, історію та результати перевірок. Кількість тестів відповідає повному прогону на момент створення звіту.

### Анотація

Гаврилов О. В. Вебсистема керування зверненнями клієнтів корпоративного сайту: курсова робота зі спеціальності 122 «Комп'ютерні науки». Одеса: Національний університет «Одеська політехніка», 2026.

У роботі розглянуто автоматизацію обробки клієнтських звернень на корпоративному сайті. Розроблено вебзастосунок на PHP із фреймворком Laravel та архітектурою MVC. Система розмежовує ролі клієнта й менеджера: клієнт створює звернення та переглядає власну історію, а менеджер опрацьовує звернення й змінює їхні статуси за визначеними правилами. Зміни статусу та відповідний запис історії зберігаються в одній транзакції; внутрішні коментарі недоступні клієнту. Повний набір автоматизованих тестів пройшов успішно: 34 тести.

Ключові слова: вебзастосунок, звернення клієнтів, Laravel, PHP, рольовий доступ, історія змін, інтеграційне тестування.

### Abstract

Havrylov O. V. Web system for managing client requests on a corporate website: coursework in specialty 122 Computer Science. Odesa: Odesa Polytechnic National University, 2026.

This work addresses the automation of client request processing on a corporate website. A PHP web application based on Laravel and the MVC architecture was developed. The system separates client and manager roles: clients create requests and view their own public history, while managers process requests and change their statuses according to defined rules. Status changes and their corresponding history entries are stored in one transaction; internal comments are not accessible to clients. The complete automated test suite passed: 34 tests.

Keywords: web application, client requests, Laravel, PHP, role-based access, change history, integration testing.

## Перевірка

Запуск нових інтеграційних тестів:

```bash
php artisan test tests/Feature/RequestAccessAndHistoryTest.php
```

Результат цільового прогону: 3 тести пройшли успішно. Повний прогін `php artisan test`: 34 тести пройшли успішно (79 assertions).
