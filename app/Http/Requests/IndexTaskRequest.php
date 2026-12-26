<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexTaskRequest extends FormRequest
{
    public const SORTABLE = ['created_at', 'due_date', 'priority', 'title'];

    public const INCLUDABLE = ['project', 'tags'];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $sorts = collect(self::SORTABLE)->flatMap(fn($f) => [$f, "-{$f}"])->all();

        return [
            'status' => ['sometimes', Rule::enum(TaskStatus::class)],
            'priority' => ['sometimes', Rule::enum(TaskPriority::class)],
            'project_id' => ['sometimes', 'integer'],
            'tag' => ['sometimes', 'string', 'max:50'],
            'search' => ['sometimes', 'string', 'max:100'],
            'overdue' => ['sometimes', 'boolean'],
            'sort' => ['sometimes', Rule::in($sorts)],
            'per_page' => ['sometimes', 'integer', 'between:1,100'],
            'include' => ['sometimes', 'string'],
            'due_before' => ['sometimes', 'date'],
        ];
    }

    /** @return list<string> */
    public function includes(): array
    {
        $requested = explode(',', $this->validated('include', ''));

        return array_values(array_intersect($requested, self::INCLUDABLE));
    }
}
