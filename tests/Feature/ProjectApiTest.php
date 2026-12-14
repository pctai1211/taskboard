<?php

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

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
