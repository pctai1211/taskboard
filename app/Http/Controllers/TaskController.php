<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexTaskRequest $request): AnonymousResourceCollection
    {
        $tasks = Task::query()
            ->with($request->includes())
            ->withCount('comments')
            ->when($request->validated('status'), fn($q, $v) => $q->where('status', $v))
            ->when($request->validated('priority'), fn($q, $v) => $q->where('priority', $v))
            ->when($request->validated('project_id'), fn($q, $v) => $q->where('project_id', $v))
            ->when($request->validated('tag'), fn($q, $v) => $q->whereHas('tags', fn($t) => $t->where('name', $v)))
            ->when($request->validated('search'), fn($q, $v) => $q->search($v))
            ->when($request->boolean('overdue'), fn($q) => $q->overdue())
            ->when($request->validated('due_before'), fn($q, $v) => $q->whereDate('due_date', '<=', $v))
            ->sorted($request->validated('sort', '-created_at'))
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();

        return TaskResource::collection($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): TaskResource
    {
        $task = DB::transaction(function () use ($request) {
            $task = Task::create($request->safe()->except('tag_ids'));

            if ($request->has('tag_ids')) {
                $task->tags()->sync($request->validated('tag_ids'));
            }

            return $task;
        });

        return new TaskResource($task->load('tags'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): TaskResource
    {
        return new TaskResource($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        DB::transaction(function () use ($request, $task) {
            $task->update($request->safe()->except('tag_ids'));

            if ($request->has('tag_ids')) {
                $task->tags()->sync($request->validated('tag_ids'));
            }
        });

        return new TaskResource($task->load('tags'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): Response
    {
        $task->delete();

        return response()->noContent();
    }
}
