<?php

require_once "models/Task.php";
require_once "database.php";
$db = new Database();
$conn = $db->getConnection();
class TaskController {
    private $tasks;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    public function getTasks() {
       $stmt = $this->conn->query("SELECT * FROM tasks");
       $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
           echo json_encode($tasks);
    }

    public function getTasksById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM tasks WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($tasks) {
            echo json_encode($tasks);
        }else{
            http_response_code(404);
            echo json_encode(["Error" => "Task with id $id   not found"]);
        }
    }

    public function createTask($input) {
       $stmt = $this->conn->prepare("INSERT INTO tasks (title, done) VALUES (?,?)");
       $stmt->execute([$input["title"], false]);
       $id = $this->conn->lastInsertId();
       echo json_encode(["id" => $id, "title" => $input["title"], "done" => false]);

    }

        public function updateTask($id,$input) {
        $stmt = $this->conn->prepare("UPDATE tasks SET title = ?, done = ? WHERE id = ?");
        $stmt->execute([$input["title"], $input["done"], $id]);
        echo json_encode(["id" => $id, "title" => $input["title"], "done" => false]);
        }

        public function deleteTask($id){
        $stmt = $this->conn->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(["Message" => "Task with id $id has been deleted"]);
        }

}

