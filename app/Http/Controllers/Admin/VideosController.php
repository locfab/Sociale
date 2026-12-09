<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Video;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VideosController extends Controller
{
    public function create(): View
    {
        return view('admin.videos.create', ['voir' => Post::VOIR]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'video' => ['required', 'mimes:mp4,mov,ogg', 'max:20000'],
            'voir' => ['required', Rule::in(array_keys(Post::VOIR))],
        ]);

        $video = Video::create();
        $request->file('video')->storeAs('videos', "{$video->id}.mp4", 'public');

        $request->user()->posts()->create([
            'photo_id' => 0,
            'video_id' => $video->id,
            'event_id' => 0,
            'type' => Post::TYPE_VIDEO,
            'voir' => $data['voir'],
        ]);

        return redirect()->route('about')->with('message', 'New Video!!!');
    }
}
