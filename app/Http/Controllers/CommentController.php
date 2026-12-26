<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Response;

/**
 * Các hành động chỉ cần id của comment, không cần biết comment thuộc Task hay Project.
 * Liệt kê/tạo comment nằm ở TaskCommentController và ProjectCommentController.
 */
class CommentController extends Controller
{
    public function destroy(Comment $comment): Response
    {
        $comment->delete();

        return response()->noContent();
    }
}
