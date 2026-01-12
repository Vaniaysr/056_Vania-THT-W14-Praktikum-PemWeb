<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // 

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('category')->latest()->get();

        return view('tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['category', 'comments.user']);
        
        return view('tickets.show', compact('ticket'));
    }

    public function create()
    {
        $categories = Category::all(); 
        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'location' => 'required',
            'category_id' => 'required',
            'image' => 'required|image|mimes:jpg,png|max:2048', 
        ]);

        $path = $request->file('image')->store('complaints', 'public');

        Ticket::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'image_path' => $path,
            'status' => 'Pending'
        ]);

        return redirect()->route('tickets.index')->with('success', 'Laporan berhasil dikirim!');
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Hanya Admin yang bisa mengubah status.');
        }

        $request->validate(['status' => 'required']);
        $ticket->update(['status' => $request->status]); 

        return back()->with('success', 'Status berhasil diperbarui!');
    }

    public function storeComment(Request $request, Ticket $ticket)
{
    $request->validate([
        'content' => 'required|string|max:1000',
    ]);

    $ticket->comments()->create([
        'user_id' => auth()->id(),
        'message' => $request->content, 
    ]);

    return back()->with('success', 'Komentar berhasil ditambahkan!');
}
}