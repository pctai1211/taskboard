<?php

use App\Models\Comment;
use App\Models\Task;

it('adds a comment to a task', function () {
    $task = Task::factory()->create();

    $this->postJson("/api/tasks/{$task->id}/comments", ['body' => 'Xong phần UI'])
        ->assertCreated()
        ->assertJsonPath('data.body', 'Xong phần UI');

    $this->assertDatabaseHas('comments', [
        'commentable_type' => 'task', // nhờ morph map
        'commentable_id' => $task->id,
    ]);
});

it('lists only the comments of that task', function () {
    [$task, $other] = Task::factory(2)->create();
    Comment::factory(3)->for($task, 'commentable')->create();
    Comment::factory(2)->for($other, 'commentable')->create();

    $this->getJson("/api/tasks/{$task->id}/comments")
        ->assertOk()
        ->assertJsonCount(3, 'data');
});

it('deletes a comment', function () {
    $comment = Comment::factory()->for(Task::factory(), 'commentable')->create();

    $this->deleteJson("/api/comments/{$comment->id}")->assertNoContent();

    $this->assertModelMissing($comment);
});
