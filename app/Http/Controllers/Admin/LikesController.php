<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Like;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikesController extends Controller
{
    /** Retire ma reaction sur un post. */
    public function destroy(Request $request, int $post): RedirectResponse
    {
        Like::where('post_id', $post)->where('user_id', $request->user()->id)->delete();

        return back();
    }
}
