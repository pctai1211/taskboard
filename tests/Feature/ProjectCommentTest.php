<?php

use App\Models\Comment;
use App\Models\Project;

it('adds a comment to a project', function () {
    $project = Project::factory()->create();

    $this->postJson("/api/projects/{$project->id}/comments", ['body' => 'Xong phần UI'])
        ->assertCreated()
        ->assertJsonPath('data.body', 'Xong phần UI');

    $this->assertDatabaseHas('comments', [
        'commentable_type' => 'project', // nhờ morph map
        'commentable_id' => $project->id,
    ]);
});

it('lists only the comments of that project', function () {
    [$project, $other] = Project::factory(2)->create();
    Comment::factory(3)->for($project, 'commentable')->create();
    Comment::factory(2)->for($other, 'commentable')->create();

    $this->getJson("/api/projects/{$project->id}/comments")
        ->assertOk()
        ->assertJsonCount(3, 'data');
});

it('deletes a comment', function () {
    $comment = Comment::factory()->for(Project::factory(), 'commentable')->create();

    $this->deleteJson("/api/comments/{$comment->id}")->assertNoContent();

    $this->assertModelMissing($comment);
});
