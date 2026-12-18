<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PgnLibrary;
use ZipArchive;
use Illuminate\Support\Facades\File;

class PgnLibraryController extends Controller
{
        public function index()
    {
        $libraries = PgnLibrary::latest()->get();

        return view('admin.pgn-library', compact('libraries'));
    }

   public function store(Request $request)
{
    $request->validate([
        'level' => 'required',
        'zip_file' => 'required|mimes:zip',
    ]);

    $zip = $request->file('zip_file');

    // ZIP save folder
    $zipPath = public_path('assets/pgn_zip');

    if (!File::exists($zipPath)) {
        File::makeDirectory($zipPath, 0777, true);
    }

    $zipName = time() . '_' . $zip->getClientOriginalName();

    $zip->move($zipPath, $zipName);

    // Extract folder
   $extractPath = public_path('assets/pgn/' . $request->level);

   // Agar folder pehle se hai to delete kar do
if (File::exists($extractPath)) {
    File::deleteDirectory($extractPath);
}

// Naya folder banao
File::makeDirectory($extractPath, 0777, true);


    $zipArchive = new ZipArchive;

    if ($zipArchive->open($zipPath . '/' . $zipName) === TRUE) {

        $zipArchive->extractTo($extractPath);

        $zipArchive->close();

    }

    PgnLibrary::create([
        'level' => $request->level,
        'zip_file' => $zipName,
        'folder_path' => 'assets/pgn/' . $request->level,
    ]);

    return back()->with('success', 'PGN Library uploaded successfully.');
}

   public function destroy($id)
{
    $library = PgnLibrary::findOrFail($id);

    // Delete ZIP
    $zip = public_path('assets/pgn_zip/' . $library->zip_file);

    if (File::exists($zip)) {
        File::delete($zip);
    }

    // Delete extracted folder
    $folder = public_path($library->folder_path);

    if (File::exists($folder)) {
        File::deleteDirectory($folder);
    }

    $library->delete();

    return back()->with('success', 'PGN Library deleted successfully.');
}
}
