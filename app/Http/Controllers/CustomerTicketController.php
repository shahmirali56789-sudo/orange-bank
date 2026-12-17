<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerTicketController extends Controller
{
    // 1. User ke saare tickets dikhana
    public function index()
    {
        $tickets = Auth::user()->tickets()->orderBy('created_at', 'desc')->get();
        return view('customer.tickets.index', compact('tickets'));
    }

    // 2. Naya Ticket banane ka form dikhana
    public function create()
    {
        return view('customer.tickets.create');
    }

    // 3. Naya Ticket Database mein save karna
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        Ticket::create([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'status'  => 'open',
        ]);

        return redirect()->route('customer.tickets.index')
                         ->with('success', 'Aapka ticket submit ho gaya hai. Admin jald reply karega!');
    }
}