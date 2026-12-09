<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PhotosController extends Controller
{
    public function create(): View
    {
        return view('admin.photos.create', ['voir' => Post::VOIR]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'picture' => ['required', 'image'],
            'voir' => ['required', Rule::in(array_keys(Post::VOIR))],
        ]);

        $photo = Photo::create();
        $request->file('picture')->storeAs('photos', "{$photo->id}.png", 'public');

        $request->user()->posts()->create([
            'photo_id' => $photo->id,
            'video_id' => 0,
            'event_id' => 0,
            'type' => Post::TYPE_PHOTO,
            'voir' => $data['voir'],
        ]);

        return redirect()->route('about')->with('message', 'New photo!!!');
    }
}
