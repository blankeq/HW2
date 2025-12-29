<?php

namespace App\Controller;

use App\Model\Task;
use App\Repository\TaskRepositoryInterface;

class TaskController {

    private TaskRepositoryInterface $repository;

    public function __construct(TaskRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function list(): string
    {
        $tasks = $this->repository->findAll();
        
        ob_start();
        include __DIR__ . '/../View/task_list.php';
        return ob_get_clean();
    }

    public function add(): string
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            
            if (empty($title)) {
                $error = 'Название задачи обязательно';
            } else {
                $task = new Task($title);
                $this->repository->add($task);
                
                header('Location: ?route=task/list');
                exit;
            }
        }
        
        ob_start();
        include __DIR__ . '/../View/task_form.php';
        return ob_get_clean();
    }

    public function toggleComplete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
        
            if ($id > 0) {
                $this->repository->toggleComplete($id);
            }
        }
        
        
        header('Location: ?route=task/list');
        exit;
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
        
            if ($id > 0) {
                $this->repository->delete($id);
            }
        }
        
        
        header('Location: ?route=task/list');
        exit;
    }
}