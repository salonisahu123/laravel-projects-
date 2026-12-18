<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Syllabus;
use Illuminate\Support\Facades\Storage;

class SyllabusController extends Controller
{
    //
    public function index()
{
    $syllabuses = Syllabus::latest()->get();

    return view('admin.syllabus', compact('syllabuses'));
}
public function store(Request $request)
{
    $request->validate([
        'level' => 'required',
        'pdf'   => 'required|mimes:pdf',
    ]);

    $fileName = null;

    // Upload PDF
    if ($request->hasFile('pdf')) {

        $file = $request->file('pdf');

        $path = public_path('assets/syllabus');

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $fileName = time() . '_' . $file->getClientOriginalName();

        $file->move($path, $fileName);
    }

    Syllabus::create([
        'level' => $request->level,
        'pdf'   => $fileName,
    ]);

    return back()->with('success', 'Syllabus uploaded successfully!');
}
public function destroy($id)
{
    $syllabus = Syllabus::findOrFail($id);

    if ($syllabus->pdf && file_exists(public_path('assets/syllabus/'.$syllabus->pdf))) {
        unlink(public_path('assets/syllabus/'.$syllabus->pdf));
    }

    $syllabus->delete();

    return back()->with('success', 'Syllabus deleted successfully!');
}
}
