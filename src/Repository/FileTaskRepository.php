<?php 

namespace App\Repository;

use App\Model\Task;

class FileTaskRepository implements TaskRepositoryInterface 
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
        $this->ensureFileExists();
    }

    public function findAll(): array
    {
        $handle = fopen($this->filePath, 'r');
        if (!$handle) {
            throw new \Exception("Не получилось открыть файл: {$this->filePath}");
        }

        flock($handle, LOCK_SH);
        
        $content = file_get_contents($this->filePath);
        if ($content === false) {
            flock($handle, LOCK_UN);
            fclose($handle);
            return [];
        }

        $data = json_decode($content, true) ?? [];
        flock($handle, LOCK_UN);
        fclose($handle);

        $tasks = [];
        foreach ($data as $item) {
            $tasks[] = new Task(
                $item['title'],
                (bool)($item['completed'] ?? false),
                $item['id'] ?? null,
                $item['createdAt'] ?? null
            );
        }

        return $tasks;
    }

    public function add(Task $task): void
    {
        $tasks = $this->findAll();
        $newId = empty($tasks) ? 1 : (max(array_map(fn($t) => $task->getId(), $tasks)) + 1);
        
        $reflection = new \ReflectionClass($task);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($task, $newId);

        $tasks[] = $task;

        $this->saveAll($tasks);
    }

    public function toggleComplete(int $id): void
    {
        $tasks = $this->findAll();
        foreach ($tasks as $task) {
            if ($task->getId() === $id) {
                $task->setCompleted(!$task->isCompleted());
                $this->saveAll($tasks);
                return;
            }
        }
        
        throw new \Exception("Задача с ID {$id} не найдена");
    }

    public function delete(int $id): void
    {
        $tasks = $this->findAll();
        $tasks = array_filter($tasks, fn($task) => $task->getId() !== $id);
        
        if (count($tasks) === count($this->findAll())) {
            throw new \Exception("Задача с ID {$id} не найдена");
        }
        
        $this->saveAll(array_values($tasks));
    }

    private function saveAll(array $tasks): void
    {
        $handle = fopen($this->filePath, 'w');
        if (!$handle) {
            throw new \Exception("Не получилось открыть файл для записи: {$this->filePath}");
        }

        //flock($handle, LOCK_EX);
        
        $data = array_map(function (Task $task) {
            return [
                'id' => $task->getId(),
                'title' => $task->getTitle(),
                'completed' => $task->isCompleted(),
                'createdAt' => $task->getCreatedAt()
            ];
        }, $tasks);

        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        if ($json === false) {
            flock($handle, LOCK_UN);
            fclose($handle);
            throw new \Exception('Ошибка преобразования в JSON');
        }

        $result = file_put_contents($this->filePath, $json);
        flock($handle, LOCK_UN);
        fclose($handle);

        if ($result === false) {
            throw new \Exception("Ошибка записи в файл: {$this->filePath}");
        }
    }

    private function ensureFileExists(): void
    {
        $dir = dirname($this->filePath);
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new \Exception("Нельзя создать папку: {$dir}");
        }

        if (!file_exists($this->filePath)) {
            if (file_put_contents($this->filePath, '[]') === false) {
                throw new \Exception("Нельзя создать файл: {$this->filePath}");
            }
        }
    }
}

?>