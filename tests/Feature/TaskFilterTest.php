<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Tag;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

it('filters by priority from the query string', function () {
    Task::factory(2)->create(['priority' => TaskPriority::High]);
    Task::factory(3)->create(['priority' => TaskPriority::Low]);

    $this->getJson('/api/tasks?priority=3')
        ->assertOk()
        ->assertJsonPath('meta.total', 2);
});

it('filters by tag name', function () {
    $backend = Tag::factory()->create(['name' => 'backend']);
    Task::factory(2)->hasAttached($backend)->create();
    Task::factory(4)->create();

    $this->getJson('/api/tasks?tag=backend')->assertJsonPath('meta.total', 2);
});

it('searches title and description', function () {
    Task::factory()->create(['title' => 'Fix login bug', 'description' => null]);
    Task::factory()->create(['title' => 'Khác', 'description' => 'liên quan login']);
    Task::factory()->create(['title' => 'Không liên quan', 'description' => 'gì cả']);

    $this->getJson('/api/tasks?search=login')->assertJsonPath('meta.total', 2);
});

it('lists overdue tasks only', function () {
    Task::factory()->create(['due_date' => now()->subDay(), 'status' => TaskStatus::Todo]);
    Task::factory()->create(['due_date' => now()->subDay(), 'status' => TaskStatus::Done]); // xong rồi thì không tính
    Task::factory()->create(['due_date' => now()->addDay(), 'status' => TaskStatus::Todo]);

    $this->getJson('/api/tasks?overdue=1')->assertJsonPath('meta.total', 1);
});

it('sorts by priority descending', function () {
    foreach ([TaskPriority::Low, TaskPriority::Urgent, TaskPriority::Medium] as $p) {
        Task::factory()->create(['priority' => $p]);
    }

    $this->getJson('/api/tasks?sort=-priority')
        ->assertJsonPath('data.0.priority', TaskPriority::Urgent->value)
        ->assertJsonPath('data.2.priority', TaskPriority::Low->value);
});

it('rejects a sort column outside the whitelist', function () {
    $this->getJson('/api/tasks?sort=password')->assertJsonValidationErrors('sort');
});

it('does not have N+1 queries when including relations', function () {
    $tags = Tag::factory(3)->create();

    $countQueries = function () {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->getJson('/api/tasks?include=project,tags')->assertOk();

        return count(DB::getQueryLog());
    };

    Task::factory(2)->hasAttached($tags)->create();
    $few = $countQueries();

    Task::factory(10)->hasAttached($tags)->create();
    $many = $countQueries();

    expect($many)->toBe($few); // số query không tăng theo số task
});

it('filters tasks due on or before a date', function () {
    Task::factory()->create(['due_date' => '2027-01-10 09:00:00']);
    Task::factory()->create(['due_date' => '2027-01-31 18:00:00']); // cùng ngày, khác giờ → vẫn tính
    Task::factory()->create(['due_date' => '2027-02-01 08:00:00']);
    Task::factory()->create(['due_date' => null]);                  // không có hạn → không tính

    $this->getJson('/api/tasks?due_before=2027-01-31')->assertJsonPath('meta.total', 2);
});

it('rejects an invalid due_before date', function () {
    $this->getJson('/api/tasks?due_before=abc')->assertJsonValidationErrors('due_before');
});
