<?php

use App\Models\Tag;
use App\Models\Task;

it('lists tags ordered by how many tasks use them', function () {
    $popular = Tag::factory()->create(['name' => 'popular']);
    $rare = Tag::factory()->create(['name' => 'rare']);
    Tag::factory()->create(['name' => 'unused']);

    Task::factory(3)->hasAttached($popular)->create();
    Task::factory(1)->hasAttached($rare)->create();

    $this->getJson('/api/tags')
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonPath('data.0.name', 'popular')
        ->assertJsonPath('data.0.tasks_count', 3)
        ->assertJsonPath('data.2.name', 'unused')
        ->assertJsonPath('data.2.tasks_count', 0);
});

it('lists only tags in use when used=1', function () {
    Task::factory()->hasAttached(Tag::factory()->create())->create();
    Tag::factory()->create();

    $this->getJson('/api/tags?used=1')->assertJsonCount(1, 'data');
});

it('creates a tag', function () {
    $this->postJson('/api/tags', ['name' => 'backend', 'color' => '#ff5733'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'backend')
        ->assertJsonPath('data.color', '#ff5733');
});

it('rejects a duplicate tag name', function () {
    Tag::factory()->create(['name' => 'backend']);

    $this->postJson('/api/tags', ['name' => 'backend'])->assertJsonValidationErrors('name');
});

it('rejects an invalid color', function () {
    $this->postJson('/api/tags', ['name' => 'x', 'color' => 'red'])->assertJsonValidationErrors('color');
});
