<?php

class Task {
    private $pdo;
    private $allowedStatuses = ['pending', 'in_progress', 'done'];

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $task = $stmt->fetch();
        
        if (!$task) {
            throw new Exception("Task not found");
        }
        
        return $task;
    }

    public function create($data) {
        $this->validateData($data);
        
        $stmt = $this->pdo->prepare(
            "INSERT INTO tasks (title, description, status) VALUES (:title, :description, :status)"
        );
        
        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'pending'
        ]);
        
        return $this->getById($this->pdo->lastInsertId());
    }

    public function update($id, $data) {
        $this->validateData($data, true);
        
        $task = $this->getById($id);
        
        $fields = [];
        $params = ['id' => $id];
        
        if (isset($data['title'])) {
            $fields[] = 'title = :title';
            $params['title'] = $data['title'];
        }
        
        if (array_key_exists('description', $data)) {
            $fields[] = 'description = :description';
            $params['description'] = $data['description'];
        }
        
        if (isset($data['status'])) {
            $fields[] = 'status = :status';
            $params['status'] = $data['status'];
        }
        
        $fields[] = 'updated_at = CURRENT_TIMESTAMP';
        
        $sql = "UPDATE tasks SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        
        return $this->getById($id);
    }

    public function delete($id) {
        $task = $this->getById($id);
        
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->execute(['id' => $id]);
        
        return $task;
    }

    private function validateData($data, $isUpdate = false) {
        if (!$isUpdate && empty($data['title'])) {
            throw new Exception("Title is required");
        }
        
        if (isset($data['title']) && trim($data['title']) === '') {
            throw new Exception("Title cannot be empty");
        }
        
        if (isset($data['status']) && !in_array($data['status'], $this->allowedStatuses)) {
            throw new Exception("Invalid status. Allowed values: " . implode(', ', $this->allowedStatuses));
        }
    }
}
