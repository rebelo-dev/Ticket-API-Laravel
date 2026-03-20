<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Ticket;



class CommentController extends Controller
{

    // Index: list comments for a ticket
    public function index(Request $request, $ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);

        $query = $ticket->comments()->with('user');

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return $query->get();
    }
    // Store: user can only comment on own ticket, admin can comment anywhere
    public function store(Request $request, $ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);

        if ($request->user()->role !== 'admin' && $ticket->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $request->validate([
            'content' => 'required|string'
        ]);

        $comment = Comment::create([
            'content' => $request->content,
            'user_id' => $request->user()->id,
            'ticket_id' => $ticketId
        ]);

        return response()->json($comment, 201);
    }



    // Show: get a comment
    public function show(Request $request, $id)
    {
        $comment = Comment::with('user')->findOrFail($id);

        if ($request->user()->role !== 'admin' && $comment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $comment;
    }

    // No update method — users/admin cannot edit comments


    // Destroy: only admin can delete
    public function destroy(Request $request, $id)
    {
        Comment::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
