<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Cmgmyr\Messenger\Models\Message;
use Cmgmyr\Messenger\Models\Participant;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessagesController extends Controller
{
    /** Liste des conversations de l'utilisateur. */
    public function index()
    {
        $threads = Auth::user()->threads()->get();

        return view('messenger.index', compact('threads'));
    }

    /** Affiche une conversation (reservee a ses participants). */
    public function show($id)
    {
        $thread = Thread::find($id);
        if (! $thread || ! $thread->hasParticipant(Auth::id())) {
            return redirect('messages')->with('error_message', 'The thread with ID: '.$id.' was not found.');
        }

        $userId = Auth::id();
        $users = User::whereNotIn('id', $thread->participantsUserIds($userId))->get();
        $thread->markAsRead($userId);

        return view('messenger.show', compact('thread', 'users'));
    }

    public function create()
    {
        $users = User::where('id', '!=', Auth::id())->get();

        return view('messenger.create', compact('users'));
    }

    /** Cree une conversation avec un premier message. */
    public function store(Request $request): RedirectResponse
    {
        $input = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'recipients' => ['nullable', 'array'],
            'recipients.*' => ['integer', 'exists:users,id'],
        ]);

        $thread = Thread::create(['subject' => $input['subject']]);

        Message::create([
            'thread_id' => $thread->id,
            'user_id' => Auth::id(),
            'body' => $input['message'],
        ]);

        Participant::create([
            'thread_id' => $thread->id,
            'user_id' => Auth::id(),
            'last_read' => new Carbon,
        ]);

        if (! empty($input['recipients'])) {
            $thread->addParticipant($input['recipients']);
        }

        return redirect('messages');
    }

    /** Ajoute un message a une conversation existante. */
    public function update(Request $request, $id): RedirectResponse
    {
        $thread = Thread::find($id);
        if (! $thread || ! $thread->hasParticipant(Auth::id())) {
            return redirect('messages')->with('error_message', 'The thread with ID: '.$id.' was not found.');
        }

        $input = $request->validate([
            'message' => ['required', 'string'],
            'recipients' => ['nullable', 'array'],
            'recipients.*' => ['integer', 'exists:users,id'],
        ]);

        $thread->activateAllParticipants();

        Message::create([
            'thread_id' => $thread->id,
            'user_id' => Auth::id(),
            'body' => $input['message'],
        ]);

        $participant = Participant::firstOrCreate([
            'thread_id' => $thread->id,
            'user_id' => Auth::id(),
        ]);
        $participant->last_read = new Carbon;
        $participant->save();

        if (! empty($input['recipients'])) {
            $thread->addParticipant($input['recipients']);
        }

        return redirect('messages/'.$id);
    }
}
