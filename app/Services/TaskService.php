<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function store($data)
    {
        return Task::create([
            'title'    => $data['title'],
            'status'   => $data['status'],
            'user_id'  => auth()->id(),
            'due_date' => $data['due_date'] ?? null,
        ]);
    }

    public function update(array $data,Task $task)
    {
         $task->update($data);
         $task->fresh();
    }

    public function filterTask($status): Collection
    {
        return Task::where('user_id',auth()->id())
            ->where('status', $status)
            ->get();
    }

    public function getTask($task){
        if($task->user_id != auth()->id()){
            abort(403);
        }

        return $task;
    }

}
