<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    // USER FORM
    public function create()
    {
        return view('plasticwear.contact');
    }

    public function store(Request $request)
    {
        ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        return redirect()->route('plasticwear.contact.create')
            ->with('success', 'Pesan berhasil dikirim!');
    }

    // ADMIN LIST
    public function index()
    {
        $messages = ContactMessage::latest()->get();
        return view('contact.index', compact('messages'));
    }

    public function show($id)
    {
        $message = ContactMessage::findOrFail($id);
        return view('contact.show', compact('message'));
    }

    public function edit($id)
    {
        $message = ContactMessage::findOrFail($id);
        return view('contact.edit', compact('message'));
    }

    public function update(Request $request, $id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->update($request->all());

        return redirect()->route('plasticwear.product.index')
            ->with('success', 'Pesan berhasil diupdate!');
    }

    public function destroy($id)
    {
        ContactMessage::destroy($id);

        return redirect()->route('plasticwear.product.index')
            ->with('success', 'Pesan berhasil dihapus!');
    }
}