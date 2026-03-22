<?php

header("Content-type: application/json");

require_once("controllers/TaskController.php");

$method = $_SERVER['REQUEST_METHOD'];
$request = parse_url($_SERVER['REQUEST_URI']);
$path = $request['path'];
$uri = explode("/", $path);
$id = $uri[4] ?? null;
$id = is_numeric($id) ? (int)$id : null;

$controller  = new TaskController();


if ($method === "GET" && strpos($path, "/tasks") !== false){
    if ($id !== null) {
        $controller->getTasksById($id);
    }else{
        $controller->getTasks();
    }
}

if($method === "POST" && strpos($path, "/tasks") !== false){
    $input = json_decode(file_get_contents('php://input'), true);
    $controller->createTask($input);
}

if($method === "PUT" && strpos($path, "/tasks") !== false){
    $input = json_decode(file_get_contents('php://input'), true);
    $controller->updateTask($id, $input);
}
if($method === "DELETE" && strpos($path, "/tasks") !== false){
    $controller->deleteTask($id);
}
