<?php

namespace App\Http\Controllers;

use App\Http\Resources\CommentResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskCommentController extends Controller
{
    public function index(Task $task): AnonymousResourceCollection
    {
        return CommentResource::collection(
            $task->comments()->latest()->paginate(20)
        );
    }

    public function store(Request $request, Task $task): CommentResource
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment = $task->comments()->create($data);

        return new CommentResource($comment);
    }
}
