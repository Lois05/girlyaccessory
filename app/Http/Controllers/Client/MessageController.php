<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $conversation = Conversation::firstOrCreate(
            ['client_id' => $user->id],
            ['admin_id' => User::where('est_admin', true)->first()?->id, 'statut' => 'ouverte', 'dernier_message_at' => now()]
        );

        Message::where('conversation_id', $conversation->id)
            ->where('destinataire_id', $user->id)
            ->where('lu', false)
            ->update(['lu' => true, 'lu_at' => now()]);

        $messages = Message::where('conversation_id', $conversation->id)
            ->with('expediteur')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('front.messages.index', compact('conversation', 'messages'));
    }

public function send(Request $request)
    {
        try {
            $request->validate([
                'conversation_id' => 'required|exists:conversations,id',
                'contenu' => 'required|string|max:1000'
            ]);

            $user = Auth::user();
            $conversation = Conversation::findOrFail($request->conversation_id);

            if ($conversation->client_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
            }

            $admin = User::where('est_admin', true)->first();
            if (!$admin) {
                return response()->json(['success' => false, 'message' => 'Aucun administrateur trouvé'], 500);
            }

            $message = Message::create([
                'conversation_id' => $conversation->id,
                'expediteur_id' => $user->id,
                'destinataire_id' => $admin->id,
                'contenu' => $request->contenu
            ]);

            $conversation->update(['dernier_message_at' => now()]);

            // Diffuser l'événement
            broadcast(new \App\Events\NewMessage($message))->toOthers();

            if ($request->ajax()) {
                $html = view('front.messages.partials.message', compact('message'))->render();
                return response()->json(['success' => true, 'message' => $html]);
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Erreur dans MessageController@send : ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()], 500);
        }
    }

    public function unreadCount()
    {
        $count = Message::where('destinataire_id', Auth::id())->where('lu', false)->count();
        return response()->json(['count' => $count]);
    }
}
