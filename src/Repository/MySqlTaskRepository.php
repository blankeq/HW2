<?php 

namespace App\Repository;

use App\Model\Task;
use PDO;

class MySqlTaskRepository implements TaskRepositoryInterface 
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("
            SELECT id, title, completed, created_at 
            FROM tasks 
            ORDER BY id DESC
        ");
        
        $tasks = [];
        while ($row = $stmt->fetch()) {
            $tasks[] = new Task(
                $row['title'],
                (bool)$row['completed'],
                (int)$row['id'],
                $row['created_at']
            );
        }
        
        return $tasks;
    }

    public function add(Task $task): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO tasks (title, completed) 
            VALUES (:title, :completed)
        ");
        
        $stmt->execute([
            ':title' => $task->getTitle(),
            ':completed' => $task->isCompleted() ? 1 : 0
        ]);
    }

    public function toggleComplete(int $id): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE tasks 
            SET completed = NOT completed 
            WHERE id = :id
        ");
        
        $stmt->execute([':id' => $id]);
        
        if ($stmt->rowCount() === 0) {
            throw new \Exception("Задача с ID {$id} не найдена");
        }
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        if ($stmt->rowCount() === 0) {
            throw new \Exception("Задача с ID {$id} не найдена");
        }
    }
}

?>