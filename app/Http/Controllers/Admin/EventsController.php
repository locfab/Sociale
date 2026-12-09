<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventsController extends Controller
{
    /** Mes evenements. */
    public function index(Request $request): View
    {
        $posts = $request->user()->posts()
            ->where('type', Post::TYPE_EVENT)
            ->with(['event', 'comments' => fn ($q) => $q->with('user')->latest()])
            ->latest()
            ->get();

        return view('admin.events.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.events.create', ['voir' => Post::VOIR]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'date' => ['required', 'date'],
            'voir' => ['required', Rule::in(array_keys(Post::VOIR))],
        ]);

        $event = Event::create($data);
        $request->user()->posts()->create([
            'photo_id' => 0,
            'video_id' => 0,
            'event_id' => $event->id,
            'type' => Post::TYPE_EVENT,
            'voir' => $data['voir'],
        ]);

        return redirect()->route('about')->with('message', 'New Event!!!');
    }
}
