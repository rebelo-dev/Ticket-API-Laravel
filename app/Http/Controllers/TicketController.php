<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;


class TicketController extends Controller
{
    // Index: list tickets
    public function index(Request $request)
    {
        $query = Ticket::with('comments.user');

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return $query->get();
    }

    // Store: create a ticket
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string'
        ]);

        $ticket = Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user()->id
        ]);

        return response()->json($ticket, 201);
    }

    // Show: show a ticket
    public function show(Request $request, $id)
    {
        $ticket = Ticket::with('comments.user')->findOrFail($id);

        if ($request->user()->role !== 'admin' && $ticket->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $ticket;
    }

    // Update: only for admin, change status
    public function update(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $request->validate([
            'status' => 'required|in:open,wip,closed'
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket->update(['status' => $request->status]);

        return $ticket;
    }

    // Destroy: only admin can delete
    public function destroy(Request $request, $id)
    {
        Ticket::destroy($id);
        return response()->json(['message' => 'Deleted'], 200);
    }
}
