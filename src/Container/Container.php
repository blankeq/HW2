<?php

namespace App\Container;

use PDO;
use App\Repository\TaskRepositoryInterface;
use App\Repository\FileTaskRepository;
use App\Repository\MySqlTaskRepository;
use App\Controller\TaskController;

class Container
{
    private static ?self $instance = null;
    private array $config;
    private array $instances = [];

    private function __construct()
    {
        // Загружаем конфигурацию
        $this->config = require __DIR__ . '\\..\\..\\config.php';
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        
        return self::$instance;
    }

    /**
     * Получить сервис из контейнера
     */
    public function get(string $className): object
    {
        if (!isset($this->instances[$className])) {
            $this->instances[$className] = $this->createInstance($className);
        }
        
        return $this->instances[$className];
    }

    /**
     * Проверить наличие сервиса в контейнере
     */
    public function has(string $className): bool
    {
        $availableServices = [
            PDO::class,
            FileTaskRepository::class,
            MySqlTaskRepository::class,
            TaskRepositoryInterface::class,
            TaskController::class,
        ];
        
        return in_array($className, $availableServices);
    }

    /**
     * Создать экземпляр сервиса
     */
    private function createInstance(string $className): object
    {
        return match ($className) {
            PDO::class => $this->createPdo(),
            FileTaskRepository::class => $this->createFileTaskRepository(),
            MySqlTaskRepository::class => $this->createMySqlTaskRepository(),
            TaskRepositoryInterface::class => $this->createTaskRepositoryInterface(),
            TaskController::class => $this->createTaskController(),
            default => throw new \Exception("Неизвестный сервис: {$className}")
        };
    }

    private function createPdo(): PDO
    {
        $dsn = $this->config['db']['dsn'] ?? '';
        $user = $this->config['db']['user'] ?? '';
        $pass = $this->config['db']['pass'] ?? '';
        $options = $this->config['db']['options'] ?? [];
        
        if (empty($dsn) || empty($user)) {
            throw new \Exception('Конфигурация базы данных неполная');
        }
        
        try {
            return new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e) {
            throw new \Exception('Ошибка подключения к базе данных: ' . $e->getMessage());
        }
    }

    private function createFileTaskRepository(): FileTaskRepository
    {
        $storagePath = $this->config['storage'] ?? '';
        
        if (empty($storagePath)) {
            throw new \Exception('Путь к хранилищу не настроен');
        }
        
        return new FileTaskRepository($storagePath);
    }

    private function createMySqlTaskRepository(): MySqlTaskRepository
    {
        return new MySqlTaskRepository($this->get(PDO::class));
    }

    private function createTaskRepositoryInterface(): TaskRepositoryInterface
    {
        $repositoryType = $this->config['repository'] ?? 'file';
        
        return match ($repositoryType) {
            'mysql' => $this->get(MySqlTaskRepository::class),
            'file' => $this->get(FileTaskRepository::class),
            default => throw new \Exception("Неизвестный тип репозитория: {$repositoryType}")
        };
    }

    private function createTaskController(): TaskController
    {
        return new TaskController(
            $this->get(TaskRepositoryInterface::class)
        );
    }

    /**
     * Получить конфигурацию
     */
    public function getConfig(): array
    {
        return $this->config;
    }

    /**
     * Получить тип репозитория из конфигурации
     */
    public function getRepositoryType(): string
    {
        return $this->config['repository'] ?? 'file';
    }

    /**
     * Получить путь к файловому хранилищу
     */
    public function getStoragePath(): string
    {
        return $this->config['storage'] ?? '';
    }

    /**
     * Очистить кэш экземпляров (полезно для тестирования)
     */
    public function clear(): void
    {
        $this->instances = [];
    }
}