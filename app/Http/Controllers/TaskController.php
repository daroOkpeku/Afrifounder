<?php

namespace App\Http\Controllers;

use App\Http\Repository\Contracts\TaskRespositoryInterface;
use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\EditTaskRequest;
use App\Http\Resources\Taskresource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    public $taskinterface;
    public function __construct(TaskRespositoryInterface $taskinterface)
    {
        $this->taskinterface = $taskinterface;
    }


    public function createtask(CreateTaskRequest $request)
    {
        $validated = $request->validated();
        return $this->taskinterface->createtask($validated);
    }

    public function fetchalltask(Request $request)
    {
        $validated = $request->validate([
            "search" => "nullable|string"
        ]);
        return $this->taskinterface->fetchalltask($validated);
    }


    public function fetchtask(Request $request)
    {
        $validated = $request->validate([
            "reference" => "nullable|string|exists:tasks,reference"
        ]);

        $task = Task::where('reference', $validated['reference'])->first();
        $data = Taskresource::make($task);
        return response()->json([
            'success' => $data
        ], 200);
    }

    public function edittask(EditTaskRequest $request)
    {
        $validated = $request->validated();
        return $this->taskinterface->edittask($validated);
    }


    public function deletetask(Request $request)
    {
        $validated = $request->validate([
            "reference" => "nullable|string|exists:tasks,reference"
        ]);

        $task = Task::where('reference', $validated['reference'])->first();

        if ($task) {
            $task->delete();
            return response()->json([
                'success' => ' Task bring successfully deleted'
            ], 200);
        }
    }
}
