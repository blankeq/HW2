<?php 

return [
    'db' => [
        'dsn' => 'mysql:host=localhost;dbname=taskapp;charset=utf8mb4',
        'user' => 'boss', 
        'pass' => 'boss',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    ],
    'storage' => __DIR__ . '\\storage\\tasks.json',
    'repository' => 'mysql' // file или mysql
];

?>