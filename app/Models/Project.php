<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description', 'status', 'due_date'];
    protected $attributes = ['status' => 'active'];
    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'due_date' => 'date', // thành đối tượng Carbon (≈ dayjs)
        ];
    }
}
