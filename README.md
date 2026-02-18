# To-Do List REST API

Простой REST API для управления списком задач, написанный на чистом PHP с использованием SQLite.

## Структура проекта

```
tzPHP/
├── public/
│   └── index.php          # Точка входа
├── src/
│   ├── Database.php       # Класс для работы с базой данных
│   ├── Router.php         # Простой роутер
│   ├── Task.php           # Модель задачи
│   └── TaskController.php # Контроллер задач
├── database/
│   ├── schema.sql         # SQL схема таблицы
│   └── tasks.db           # Файл базы данных SQLite (создается автоматически)
└── README.md
```

## Требования

- PHP 7.4 или выше
- Расширение PDO
- Расширение PDO SQLite
- Веб-сервер (Apache, Nginx) или встроенный PHP сервер

## Установка и запуск

### Вариант 1: Встроенный PHP сервер (рекомендуется для разработки)

1. Клонируйте репозиторий:
```bash
git clone <repository-url>
cd tzPHP
```

2. Запустите встроенный PHP сервер:
```bash
php -S localhost:8000 -t public
```

API будет доступен по адресу: `http://localhost:8000`

### Вариант 2: Apache/Nginx

1. Разместите файлы проекта в директории веб-сервера
2. Убедитесь, что директория `database` доступна для записи
3. Настройте DocumentRoot на директорию `public`

## API Эндпоинты

### Получить все задачи
```
GET /tasks
```

### Получить задачу по ID
```
GET /tasks/{id}
```

### Создать новую задачу
```
POST /tasks
Content-Type: application/json

{
    "title": "Название задачи",
    "description": "Описание задачи (необязательно)",
    "status": "pending"
}
```

### Обновить задачу
```
PUT /tasks/{id}
Content-Type: application/json

{
    "title": "Обновленное название",
    "description": "Обновленное описание",
    "status": "in_progress"
}
```

### Удалить задачу
```
DELETE /tasks/{id}
```

## Статусы задач

- `pending` - ожидает выполнения
- `in_progress` - в процессе выполнения
- `done` - выполнена

## HTTP Коды ответов

- `200 OK` - Успешное выполнение запроса
- `201 Created` - Задача успешно создана
- `400 Bad Request` - Ошибка валидации данных
- `404 Not Found` - Задача не найдена
- `500 Internal Server Error` - Внутренняя ошибка сервера

## Примеры запросов

### Создание задачи
```bash
curl -X POST http://localhost:8000/tasks \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Изучить PHP",
    "description": "Пройти курс по PHP",
    "status": "pending"
  }'
```

### Получение всех задач
```bash
curl http://localhost:8000/tasks
```

### Получение задачи по ID
```bash
curl http://localhost:8000/tasks/1
```

### Обновление задачи
```bash
curl -X PUT http://localhost:8000/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{
    "status": "done"
  }'
```

### Удаление задачи
```bash
curl -X DELETE http://localhost:8000/tasks/1
```

## База данных

База данных SQLite автоматически создается при первом запросе. Файл базы данных находится в `database/tasks.db`.

Структура таблицы `tasks`:
- `id` - INTEGER PRIMARY KEY AUTOINCREMENT
- `title` - VARCHAR(255) NOT NULL
- `description` - TEXT (nullable)
- `status` - VARCHAR(50) DEFAULT 'pending'
- `created_at` - DATETIME DEFAULT CURRENT_TIMESTAMP
- `updated_at` - DATETIME DEFAULT CURRENT_TIMESTAMP

## Валидация

- `title` - обязательное поле, не может быть пустым
- `status` - должно быть одним из: `pending`, `in_progress`, `done`
- `description` - необязательное поле

## CORS

API поддерживает CORS и может использоваться с фронтенд-приложениями.
