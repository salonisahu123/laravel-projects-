<?php

namespace App\Http\Controllers;

use App\Models\BloodBankBanner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BloodBankBannerController extends Controller
{
    public function index($bannerToEdit = null)
    {
        $user = auth()->user();

        if (strtolower($user->is_admin) === 'admin') {

            $bloodBanks = User::orderBy('blood_bank_name')->where('is_admin','!=','Staff')->get();

        } elseif (strtolower($user->role_id) === 'admin') {

            $bloodBanks = User::whereNotNull('blood_bank_name')->where('is_admin','!=','Staff')
                ->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                      ->orWhere('id', $user->id);
                })
                ->orderBy('blood_bank_name')
                ->get();

        } else {

            $bloodBanks = User::whereNotNull('blood_bank_name')->where('is_admin','!=','Staff')
                ->where('id', $user->id)
                ->orderBy('blood_bank_name')
                ->get();
        }

        $userIds = $bloodBanks->pluck('id');

        $banners = BloodBankBanner::with('user')
            ->whereIn('user_id', $userIds)
            ->latest()
            ->get();

        return view('admin-settings.BloodBankBanner.index', compact(
            'bloodBanks',
            'banners',
            'bannerToEdit'
        ));
    }

    // ✅ STORE
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'user_id' => 'required|exists:users,id',
    //         'image'   => 'required|image|max:2048',
    //     ]);

    //     $folderPath = public_path('assets/blood_bank_banner');

    //     if (!File::exists($folderPath)) {
    //         File::makeDirectory($folderPath, 0755, true);
    //     }

    //     $imageName = time().'_'.$request->file('image')->getClientOriginalName();
    //     $request->file('image')->move($folderPath, $imageName);

    //     BloodBankBanner::create([
    //         'user_id'    => $request->user_id,
    //         'image_path' => 'assets/blood_bank_banner/'.$imageName,
    //     ]);

    //     return back()->with('success', 'Banner created successfully.');
    // }
    public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'image'   => [
            'required',
            'image',
            'max:2048',
            'dimensions:width=1463,height=367',
        ],
    ], [
        'image.dimensions' => 'Banner image must be exactly 1463px width and 367px height.',
    ]);

    $folderPath = public_path('assets/blood_bank_banner');

    if (!File::exists($folderPath)) {
        File::makeDirectory($folderPath, 0755, true);
    }

    $imageName = time().'_'.$request->file('image')->getClientOriginalName();
    $request->file('image')->move($folderPath, $imageName);

    BloodBankBanner::create([
        'user_id'    => $request->user_id,
        'image_path' => 'assets/blood_bank_banner/'.$imageName,
    ]);

    return back()->with('success', 'Banner created successfully.');
}


    // ✅ EDIT
    public function edit(BloodBankBanner $blood_bank_banner)
    {
        return $this->index($blood_bank_banner);
    }

    // ✅ UPDATE
    // public function update(Request $request, BloodBankBanner $blood_bank_banner)
    // {
    //     $request->validate([
    //         'user_id' => 'required|exists:users,id',
    //         'image'   => 'nullable|image|max:2048',
    //     ]);

    //     $blood_bank_banner->user_id = $request->user_id;

    //     if ($request->hasFile('image')) {

    //         // delete old image
    //         $oldPath = public_path($blood_bank_banner->image_path);
    //         if (File::exists($oldPath)) {
    //             File::delete($oldPath);
    //         }

    //         $folderPath = public_path('assets/blood_bank_banner');

    //         if (!File::exists($folderPath)) {
    //             File::makeDirectory($folderPath, 0755, true);
    //         }

    //         $imageName = time().'_'.$request->file('image')->getClientOriginalName();
    //         $request->file('image')->move($folderPath, $imageName);

    //         $blood_bank_banner->image_path = 'assets/blood_bank_banner/'.$imageName;
    //     }

    //     $blood_bank_banner->save();

    //     return redirect()->route('blood-bank-banners.index')
    //         ->with('success', 'Banner updated successfully.');
    // }
    public function update(Request $request, BloodBankBanner $blood_bank_banner)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'image'   => [
            'nullable',
            'image',
            'max:2048',
            'dimensions:width=1463,height=367',
        ],
    ], [
        'image.dimensions' => 'Banner image must be exactly 1463px width and 367px height.',
    ]);

    $blood_bank_banner->user_id = $request->user_id;

    if ($request->hasFile('image')) {

        $oldPath = public_path($blood_bank_banner->image_path);
        if (File::exists($oldPath)) {
            File::delete($oldPath);
        }

        $folderPath = public_path('assets/blood_bank_banner');
        if (!File::exists($folderPath)) {
            File::makeDirectory($folderPath, 0755, true);
        }

        $imageName = time().'_'.$request->file('image')->getClientOriginalName();
        $request->file('image')->move($folderPath, $imageName);

        $blood_bank_banner->image_path = 'assets/blood_bank_banner/'.$imageName;
    }

    $blood_bank_banner->save();

    return redirect()->route('blood-bank-banners.index')
        ->with('success', 'Banner updated successfully.');
}


    // ✅ DELETE
    public function destroy(BloodBankBanner $blood_bank_banner)
    {
        $path = public_path($blood_bank_banner->image_path);

        if (File::exists($path)) {
            File::delete($path);
        }

        $blood_bank_banner->delete();

        return back()->with('success', 'Banner deleted successfully.');
    }
}
