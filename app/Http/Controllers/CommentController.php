<?php

namespace App\Http\Controllers;

use App\Models\Comment;

/**
 * Các hành động chỉ cần id của comment, không cần biết comment thuộc Task hay Project.
 * Liệt kê/tạo comment nằm ở TaskCommentController và ProjectCommentController.
 */
class CommentController extends Controller
{
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return response()->noContent();
    }
}
