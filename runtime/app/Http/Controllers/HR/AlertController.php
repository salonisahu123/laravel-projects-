<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HrAlert;
use App\Models\LetterTemplate;
use App\Models\Business;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;

class AlertController extends Controller
{
    /**
     * Resolve active business ID consistently
     */
    private function getActiveBusinessId()
    {
        $business_id = session('business_id') 
            ?: (session('active_business_id') 
            ?: (auth()->check() ? auth()->user()->active_business_id : null));

        if (!$business_id && auth()->check()) {
            $business_id = auth()->user()->business_id;
        }

        if (!$business_id) {
            $first = Business::first();
            $business_id = $first ? $first->id : null;
        }

        if ($business_id) {
            session(['business_id' => $business_id, 'active_business_id' => $business_id]);
        }

        return $business_id;
    }

    /**
     * Ensure database schema for hr_alerts is ready
     */
    private function ensureSchema()
    {
        try {
            if (!Schema::hasTable('hr_alerts')) {
                Schema::create('hr_alerts', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('business_id')->nullable()->index();
                    $table->string('name');
                    $table->string('attendance_condition');
                    $table->integer('days_count')->default(1);
                    $table->unsignedBigInteger('letter_template_id')->nullable()->index();
                    $table->string('frequency')->default('day');
                    $table->text('description')->nullable();
                    $table->boolean('is_active')->default(1);
                    $table->timestamps();
                });
            }
        } catch (\Exception $e) {
            Log::warning("AlertController Schema verification: " . $e->getMessage());
        }
    }

    public function index()
    {
        $this->ensureSchema();
        $business_id = $this->getActiveBusinessId();

        $alertsQuery = HrAlert::with('letterTemplate')->orderBy('created_at', 'desc');
        if ($business_id) {
            $alertsQuery->where(function($q) use ($business_id) {
                $q->where('business_id', $business_id)
                  ->orWhereNull('business_id');
            });
        }
        $alerts = $alertsQuery->get();

        // Fetch letter templates for the dropdown
        $templates = LetterTemplate::where('is_active', 1)->orderBy('title')->get();
        if ($templates->isEmpty()) {
            $templates = LetterTemplate::orderBy('title')->get();
        }

        return view('admin.hr.alerts.index', compact('alerts', 'templates'));
    }

    public function store(Request $request)
    {
        $this->ensureSchema();
        $request->validate([
            'name' => 'required|string|max:255',
            'attendance_condition' => 'required|string',
            'days_count' => 'required|integer|min:1|max:365',
            'letter_template_id' => 'required|exists:letter_templates,id',
            'frequency' => 'required|in:day,week,month',
            'is_active' => 'nullable',
        ]);

        $business_id = $this->getActiveBusinessId();
        $tpl = LetterTemplate::find($request->letter_template_id);
        $tplName = $tpl ? $tpl->title : 'Assigned Letter';

        $generatedDesc = "If attendance {$request->attendance_condition} is more than {$request->days_count} day(s), send {$tplName}, check every {$request->frequency}";

        HrAlert::create([
            'business_id' => $business_id,
            'name' => $request->name,
            'attendance_condition' => $request->attendance_condition,
            'days_count' => (int)$request->days_count,
            'letter_template_id' => $request->letter_template_id,
            'frequency' => $request->frequency,
            'description' => $generatedDesc,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('hr.alerts.index')->with('success', 'Alert rule created successfully.');
    }

    public function update(Request $request, $id)
    {
        $this->ensureSchema();
        $request->validate([
            'name' => 'required|string|max:255',
            'attendance_condition' => 'required|string',
            'days_count' => 'required|integer|min:1|max:365',
            'letter_template_id' => 'required|exists:letter_templates,id',
            'frequency' => 'required|in:day,week,month',
            'is_active' => 'nullable',
        ]);

        $alert = HrAlert::findOrFail($id);
        $tpl = LetterTemplate::find($request->letter_template_id);
        $tplName = $tpl ? $tpl->title : 'Assigned Letter';

        $generatedDesc = "If attendance {$request->attendance_condition} is more than {$request->days_count} day(s), send {$tplName}, check every {$request->frequency}";

        $alert->update([
            'name' => $request->name,
            'attendance_condition' => $request->attendance_condition,
            'days_count' => (int)$request->days_count,
            'letter_template_id' => $request->letter_template_id,
            'frequency' => $request->frequency,
            'description' => $generatedDesc,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('hr.alerts.index')->with('success', 'Alert rule updated successfully.');
    }

    public function toggleStatus($id)
    {
        $this->ensureSchema();
        $alert = HrAlert::findOrFail($id);
        $alert->update([
            'is_active' => !$alert->is_active
        ]);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'status' => true,
                'is_active' => (bool)$alert->is_active
            ]);
        }

        return redirect()->route('hr.alerts.index')->with('success', 'Alert status updated successfully.');
    }

    public function destroy($id)
    {
        $this->ensureSchema();
        try {
            $alert = HrAlert::findOrFail($id);
            $alert->delete();

            return redirect()->route('hr.alerts.index')->with('success', 'Alert rule deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('hr.alerts.index')->with('error', 'Failed to delete alert rule: ' . $e->getMessage());
        }
    }
}
