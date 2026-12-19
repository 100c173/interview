<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;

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
        Gate::authorize('view',$task);
        return $task;
    }

    public function delete($task){
        Gate::authorize('delete',$task);

        $task->delete();
    }

}
