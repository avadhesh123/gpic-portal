<?php
namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::orderByDesc('published_at')->paginate(20);
        return view('notices.index', compact('notices'));
    }

    public function create()
    {
        return view('notices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Notice::create([
            'title' => $request->title,
            'content' => $request->content,
            'published_at' => now(),
            'target' => $request->target ?? 'all',
            'created_by' => auth()->id(),
            'is_active' => true,
        ]);

        return redirect()->route('notices.index')->with('success', 'Notice published!');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();
        return redirect()->route('notices.index')->with('success', 'Notice deleted.');
    }
}
