<?php

use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

$app->get('/hello', function ($request, $response) {
    $response->getBody()->write("Hello World from Slim4!");
    return $response;
});

$app->get('/db-test', function ($request, $response) {
    try {
        $pdo = new PDO(
            "mysql:host=mysql;dbname=vitba_db;charset=utf8",
            "vitba_user",
            "vitba_pass"
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->query("SELECT NOW() as now_time");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $response->getBody()->write("DB connection OK! Time: " . $row['now_time']);
    } catch (PDOException $e) {
        $response->getBody()->write("DB connection failed: " . $e->getMessage());
    }
    return $response;
});

$app->run();