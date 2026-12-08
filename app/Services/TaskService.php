<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function store($data)
    {
        return Task::create([
            'title' => $data['title'],
            'status' => $data['status'],
            'due_date' => $data['due_date'] ?? null,
        ]);
    }

    public function filterTask($status): Collection
    {
        return Task::where('status', $status)->get();
    }

}
