<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    public function store($data){
        return Task::create([
            'title' => $data['title'],
            'status' => $data['status'],
        ]);
    }

}
