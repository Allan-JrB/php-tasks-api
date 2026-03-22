<?php

class Task
{
    public $id;
    public $title;
    public $done;
public function __construct($id, $title, $done = false){
    $this->id = $id;
    $this->title = $title;
    $this->done = $done;
}

public function toArray(){
    return[
        'id' => $this->id,
        'title' => $this->title,
        'done' => $this->done
    ];
}



}