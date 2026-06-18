<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\TicketReply;
use App\Mail\TicketReplyMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SupportController extends Controller
{
    /**
     * List all support tickets
     */
    public function index(Request $request)
    {
        $query = SupportTicket::with('customer')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $tickets = $query->paginate(15);

        return view('admin.support.index', compact('tickets'));
    }

    /**
     * View support ticket detail
     */
    public function show($id)
    {
        $ticket = SupportTicket::with(['customer', 'replies' => function($query) {
            $query->orderBy('created_at', 'asc');
        }])->findOrFail($id);

        return view('admin.support.show', compact('ticket'));
    }

    /**
     * Submit ticket reply
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $ticket = SupportTicket::findOrFail($id);

        $reply = TicketReply::create([
            'ticket_id' => $ticket->id,
            'sender_type' => 'admin',
            'message' => $request->message,
        ]);

        // Update status to 'in-progress' when admin replies
        $ticket->update(['status' => 'in-progress']);

        // Send Email
        try {
            Mail::to($ticket->customer->email)->send(new TicketReplyMail($ticket, $reply));
        } catch (\Exception $e) {
            Log::warning('Email delivery failed for ticket reply #' . $reply->id . ': ' . $e->getMessage());
        }

        return back()->with('success', 'Reply submitted and email sent to customer.');
    }

    /**
     * Update Support ticket status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:open,in-progress,closed',
        ]);

        $ticket = SupportTicket::findOrFail($id);
        $ticket->update(['status' => $request->status]);

        return back()->with('success', 'Ticket status updated successfully!');
    }

    /**
     * Delete support ticket
     */
    public function destroy($id)
    {
        SupportTicket::findOrFail($id)->delete();
        return redirect()->route('admin.support.index')->with('success', 'Ticket deleted successfully!');
    }
}
