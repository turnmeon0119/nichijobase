<?php

namespace App\Http\Controllers;

use App\Models\BasementPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminBasementPostPageController extends Controller
{
    public function index(): View
    {
        return view('admin.basement-posts.index', [
            'posts' => BasementPost::query()->latest('id')->get(),
        ]);
    }

    public function hide(BasementPost $basementPost): RedirectResponse
    {
        $basementPost->update(['is_hidden' => true]);

        return back()->with('status', '投稿を非公開にしました。');
    }

    public function unhide(BasementPost $basementPost): RedirectResponse
    {
        $basementPost->update(['is_hidden' => false]);

        return back()->with('status', '投稿を再公開しました。');
    }

    public function destroy(BasementPost $basementPost): RedirectResponse
    {
        $basementPost->delete();

        return back()->with('status', '投稿を削除しました。');
    }
}
