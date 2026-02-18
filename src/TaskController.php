<?php

class TaskController {
    private $task;

    public function __construct() {
        $this->task = new Task();
    }

    public function getAllTasks() {
        try {
            $tasks = $this->task->getAll();
            Router::sendJsonResponse($tasks);
        } catch (Exception $e) {
            Router::sendJsonResponse(['error' => $e->getMessage()], 500);
        }
    }

    public function getTask($params) {
        try {
            $task = $this->task->getById($params['id']);
            Router::sendJsonResponse($task);
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'not found') !== false) {
                Router::sendJsonResponse(['error' => $e->getMessage()], 404);
            } else {
                Router::sendJsonResponse(['error' => $e->getMessage()], 500);
            }
        }
    }

    public function createTask() {
        try {
            $data = Router::getRequestData();
            $task = $this->task->create($data);
            Router::sendJsonResponse($task, 201);
        } catch (Exception $e) {
            Router::sendJsonResponse(['error' => $e->getMessage()], 400);
        }
    }

    public function updateTask($params) {
        try {
            $data = Router::getRequestData();
            $task = $this->task->update($params['id'], $data);
            Router::sendJsonResponse($task);
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'not found') !== false) {
                Router::sendJsonResponse(['error' => $e->getMessage()], 404);
            } else {
                Router::sendJsonResponse(['error' => $e->getMessage()], 400);
            }
        }
    }

    public function deleteTask($params) {
        try {
            $task = $this->task->delete($params['id']);
            Router::sendJsonResponse(['message' => 'Task deleted successfully', 'task' => $task]);
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'not found') !== false) {
                Router::sendJsonResponse(['error' => $e->getMessage()], 404);
            } else {
                Router::sendJsonResponse(['error' => $e->getMessage()], 500);
            }
        }
    }
}
