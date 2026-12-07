# Медиа, Client, Laravel, WebSocket

## 1. Медиа модуля A

Заглушки: `module_a/img/*.svg`.  
На площадке скопируй файлы из конкурсного `media/` поверх `module_a/img/` и подключи шрифты.

## 2. Dark theme

`index_dark.html` → `<body class="theme-dark">` (переменные в `css/style.css`).

## 3. Intervention Image

```bash
cd module_b
composer require intervention/image
```

Уже используется в `Admin\RecipeController` и `App\Services\ImageService` (GD).

## 4. Vue Client header

```bash
cd module_v
cp .env.example .env
# VITE_CLIENT_LOGIN=твой_логин
npm run dev
```

## 5. Модалка удаления

`MyRecipesView.vue` — уже есть (`showConfirm` / modal-overlay).

## 6. Laravel skeleton

`composer.json`, `artisan`, `public/index.php`, `.htaccess`.

```bash
cd module_b
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## 7. WebSocket / Broadcast

Событие `App\Events\RecipeCreated` (канал `recipes`, event `new_recipe`).  
По умолчанию `BROADCAST_CONNECTION=log`.  
На площадке: Laravel Reverb или Pusher → те же имена канала/события во Vue.

## 8. JSON API

Выровнены ответы purchase / favorites / recipes (структурированные поля, 201/403/404).
