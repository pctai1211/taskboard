<?php

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'status' => $this->faker->randomElement(TaskStatus::cases()),
            'priority' => $this->faker->randomElement(TaskPriority::cases()),
            'due_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'project_id' => Project::factory(),
        ];
    }

    public function todo(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TaskStatus::Todo,
        ]);
    }

    public function done(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => TaskStatus::Done,
        ]);
    }
}
