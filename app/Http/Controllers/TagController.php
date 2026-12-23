<?php

namespace App\Http\Controllers;

use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tags = Tag::query()
            ->withCount('tasks')
            ->when($request->boolean('used'), fn($q) => $q->has('tasks')) // ?used=1: chỉ tag đang được dùng
            ->orderByDesc('tasks_count')
            ->orderBy('name')
            ->get();

        return TagResource::collection($tags);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $tag = Tag::create($request->validate([
            'name' => 'required|unique:tags|string|max:55',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]));
        return new TagResource($tag);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag)
    {
        return new TagResource($tag);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tag $tag)
    {
        $tag->update($request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:55', 'unique:tags,name,' . $tag->id],
            'color' => ['sometimes', 'nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]));
        return new TagResource($tag);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        $tag->delete();
        return response()->noContent();
    }
}
