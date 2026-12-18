<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $projects = Project::factory(20)->create();
        Project::factory(5)->archived()->create();

        $tags = Tag::factory(10)->create();

        $tasks = Task::factory(50)->recycle($projects)->create();

        $tasks->each(fn(Task $task) => $task->tags()->attach($tags->random(rand(0, 3))));
        $tasks->random(20)->each(
            fn(Task $task) => Comment::factory(rand(1, 3))->for($task, 'commentable')->create()
        );
    }
}
