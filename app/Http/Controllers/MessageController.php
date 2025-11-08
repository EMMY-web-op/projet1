<?php

namespace App\Http\Controllers;

use App\Models\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $inbox = Message::with(['sender'])
            ->where('recipient_id', auth()->id())
            ->latest()
            ->paginate(10);
        $sent = Message::with(['recipient'])
            ->where('sender_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('messages.index', compact('inbox', 'sent'));
    }

    public function create()
    {
        $users = User::where('id', '<>', auth()->id())->orderBy('name')->pluck('name', 'id');
        return view('messages.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_id' => ['required', 'exists:users,id'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);
        $data['sender_id'] = auth()->id();
        Message::create($data);
        return redirect()->route('messages.index')->with('status', 'Message envoyé.');
    }

    public function show(Message $message)
    {
        // Vérifier que l'utilisateur connecté est bien le destinataire ou l'expéditeur
        abort_unless($message->recipient_id === auth()->id() || $message->sender_id === auth()->id(), 403, 'Accès non autorisé à ce message.');
        
        // Marquer comme lu si c'est le destinataire
        if ($message->recipient_id === auth()->id() && !$message->read_at) {
            $message->read_at = now();
            $message->save();
        }
        
        return view('messages.show', compact('message'));
    }

    public function destroy($message)
    {
        $msg = Message::findOrFail($message);
        // Seul le destinataire ou l'expéditeur peut supprimer son propre message
        abort_unless($msg->recipient_id === auth()->id() || $msg->sender_id === auth()->id(), 403);
        
        // Soft delete: uniquement supprimer le message pour l'utilisateur connecté
        $msg->delete();
        
        return redirect()->route('messages.index')->with('status', 'Message supprimé.');
    }
}



