<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GreetingSetting;

class GreetingController extends Controller
{
    public function index()
    {
        $business_id = session('business_id');
        
        $settings = GreetingSetting::where('business_id', $business_id)->get()->keyBy('type');

        // Default setup if not exists
        if (!$settings->has('birthday')) {
            $settings['birthday'] = new GreetingSetting(['type' => 'birthday', 'subject' => 'Happy Birthday {{first_name}}!', 'body' => "Hello {{first_name}},\n\nOn your special day, we wish you a very Happy Birthday.\nHave a wonderful day ahead!\n\nHR Department"]);
        }
        if (!$settings->has('work_anniversary')) {
            $settings['work_anniversary'] = new GreetingSetting(['type' => 'work_anniversary', 'subject' => "You've completed {{work_years}} years with us, {{first_name}}!", 'body' => "Hello {{first_name}},\n\nCongratulations on completing {{work_years}} years with us.\nWe appreciate your dedication and hard work!\n\nHR Department"]);
        }
        if (!$settings->has('wedding_anniversary')) {
            $settings['wedding_anniversary'] = new GreetingSetting(['type' => 'wedding_anniversary', 'subject' => 'Happy Wedding Anniversary {{first_name}}!', 'body' => "Hello {{first_name}},\n\nWishing you a very Happy Wedding Anniversary.\nMay your life be filled with love and joy!\n\nHR Department"]);
        }

        return view('admin.hr.greetings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $business_id = session('business_id');

        $types = ['birthday', 'work_anniversary', 'wedding_anniversary'];

        foreach ($types as $type) {
            GreetingSetting::updateOrCreate(
                ['business_id' => $business_id, 'type' => $type],
                [
                    'is_enabled' => $request->has("{$type}.is_enabled"),
                    'send_to_managers' => $request->has("{$type}.send_to_managers"),
                    'post_on_feed' => $request->has("{$type}.post_on_feed"),
                    'subject' => $request->input("{$type}.subject"),
                    'body' => $request->input("{$type}.body"),
                ]
            );
        }

        return redirect()->back()->with('success', 'Greeting settings updated successfully.');
    }
}
