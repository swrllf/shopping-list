# Аудит подсказок локальной модели (ai-audit.md)

Команда: 3, проект: backend (shopping-list)

| № | Гипотеза / Промпт | Что проверяли | Прогон | Результат | Доказательство |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | «Проверь, есть ли в `ShoppingListController@show` проверка владельца/участника/админа. Если нет — чужой список откроется по ID» | IDOR | User1 создал список (ID=1). User2 открыл `/lists/1`. | **Подтверждено** (404) | ![alt text](image-15.png) |
| 2 | «Проверь, пишется ли `Log::critical('BRUTE_FORCE_ALERT')` при `RateLimiter::attempts() >= 10` в `LoginRequest@authenticate`» | RateLimiter + алерт | 10 раз ввести неверный пароль. Открыть `storage/logs/laravel.log`. | **Подтверждено** (запись есть) | ![alt text](image-16.png) |
| 3 | «Проверь, есть ли `@csrf` в форме создания списка. Если убрать — Laravel вернёт 419» | CSRF | Убрать `@csrf`, отправить POST. | **опровергнуто**     | ![alt text](image-17.png) |
| 4 | «Проверь, экранируется ли `{{ $list->title }}` в `lists/index.blade.php`. Введи `<script>alert(1)</script>`» | XSS | Создать список с `<script>alert(1)</script>`, открыть `/lists`. | **Подтверждено** (скрипт не выполнен) | ![alt text](image-18.png) |
| 5 | «Проверь, подключён ли middleware `SecurityHeaders` в `bootstrap/app.php`. Если да — в ответе будет `X-Frame-Options: SAMEORIGIN`» | Заголовки безопасности | F12 → Network → Response Headers. | **Подтверждено** (заголовок есть) | ![alt text](image-19.png) |