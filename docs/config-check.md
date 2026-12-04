# Конфигурация безопасности (config-check.md)

Команда: 3, проект: shopping-list, стек: Laravel

## 1. Секреты (.env)
- **.env в .gitignore:** Да. Файл добавлен в `.gitignore` (строка 2).
- **В репозитории только .env.example:** Да. `git ls-files | grep .env` показывает только `.env.example`.
- **История Git:** Проверена командой `git log --all --full-history -- .env`. Совпадений не найдено, секреты в историю не попадали.
![alt text](image-3.png)

## 2. Зависимости
- **Список библиотек:** Laravel 13, Laravel Breeze, Tailwind CSS (через Vite), и другие. Полный список доступен по команде `composer show`.
- **Проверка уязвимостей:** Запущена команда `composer audit`. Результат: уязвимостей не обнаружено (`No security vulnerability advisories found`).
- **Обновления:** Все пакеты обновлены до актуальных версий. Задач по обновлению не требуется.
![alt text](image-4.png)

## 3. HTTPS и заголовки безопасности

**Проверка заголовков:**
Заголовки проверены через F12 -> Network -> Response Headers для главной страницы (`http://127.0.0.1:8000`).

**Обнаруженные заголовки безопасности (настроены через middleware `acolyte/laravel-security`):**
- `X-Content-Type-Options`: `nosniff` (запрещает браузеру определять MIME-тип самостоятельно).
- `X-Frame-Options`: `SAMEORIGIN` (защита от кликджекинга).
- `Referrer-Policy`: `strict-origin-when-cross-origin` (ограничивает передачу реферера).
- `Strict-Transport-Security`: отсутствует на локальном сервере (так как нет HTTPS). На продакшене будет включен.

<<<<<<< HEAD
**Вывод:** Заголовки безопасности успешно настроены. HTTPS на локальном сервере не используется (только HTTP), но на продакшене планируется настроить Let's Encrypt и включить HSTS.
=======
**Заголовки безопасности (отсутствуют на локальном сервере):**
- `Strict-Transport-Security` (HSTS) — отсутствует, так как нет HTTPS.
- `Content-Security-Policy` (CSP) — отсутствует.
- `X-Content-Type-Options` — отсутствует.
- `X-Frame-Options` / `frame-ancestors` — отсутствует.
- `Referrer-Policy` — отсутствует.

**Выводы:** На локальном сервере разработки (`php artisan serve`) заголовки безопасности не настроены. Для продакшена их необходимо добавить через middleware Laravel или конфигурацию Nginx. В рамках учебного проекта это не требуется, но зафиксировано в отчете как зона роста.
>>>>>>> 6ed21f8d98d565847fd183c65dd62ce54fccc3d9
![alt text](image-5.png)


## 4. CSRF
- **Токены на формах:** Проверены файлы `lists/index.blade.php`, `lists/show.blade.php`, `profile/partials/update-profile-information-form.blade.php`. Во всех формах, меняющих данные, присутствует директива `@csrf`.
![alt text](image-6.png)
![alt text](image-7.png)

- **SameSite cookie:** В `config/session.php` установлено `'same_site' => 'lax'`.
![alt text](image-8.png)

## 5. Куки сессий

- **HttpOnly:** Да (проверено в F12 -> Application -> Cookies).
- **SameSite:** Lax (уже проверено в п. 4).
- **Secure:** Нет (на локальном сервере без HTTPS). На продакшене будет включено.
![alt text](image-9.png)

## 6. Самая опасная находка аудита зависимостей

По результатам `composer audit` критических уязвимостей в зависимостях не обнаружено (`No security vulnerability advisories found`). Все используемые пакеты (Laravel Framework, Breeze, Guzzle и др.) обновлены до актуальных версий.

Если бы уязвимость была найдена, самой опасной считалась бы та, которая позволяет выполнить произвольный код (RCE) или обойти аутентификацию. Поэтому рекомендуется регулярно запускать `composer audit` и обновлять зависимости.