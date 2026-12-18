<?php

use App\Models\Project;
use App\Models\Task;

it('lists tasks with pagination', function () {
    Task::factory()->todo()->count(15)->create();
    Task::factory()->done()->count(15)->create();

    $this->getJson('/api/tasks?status=todo&per_page=10')
        ->assertOk()
        ->assertJsonCount(10, 'data')
        ->assertJsonPath('meta.total', 15);
});

it('creates a new task', function () {
    $project = Project::factory()->create();
    $taskData = [
        'title' => 'New Task',
        'description' => 'Task description',
        'status' => 'todo',
        'priority' => 2,
        'due_date' => now()->addDays(7)->toDateTimeString(),
        'project_id' => $project->id,
    ];
    $response = $this->postJson('/api/tasks', $taskData);

    $response->assertCreated()
        ->assertJsonPath('data.title', 'New Task')
        ->assertJsonPath('data.status', 'todo')
        ->assertJsonPath('data.description', 'Task description')
        ->assertJsonPath('data.priority', 2)
        ->assertJsonPath('data.project_id', $project->id);

    $this->assertDatabaseHas('tasks', $taskData);
});

it('requires title when creating a task', function () {
    $project = Project::factory()->create();
    $taskData = [
        'description' => 'Task description',
        'status' => 'todo',
        'priority' => 2,
        'due_date' => now()->addDays(7)->toDateTimeString(),
        'project_id' => $project->id,
    ];

    $this->postJson('/api/tasks', $taskData)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('title');
});

it('requires valid status when creating a task', function () {
    $project = Project::factory()->create();
    $taskData = [
        'title' => 'New Task',
        'description' => 'Task description',
        'status' => 'invalid_status',
        'priority' => 2,
        'due_date' => now()->addDays(7)->toDateString(),
        'project_id' => $project->id,
    ];

    $this->postJson('/api/tasks', $taskData)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('status');
});

it('updates an existing task', function () {
    $task = Task::factory()->todo()->create();

    $updateData = [
        'title' => 'Updated Task Title',
        'description' => 'Updated description',
        'status' => 'done',
        'priority' => 3,
        'due_date' => now()->addDays(10)->toDateTimeString(),
    ];

    $this->putJson("/api/tasks/{$task->id}", $updateData)
        ->assertOk()
        ->assertJsonPath('data.title', 'Updated Task Title')
        ->assertJsonPath('data.status', 'done')
        ->assertJsonPath('data.description', 'Updated description')
        ->assertJsonPath('data.priority', 3);

    $this->assertDatabaseHas('tasks', array_merge(['id' => $task->id], $updateData));
});

it('deletes a task', function () {
    $task = Task::factory()->create();

    $this->deleteJson("/api/tasks/{$task->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
});

it('cascades delete tasks when a project is deleted', function () {
    $project = Project::factory()->create();
    $task = Task::factory()->create(['project_id' => $project->id]);

    $this->deleteJson("/api/projects/{$project->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
});
