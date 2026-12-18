<?php


use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;

it('attaches tags when creating a task', function () {
    $project = Project::factory()->create();
    $tags = Tag::factory(2)->create();

    $this->postJson('/api/tasks', [
        'project_id' => $project->id,
        'title' => 'Có tag',
        'tag_ids' => $tags->pluck('id')->all(),
    ])
        ->assertCreated()
        ->assertJsonCount(2, 'data.tags');

    expect(Task::first()->tags)->toHaveCount(2);
});

it('syncs tags on update', function () {
    $task = Task::factory()->create();
    [$a, $b, $c] = Tag::factory(3)->create();
    $task->tags()->attach([$a->id, $b->id]);

    $this->patchJson("/api/tasks/{$task->id}", ['tag_ids' => [$b->id, $c->id]])
        ->assertOk();

    expect($task->tags()->pluck('tags.id')->all())->toEqualCanonicalizing([$b->id, $c->id]);
});

it('keeps tags when tag_ids is not sent', function () {
    $task = Task::factory()->create();
    $task->tags()->attach(Tag::factory(2)->create());

    $this->patchJson("/api/tasks/{$task->id}", ['title' => 'Đổi tên'])->assertOk();

    expect($task->tags()->count())->toBe(2);
});

it('rejects unknown tag ids', function () {
    $task = Task::factory()->create();

    $this->patchJson("/api/tasks/{$task->id}", ['tag_ids' => [999]])
        ->assertJsonValidationErrors('tag_ids.0');
});
