<?php

namespace App\Http\Controllers;

use App\Http\Resources\CommentResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectCommentController extends Controller
{
    public function index(Project $project): AnonymousResourceCollection
    {
        return CommentResource::collection(
            $project->comments()->latest()->paginate(20)
        );
    }

    public function store(Request $request, Project $project): CommentResource
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment = $project->comments()->create($data);

        return new CommentResource($comment);
    }
}
