<?php

require_once "models/Task.php";
class TaskController {
    private $tasks;

    public function __construct() {
        $this->tasks = [
            new Task(1,"Estudar PHP", false),
            new Task(2,"Estudar Ingles", false)
            ];
    }
    public function getTasks() {
       $result = array_map(fn($task) => $task->toArray(), $this->tasks);
       echo json_encode($result);
    }

    public function getTasksById($id) {
        foreach ($this->tasks as $task) {
            if($task->id == $id){
            echo json_encode($task->toArray());
            return;
            }
        }
        http_response_code(404);
        echo json_encode(["error" => "Not Found"]);
    }

    public function createTask($input) {
        $newTask = new Task(count($this->tasks)+1, $input['title'],$input['done']);
        $this->tasks[] = $newTask;
        echo json_encode($newTask->toArray());

    }

        public function updateTask($id,$input) {
            foreach ($this->tasks as $task) {
                if($task->id == $id){
                    if(isset($input['title'])){
                        $task->title = $input['title'];
                    }
                    if(isset($input['done'])){
                        $task->done = $input['done'];
                    }
                    echo json_encode($task->toArray());
                    return;
                }
            }
        http_response_code(404);
        echo json_encode(["ERROR" => "Task does not exist"]);
        }

        public function deleteTask($id) {
        foreach($this->tasks as $index => $task) {
            if($task->id == $id){
                array_splice($this->tasks, $index, 1);
                echo json_encode(["message" => "Task deleted"]);
                return;
            }
        }
        http_response_code(404);
            echo json_encode(["ERROR" => "Task does not exist"]);
        }




}

