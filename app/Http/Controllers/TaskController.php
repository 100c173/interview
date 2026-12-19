<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function __construct(private TaskService $service)
    {
    }

    public function storeTask(CreateTaskRequest $request)
    {
        $data = $request->validated();
        $task = $this->service->store($data);
        return response()->json($task, 201);
    }

    public function updateTask(UpdateTaskRequest $request, Task $task)
    {

        $data = $request->validated();

        return $this->service->update($data, $task);
    }

    public function getTaskByStatus(Request $request)
    {
        $tasks = $this->service->filterTask($request->input('status'));
        return $tasks;
    }

    public function getTask(Task $task)
    {
        Gate::authorize('view',$task);

        $task = $this->service->getTask($task);
        return $task;
    }

    public function deleteTask(Task $task)
    {
        Gate::authorize('delete', $task);

        $this->service->delete($task);
        return response(null, 204);
    }


}
