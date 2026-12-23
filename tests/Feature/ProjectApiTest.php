<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;

it('lists projects with pagination', function () {
    Project::factory()->count(15)->create();

    $this->getJson('/api/projects')
        ->assertOk()
        ->assertJsonCount(10, 'data')
        ->assertJsonPath('meta.total', 15);
});


it('creates a project', function () {
    $this->postJson('/api/projects', ['name' => 'Học Laravel'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Học Laravel')
        ->assertJsonPath('data.status', 'active');

    $this->assertDatabaseHas('projects', ['name' => 'Học Laravel']);
});

it('requires a name', function () {
    $this->postJson('/api/projects', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name');
});

it('rejects an invalid status', function () {
    $this->postJson('/api/projects', ['name' => 'X', 'status' => 'deleted'])
        ->assertJsonValidationErrors('status');
});

it('updates a project partially', function () {
    $project = Project::factory()->create(['name' => 'Cũ']);

    $this->patchJson("/api/projects/{$project->id}", ['status' => 'archived'])
        ->assertOk()
        ->assertJsonPath('data.name', 'Cũ')
        ->assertJsonPath('data.status', 'archived');
});

it('deletes a project', function () {
    $project = Project::factory()->create();

    $this->deleteJson("/api/projects/{$project->id}")->assertNoContent();

    $this->assertModelMissing($project);
});

it('returns 404 for a missing project', function () {
    $this->getJson('/api/projects/999')->assertNotFound();
});

it('lists projects with total and done task counts', function () {
    $project = Project::factory()->create();
    Task::factory(2)->for($project)->done()->create();
    Task::factory(1)->for($project)->todo()->create();

    $this->getJson('/api/projects')
        ->assertOk()
        ->assertJsonPath('data.0.tasks_count', 3)
        ->assertJsonPath('data.0.done_tasks_count', 2);
});

it('shows a project with open tasks sorted by priority and their tags', function () {
    $project = Project::factory()->create();
    $tag = Tag::factory()->create();

    Task::factory()->for($project)
        ->create(['status' => TaskStatus::Todo, 'priority' => TaskPriority::Low])
        ->tags()->attach($tag);
    Task::factory()->for($project)->create(['status' => TaskStatus::Doing, 'priority' => TaskPriority::Urgent]);
    Task::factory()->for($project)->create(['status' => TaskStatus::Done]);

    $this->getJson("/api/projects/{$project->id}")
        ->assertOk()
        ->assertJsonCount(2, 'data.tasks')                                    // task "done" bị loại
        ->assertJsonPath('data.tasks.0.priority', TaskPriority::Urgent->value) // ưu tiên cao lên trước
        ->assertJsonPath('data.tasks.1.tags.0.id', $tag->id)                  // tags được load kèm
        ->assertJsonPath('data.tasks_count', 3)
        ->assertJsonPath('data.done_tasks_count', 1);
});
