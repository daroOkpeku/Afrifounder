<?php

namespace App\Http\Repository;

use App\Http\Repository\Contracts\TaskRespositoryInterface;
use App\Http\Resources\Taskresource;
use App\Models\Task;

class TaskRespository implements TaskRespositoryInterface
{

    public function createtask($validated)
    {
        $validated["status"] = "pending";
        $validated["user_id"] = auth()->id();
        Task::create($validated);
        return response()->json([
            'success' => 'Your Task was successfully created'
        ], 200);
    }


    public function fetchalltask($validated)
    {

        $data = Task::with('user')->where('user_id',  auth()->id())
            ->when(!empty($validated['search']), function ($query) use ($validated) {
                $search = $validated['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('reference', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->paginate(10);
        return  Taskresource::collection($data)->additional(['success' => true]);
    }


    public function edittask($validated)
    {
        $task = Task::where('reference', $validated['reference'])->first();
        if ($task) {
            $task->title = $validated['title'] ?? $task->title;
            $task->description = $validated['description'] ?? $task->description;
            $task->status = $validated['status'] ?? $task->status;
            $task->save();
            return response()->json([
                'success' => 'Your Task bring successfully editted'
            ], 200);
        } else {
            return response()->json(['error' => 'something went wrong'], 500);
        }
    }
}
