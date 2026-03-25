<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $conversations = Conversation::with(['client', 'dernierMessage'])
            ->orderBy('dernier_message_at', 'desc')
            ->get();
        return view('admin.messages.index', compact('conversations'));
    }

   public function show($id)
{
    $conversation = Conversation::with(['client', 'messages.expediteur'])
        ->findOrFail($id);

    $admin = Auth::user();

    // Marquer les messages comme lus
    Message::where('conversation_id', $conversation->id)
        ->where('destinataire_id', $admin->id)
        ->where('lu', false)
        ->update(['lu' => true, 'lu_at' => now()]);

    return view('admin.messages.show', compact('conversation'));
}

   public function reply(Request $request, $conversationId)
{
    $request->validate([
        'contenu' => 'required|string|max:1000'
    ]);

    $admin = Auth::user();
    $conversation = Conversation::findOrFail($conversationId);

    $message = new Message();
    $message->conversation_id = $conversation->id;
    $message->expediteur_id = $admin->id;
    $message->destinataire_id = $conversation->client_id;
    $message->contenu = $request->contenu;
    $message->save();

    $conversation->dernier_message_at = now();
    $conversation->save();

    // Diffuser l'événement pour le client
    broadcast(new \App\Events\NewMessage($message, $conversation->client))->toOthers();

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => view('admin.messages.partials.message', compact('message'))->render()
        ]);
    }

    return redirect()->back()->with('success', 'Réponse envoyée');
}

public function getRecent()
{
    $admin = Auth::user();
    $conversations = Conversation::with(['client', 'dernierMessage'])
        ->whereHas('messages', function ($q) use ($admin) {
            $q->where('destinataire_id', $admin->id)->where('lu', false);
        })
        ->orWhere('statut', 'ouverte')
        ->orderBy('dernier_message_at', 'desc')
        ->limit(5)
        ->get();

    $html = view('admin.messages.partials.recent', compact('conversations'))->render();

    $unreadCount = Message::where('destinataire_id', $admin->id)
        ->where('lu', false)
        ->count();

    return response()->json([
        'html' => $html,
        'count' => $unreadCount
    ]);
}

    public function close($id)
    {
        $conversation = Conversation::findOrFail($id);
        $conversation->update(['statut' => 'fermee']);
        return redirect()->route('admin.messages.index')->with('success', 'Conversation fermée');
    }
}
