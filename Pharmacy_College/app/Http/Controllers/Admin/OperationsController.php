<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Department;
use App\Models\LabItem;
use App\Models\LibraryBook;
use App\Models\Location;
use App\Models\NoticeEvent;
use App\Models\Task;
use App\Models\TaskCategory;
use App\Models\Ticket;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OperationsController extends Controller
{
    public function labInventory(): View
    {
        $items = LabItem::with(['location', 'department'])->latest()->get();
        $locations = Location::where('location_type', 'laboratory')->orderBy('name')->get();
        $departments = Department::orderBy('dept_name')->get();
        return view('admin.lab-inventory.index', compact('items', 'locations', 'departments'));
    }

    public function storeLabItem(Request $request): RedirectResponse
    {
        $data = $this->validateLabItem($request);
        $data['barcode'] = 'LAB-' . strtoupper($data['item_code']);
        $status = $this->resolveLabConditionStatus($data);
        $data['condition_status'] = $status;
        $labItem = LabItem::create($data);
        if (in_array($status, ['low_stock', 'expired'], true)) {
            NotificationService::push(
                'lab',
                $labItem->name,
                "Qty: {$labItem->quantity} {$labItem->unit}",
                route('admin.lab-inventory.index'),
                $status === 'expired' ? 'danger' : 'warning',
                ucfirst(str_replace('_', ' ', $status)),
                "lab:{$labItem->id}:{$status}"
            );
        }
        return back()->with('success', 'Lab item added with barcode.');
    }

    public function updateLabItem(Request $request, LabItem $labItem): RedirectResponse
    {
        $data = $this->validateLabItem($request, $labItem->id);
        $data['barcode'] = 'LAB-' . strtoupper($data['item_code']);
        $data['condition_status'] = $this->resolveLabConditionStatus($data);
        $labItem->update($data);

        return back()->with('success', "{$labItem->name} updated successfully.");
    }

    public function destroyLabItem(LabItem $labItem): RedirectResponse
    {
        $labItem->delete();
        return back()->with('success', 'Lab item removed.');
    }

    public function library(): View
    {
        $books = LibraryBook::with('course')->latest()->get();
        $courses = Course::orderBy('name')->get();
        return view('admin.library.index', compact('books', 'courses'));
    }

    public function storeBook(Request $request): RedirectResponse
    {
        $data = $this->validateBook($request);
        $next = (LibraryBook::max('id') ?? 0) + 1;
        $data['barcode'] = 'LIB-PH-' . (1000 + $next);
        $data['available_copies'] = $data['total_copies'];
        $data['is_digital'] = $request->boolean('is_digital');
        LibraryBook::create($data);
        return back()->with('success', 'Book added to Digital & Physical Library.');
    }

    public function updateBook(Request $request, LibraryBook $book): RedirectResponse
    {
        $data = $this->validateBook($request);
        $data['is_digital'] = $request->boolean('is_digital');
        if (isset($data['available_copies']) && $data['available_copies'] > $data['total_copies']) {
            $data['available_copies'] = $data['total_copies'];
        }
        $book->update($data);

        return back()->with('success', "{$book->title} updated successfully.");
    }

    public function destroyBook(LibraryBook $book): RedirectResponse
    {
        $book->delete();
        return back()->with('success', 'Book removed.');
    }

    public function tasks(): View
    {
        $tasks = Task::with(['category', 'location'])->latest()->get();
        $categories = TaskCategory::orderBy('sort_order')->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('dept_name')->get();
        return view('admin.tasks.index', compact('tasks', 'categories', 'locations', 'departments'));
    }

    public function storeTask(Request $request): RedirectResponse
    {
        $data = $this->validateTask($request);
        $data['user_id'] = Auth::id();
        $task = Task::create($data);
        NotificationService::push(
            'task',
            $task->title,
            'Due ' . $task->to_date,
            route('admin.pending-tasks'),
            $task->priority === 'high' ? 'danger' : 'info',
            ucfirst($task->priority),
            "task:{$task->id}"
        );
        return back()->with('success', 'Task added to Pending Tasks Board.');
    }

    public function updateTask(Request $request, Task $task): RedirectResponse
    {
        $task->update($this->validateTask($request));
        return back()->with('success', "Task \"{$task->title}\" updated.");
    }

    public function updateTaskStatus(Request $request, Task $task): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);
        $task->update($data);
        return back()->with('success', 'Task status updated.');
    }

    public function destroyTask(Task $task): RedirectResponse
    {
        $task->delete();
        return back()->with('success', 'Task deleted.');
    }

    public function tickets(): View
    {
        $tickets = Ticket::with(['location', 'department'])->latest()->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('dept_name')->get();
        return view('admin.tickets.index', compact('tickets', 'locations', 'departments'));
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $data = $this->validateTicket($request);
        $next = (Ticket::max('id') ?? 0) + 1;
        $data['ticket_no'] = 'TCK-' . date('Y') . '-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';
        $ticket = Ticket::create($data);
        NotificationService::push(
            'ticket',
            $ticket->title,
            "{$ticket->ticket_no} • {$ticket->subject}",
            route('admin.tickets.index'),
            $ticket->priority === 'high' ? 'danger' : 'info',
            strtoupper($ticket->priority),
            "ticket:{$ticket->id}"
        );
        return back()->with('success', 'Ticket raised successfully.');
    }

    public function updateTicket(Request $request, Ticket $ticket): RedirectResponse
    {
        $ticket->update($this->validateTicket($request));
        return back()->with('success', "Ticket {$ticket->ticket_no} updated.");
    }

    public function updateTicketStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,assigned,in_progress,hold,closed,reopen'],
        ]);
        $ticket->update($data);
        return back()->with('success', 'Ticket status updated.');
    }

    public function destroyTicket(Ticket $ticket): RedirectResponse
    {
        $no = $ticket->ticket_no;
        $ticket->delete();

        return back()->with('success', "Ticket {$no} deleted.");
    }

    public function notices(): View
    {
        $notices = NoticeEvent::with(['course', 'department'])->latest()->get();
        $courses = Course::orderBy('name')->get();
        $departments = Department::orderBy('dept_name')->get();
        return view('admin.notices.index', compact('notices', 'courses', 'departments'));
    }

    public function storeNotice(Request $request): RedirectResponse
    {
        $data = $this->validateNotice($request);
        $data['user_id'] = Auth::id();
        $data['is_public'] = $request->boolean('is_public', true);
        NoticeEvent::create($data);
        return back()->with('success', 'Notice / Event published.');
    }

    public function updateNotice(Request $request, NoticeEvent $notice): RedirectResponse
    {
        $data = $this->validateNotice($request);
        $data['is_public'] = $request->boolean('is_public');
        $notice->update($data);

        return back()->with('success', 'Notice / Event updated live.');
    }

    public function destroyNotice(NoticeEvent $notice): RedirectResponse
    {
        $notice->delete();
        return back()->with('success', 'Notice removed.');
    }

    private function validateLabItem(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'location_id' => ['required', 'exists:locations,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'item_code' => ['required', 'string', 'max:100', Rule::unique('lab_items', 'item_code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:equipment,chemical,glassware,instrument'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'min_stock_alert' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
        ]);
    }

    private function resolveLabConditionStatus(array $data): string
    {
        if (! empty($data['expiry_date']) && $data['expiry_date'] <= now()->toDateString()) {
            return 'expired';
        }

        return $data['quantity'] <= $data['min_stock_alert'] ? 'low_stock' : 'working';
    }

    private function validateBook(Request $request): array
    {
        return $request->validate([
            'isbn' => ['nullable', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'total_copies' => ['required', 'integer', 'min:1'],
            'available_copies' => ['nullable', 'integer', 'min:0'],
            'shelf_location' => ['nullable', 'string', 'max:100'],
            'is_digital' => ['nullable', 'boolean'],
            'digital_url' => ['nullable', 'url', 'max:255'],
        ]);
    }

    private function validateTask(Request $request): array
    {
        return $request->validate([
            'task_category_id' => ['required', 'exists:task_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);
    }

    private function validateTicket(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'ticket_type' => ['required', 'in:individual,location,anti_ragging,lab_issue'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'priority' => ['required', 'in:low,medium,high'],
            'description' => ['nullable', 'string'],
        ]);
    }

    private function validateNotice(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_type' => ['required', 'in:notice,seminar,ideathon,workshop,exam'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'event_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
