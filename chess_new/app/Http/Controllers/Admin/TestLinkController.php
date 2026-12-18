<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TestLink;

class TestLinkController extends Controller
{
    public function index()
    {
        $testLinks = TestLink::orderBy('level')->get();
        return view('admin.test-links.index', compact('testLinks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'level' => 'required',
            'title' => 'required',
            'link'  => 'required|url',
        ]);

        TestLink::create([
            'level'     => $request->level,
            'title'     => $request->title,
            'test_link' => $request->link,
        ]);

        return back()->with('success', 'Test Link added successfully.');
    }

    public function destroy($id)
    {
        $testLink = TestLink::findOrFail($id);
        $testLink->delete();

        return back()->with('success', 'Test Link deleted successfully.');
    }
}
