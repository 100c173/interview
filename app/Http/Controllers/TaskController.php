<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskService $service ){}
    
    public function storeTask(CreateTaskRequest $request){
        $data = $request->validated();
        $task = $this->service->store($data);
        return response($task)  ; 
    }
}
