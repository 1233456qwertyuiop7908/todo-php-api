#!/bin/bash

# Скрипт для тестирования To-Do List REST API
# Убедитесь, что сервер запущен на localhost:8000

BASE_URL="http://localhost:8000"

echo "=== To-Do List API Testing ==="
echo "Base URL: $BASE_URL"
echo ""

# Проверка, что сервер запущен
echo "1. Проверка доступности сервера..."
curl -s -o /dev/null -w "%{http_code}" "$BASE_URL/tasks" | grep -q "200"
if [ $? -eq 0 ]; then
    echo "✅ Сервер доступен"
else
    echo "❌ Сервер недоступен. Запустите: php -S localhost:8000 -t public"
    exit 1
fi
echo ""

# Создание задачи
echo "2. Создание новой задачи..."
CREATE_RESPONSE=$(curl -s -X POST "$BASE_URL/tasks" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Тестовая задача",
    "description": "Описание тестовой задачи",
    "status": "pending"
  }')
echo "$CREATE_RESPONSE" | jq '.' 2>/dev/null || echo "$CREATE_RESPONSE"
TASK_ID=$(echo "$CREATE_RESPONSE" | grep -o '"id":[0-9]*' | cut -d':' -f2)
echo "Создана задача с ID: $TASK_ID"
echo ""

# Получение всех задач
echo "3. Получение всех задач..."
curl -s "$BASE_URL/tasks" | jq '.' 2>/dev/null || curl -s "$BASE_URL/tasks"
echo ""

# Получение задачи по ID
if [ ! -z "$TASK_ID" ]; then
    echo "4. Получение задачи по ID ($TASK_ID)..."
    curl -s "$BASE_URL/tasks/$TASK_ID" | jq '.' 2>/dev/null || curl -s "$BASE_URL/tasks/$TASK_ID"
    echo ""
fi

# Обновление задачи
if [ ! -z "$TASK_ID" ]; then
    echo "5. Обновление задачи ($TASK_ID)..."
    curl -s -X PUT "$BASE_URL/tasks/$TASK_ID" \
      -H "Content-Type: application/json" \
      -d '{
        "status": "in_progress",
        "description": "Обновленное описание"
      }' | jq '.' 2>/dev/null || curl -s -X PUT "$BASE_URL/tasks/$TASK_ID" \
      -H "Content-Type: application/json" \
      -d '{
        "status": "in_progress",
        "description": "Обновленное описание"
      }'
    echo ""
fi

# Создание еще одной задачи для теста
echo "6. Создание второй задачи..."
curl -s -X POST "$BASE_URL/tasks" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Вторая задача",
    "status": "done"
  }' | jq '.' 2>/dev/null || curl -s -X POST "$BASE_URL/tasks" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Вторая задача",
    "status": "done"
  }'
echo ""

# Получение всех задач после обновлений
echo "7. Получение всех задач после обновлений..."
curl -s "$BASE_URL/tasks" | jq '.' 2>/dev/null || curl -s "$BASE_URL/tasks"
echo ""

# Тест валидации - пустой title
echo "8. Тест валидации (пустой title)..."
curl -s -X POST "$BASE_URL/tasks" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "",
    "description": "Задача с пустым названием"
  }' | jq '.' 2>/dev/null || curl -s -X POST "$BASE_URL/tasks" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "",
    "description": "Задача с пустым названием"
  }'
echo ""

# Тест валидации - неверный статус
echo "9. Тест валидации (неверный статус)..."
curl -s -X POST "$BASE_URL/tasks" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Задача с неверным статусом",
    "status": "invalid_status"
  }' | jq '.' 2>/dev/null || curl -s -X POST "$BASE_URL/tasks" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Задача с неверным статусом",
    "status": "invalid_status"
  }'
echo ""

# Получение несуществующей задачи
echo "10. Получение несуществующей задачи..."
curl -s "$BASE_URL/tasks/999" | jq '.' 2>/dev/null || curl -s "$BASE_URL/tasks/999"
echo ""

# Удаление задачи
if [ ! -z "$TASK_ID" ]; then
    echo "11. Удаление задачи ($TASK_ID)..."
    curl -s -X DELETE "$BASE_URL/tasks/$TASK_ID" | jq '.' 2>/dev/null || curl -s -X DELETE "$BASE_URL/tasks/$TASK_ID"
    echo ""
fi

# Проверка удаления
if [ ! -z "$TASK_ID" ]; then
    echo "12. Проверка удаления задачи ($TASK_ID)..."
    curl -s "$BASE_URL/tasks/$TASK_ID" | jq '.' 2>/dev/null || curl -s "$BASE_URL/tasks/$TASK_ID"
    echo ""
fi

echo "=== Тестирование завершено ==="
