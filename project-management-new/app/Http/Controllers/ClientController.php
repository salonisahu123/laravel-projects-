<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\ClientDocument;
use App\Models\ProjectMessage;
use App\Models\ProjectMessageReceipt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    /**
     * Check role permission for Client module actions.
     */
    private function hasClientPermission(string $action): bool
    {
        $authUser = Auth::user();
        if (!$authUser) return false;
        if ($authUser->is_admin === 'ADM' || $authUser->is_admin === 'COM') return true;

        $perm = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id);
            })
            ->first();

        return $perm && isset($perm->{$action}) && (int)$perm->{$action} === 2;
    }

    /**
     * Get authorized client collection based on user role and company.
     */
    private function getClientList($authUser)
    {
        $query = User::where('is_admin', 'CLI')->with('clientDocuments');
        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        if ($authUser->is_admin === 'ADM' && $isGlobal) {
            return $query->latest()->get();
        }

        $targetCompanyId = $activeCompanyId ?: 102;
        return $query->where(function ($q) use ($targetCompanyId) {
            $q->where('company_id', $targetCompanyId);
            if ($targetCompanyId == 102) {
                $q->orWhereNull('company_id');
            }
        })->latest()->get();
    }

    /**
     * Attach ticket statistics and attention risk assessment to clients.
     */
    private function enrichClientsWithTicketStats($clients)
    {
        if ($clients->isEmpty()) {
            return $clients;
        }

        $allProjects = Project::whereNotNull('client_id')->select('id', 'client_id', 'project_name')->get()->groupBy('client_id');
        $allTickets = Ticket::select('id', 'ticket_id', 'email', 'auth_id', 'project_id', 'priority', 'status', 'created_at')->get();

        return $clients->map(function ($c) use ($allProjects, $allTickets) {
            $cProjects = $allProjects->get($c->id, collect());
            $cProjIds = $cProjects->pluck('id')->all();
            $cEmail = strtolower(trim((string)$c->email));

            $cTickets = $allTickets->filter(function ($t) use ($c, $cProjIds, $cEmail) {
                if ((int)$t->auth_id === (int)$c->id) return true;
                if ($cEmail !== '' && strtolower(trim((string)$t->email)) === $cEmail) return true;
                if (!empty($cProjIds) && in_array((int)$t->project_id, $cProjIds, true)) return true;
                return false;
            });

            $totalTickets = $cTickets->count();
            $openTickets = $cTickets->whereIn('status', ['pending', 'assigned', 'in_progress', 'reopen'])->count();
            $criticalOpen = $cTickets->whereIn('status', ['pending', 'assigned', 'in_progress', 'reopen'])
                ->filter(fn($t) => in_array(strtolower((string)$t->priority), ['high', 'urgent']))->count();

            // High Attention: 2+ open tickets, 5+ total tickets, or any critical/high priority open issue
            $attentionLevel = 'healthy';
            if ($openTickets >= 2 || $totalTickets >= 5 || $criticalOpen >= 1) {
                $attentionLevel = 'high';
            } elseif ($openTickets >= 1 || $totalTickets >= 2) {
                $attentionLevel = 'moderate';
            }

            $c->projects_count = $cProjects->count();
            $c->total_tickets_count = $totalTickets;
            $c->open_tickets_count = $openTickets;
            $c->critical_open_tickets_count = $criticalOpen;
            $c->attention_level = $attentionLevel;
            return $c;
        });
    }

    /* ================= INDEX ================= */
    public function index()
    {
        $authUser = Auth::user();
        $rawClients = $this->getClientList($authUser);
        $clients = $this->enrichClientsWithTicketStats($rawClients);

        $totalClientsCount = $clients->count();
        $highAttentionClients = $clients->filter(fn($c) => $c->attention_level === 'high');
        $highAttentionCount = $highAttentionClients->count();
        $moderateCount = $clients->filter(fn($c) => $c->attention_level === 'moderate')->count();
        $healthyCount = $clients->filter(fn($c) => $c->attention_level === 'healthy')->count();
        $totalOpenTicketsCount = $clients->sum('open_tickets_count');
        $criticalTicketsCount = $clients->sum('critical_open_tickets_count');

        return view('client.index', compact(
            'clients',
            'totalClientsCount',
            'highAttentionClients',
            'highAttentionCount',
            'moderateCount',
            'healthyCount',
            'totalOpenTicketsCount',
            'criticalTicketsCount'
        ));
    }

    /* ================= SAMPLE IMPORT DOWNLOAD ================= */
    public function sampleImport()
    {
        $authUser = Auth::user();
        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_add'))) {
            abort(403);
        }

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="client_bulk_import_sample.csv"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = ['Name', 'Email', 'Mobile No', 'Address', 'Password (Optional)', 'Bio'];

        $sampleRows = [
            ['Acme Global Solutions', 'contact@acmeglobal.com', '9876543210', 'Suite 401, Tech Park, Bangalore', 'Client@123', 'Key Enterprise Retainer Client'],
            ['Pinnacle Ventures', 'support@pinnacle.org', '8887924470', 'Sector 18, Cyber City, Gurgaon', 'Client@123', 'Digital Marketing & Growth Partner'],
            ['Apex Digital Health', 'billing@apexdigital.in', '9170281114', 'Civil Lines, Jhansi', 'Client@123', 'Web & Mobile App Client'],
        ];

        $callback = function () use ($columns, $sampleRows) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM for Excel
            fputcsv($file, $columns);
            foreach ($sampleRows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /* ================= BULK IMPORT ================= */
    public function import(Request $request)
    {
        $authUser = Auth::user();
        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_add'))) {
            abort(403, 'Unauthorized to import clients');
        }

        $request->validate([
            'import_file'       => 'required|file|mimes:csv,txt|max:10240',
            'duplicate_action'  => 'required|in:skip,update',
            'default_password'  => 'nullable|string|min:6',
        ]);

        $file = $request->file('import_file');
        $duplicateAction = $request->input('duplicate_action', 'skip');
        $fallbackPassword = $request->input('default_password') ?: 'Client@123';

        $clientRole = Role::where('role_name', 'Client')->first();
        $clientRoleId = $clientRole ? $clientRole->id : null;

        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return redirect()->route('clients.index')->with('error', 'Could not read uploaded CSV file.');
        }

        // Check and strip UTF-8 BOM if present
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return redirect()->route('clients.index')->with('error', 'The uploaded file is empty.');
        }

        $headerMap = [];
        foreach ($header as $i => $col) {
            $norm = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$col)));
            $headerMap[$norm] = $i;
        }

        $imported = 0;
        $updated = 0;
        $skipped = 0;
        $rowNum = 1;

        while (($data = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (empty(array_filter($data))) continue;

            $getVal = function ($aliases) use ($data, $headerMap) {
                foreach ($aliases as $a) {
                    if (isset($headerMap[$a]) && isset($data[$headerMap[$a]])) {
                        $v = trim((string)$data[$headerMap[$a]]);
                        if ($v !== '') return $v;
                    }
                }
                return null;
            };

            $name = $getVal(['name', 'clientname', 'fullname', 'companyname']);
            $email = $getVal(['email', 'clientemail', 'emailaddress']);
            $mobile = $getVal(['mobileno', 'mobile', 'phone', 'phonenumber', 'contact']);
            $address = $getVal(['address', 'location', 'city']);
            $pwd = $getVal(['password', 'clientpassword']) ?: $fallbackPassword;
            $bio = $getVal(['bio', 'about', 'notes', 'description']);

            if (!$name || !$email) {
                $skipped++;
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                continue;
            }

            $cleanMobile = preg_replace('/[^0-9]/', '', (string)$mobile);
            if (strlen($cleanMobile) > 10) {
                $cleanMobile = substr($cleanMobile, -10);
            }
            if (strlen($cleanMobile) < 10) {
                $cleanMobile = str_pad($cleanMobile, 10, '0', STR_PAD_RIGHT);
            }

            $existingUser = User::where('email', $email)->first();

            if ($existingUser) {
                if ($duplicateAction === 'update') {
                    $existingUser->name = $name;
                    if ($cleanMobile) $existingUser->mobile_no = $cleanMobile;
                    if ($address) $existingUser->address = $address;
                    if ($bio) $existingUser->bio = $bio;
                    if (!empty($pwd) && $pwd !== $fallbackPassword) {
                        $existingUser->password = Hash::make($pwd);
                        $existingUser->password_word = $pwd;
                    }
                    $existingUser->save();
                    $updated++;
                } else {
                    $skipped++;
                }
            } else {
                $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;
                $newUser = new User();
                $newUser->name = $name;
                $newUser->email = $email;
                $newUser->mobile_no = $cleanMobile;
                $newUser->address = $address;
                $newUser->bio = $bio;
                $newUser->company_id = $targetCompanyId;
                $newUser->role_id = $clientRoleId;
                $newUser->is_admin = 'CLI';
                $newUser->password = Hash::make($pwd);
                $newUser->password_word = $pwd;
                $newUser->save();
                $imported++;
            }
        }

        fclose($handle);

        $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;
        Activity::create([
            'company_id'  => $targetCompanyId,
            'auth_id'     => $authUser->id,
            'table_name'  => 'clients',
            'table_id'    => $authUser->id,
            'operation'   => 'import',
            'description' => "Bulk imported clients: {$imported} added, {$updated} updated, {$skipped} skipped.",
        ]);

        $msg = "Bulk import completed! {$imported} clients added, {$updated} updated, {$skipped} skipped.";
        return redirect()->route('clients.index')->with('success', $msg);
    }

    /* ================= EXPORT EXCEL / CSV ================= */
    public function export(Request $request)
    {
        $authUser = Auth::user();
        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_show') || $this->hasClientPermission('all_client_view'))) {
            abort(403, 'Unauthorized to export clients');
        }

        $rawClients = $this->getClientList($authUser);
        $clientsWithStats = $this->enrichClientsWithTicketStats($rawClients);

        $filterAttention = $request->query('attention');
        if ($filterAttention && in_array($filterAttention, ['high', 'moderate', 'healthy'], true)) {
            $clientsWithStats = $clientsWithStats->filter(fn($c) => $c->attention_level === $filterAttention);
        }

        $fileName = 'clients_report_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = [
            'Client ID',
            'Client Name',
            'Email',
            'Mobile No',
            'Address',
            'Total Projects',
            'Total Tickets',
            'Open / Pending Tickets',
            'High Priority Tickets',
            'Attention Level',
            'Joined Date'
        ];

        $callback = function () use ($columns, $clientsWithStats) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM for Excel
            fputcsv($file, $columns);

            foreach ($clientsWithStats as $c) {
                $attentionLabel = match($c->attention_level) {
                    'high'     => 'CRITICAL ATTENTION NEEDED',
                    'moderate' => 'MODERATE WATCHLIST',
                    default    => 'HEALTHY',
                };

                fputcsv($file, [
                    $c->id,
                    $c->name,
                    $c->email,
                    $c->mobile_no,
                    $c->address ?: '-',
                    $c->projects_count,
                    $c->total_tickets_count,
                    $c->open_tickets_count,
                    $c->critical_open_tickets_count,
                    $attentionLabel,
                    $c->created_at ? $c->created_at->format('Y-m-d') : '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /* ================= CREATE ================= */
    public function create()
    {
        $authUser = Auth::user();

        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_add'))) {
            abort(403, 'Unauthorized');
        }

        return view('client.create');
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $authUser = Auth::user();

        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_add'))) {
            abort(403);
        }

        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'mobile_no'  => 'required|digits:10',
            'password'   => 'required|min:6',
            'address'    => 'nullable|string',
            'image'      => 'nullable|image|max:2048',
        ]);

        $clientRole = Role::where('role_name', 'Client')->first();
        $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;

        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile_no = $request->mobile_no;
        $user->address = $request->address;
        $user->bio = $request->bio;

        $user->company_id = $targetCompanyId;
        $user->role_id = $clientRole ? $clientRole->id : null;

        $user->is_admin = 'CLI';

        $user->password = Hash::make($request->password);
        $user->password_word = $request->password;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/client'), $name);
            $user->image = $name;
        }

        $user->save();

        // Handle attached client / employee documents
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                if ($file && $file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $ext = strtolower($file->getClientOriginalExtension());
                    $fileName = time() . '_' . uniqid() . '.' . $ext;
                    $sizeBytes = $file->getSize();
                    $sizeStr = $sizeBytes >= 1048576 
                        ? round($sizeBytes / 1048576, 2) . ' MB' 
                        : round($sizeBytes / 1024, 1) . ' KB';

                    $file->move(public_path('uploads/client_documents'), $fileName);

                    ClientDocument::create([
                        'client_id'      => $user->id,
                        'document_title' => $request->document_title ?: pathinfo($originalName, PATHINFO_FILENAME),
                        'document_type'  => $request->document_type ?: 'general',
                        'file_path'      => 'uploads/client_documents/' . $fileName,
                        'original_name'  => $originalName,
                        'file_size'      => $sizeStr,
                        'file_extension' => $ext,
                        'uploaded_by'    => $authUser->id,
                        'notes'          => $request->document_notes ?: null,
                    ]);
                }
            }
        } elseif ($request->hasFile('document')) {
            $file = $request->file('document');
            if ($file && $file->isValid()) {
                $originalName = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
                $fileName = time() . '_' . uniqid() . '.' . $ext;
                $sizeBytes = $file->getSize();
                $sizeStr = $sizeBytes >= 1048576 
                    ? round($sizeBytes / 1048576, 2) . ' MB' 
                    : round($sizeBytes / 1024, 1) . ' KB';

                $file->move(public_path('uploads/client_documents'), $fileName);

                ClientDocument::create([
                    'client_id'      => $user->id,
                    'document_title' => $request->document_title ?: pathinfo($originalName, PATHINFO_FILENAME),
                    'document_type'  => $request->document_type ?: 'general',
                    'file_path'      => 'uploads/client_documents/' . $fileName,
                    'original_name'  => $originalName,
                    'file_size'      => $sizeStr,
                    'file_extension' => $ext,
                    'uploaded_by'    => $authUser->id,
                    'notes'          => $request->document_notes ?: null,
                ]);
            }
        }

        Activity::create([
            'company_id' => $targetCompanyId,
            'auth_id' => $authUser->id,
            'table_name' => 'clients',
            'table_id' => $user->id,
            'operation' => 'create',
            'description' => 'Created client: '.$user->name,
        ]);

        return redirect()->route('clients.index')
            ->with('success', 'Client added successfully');
    }

    /* ================= EDIT ================= */
    public function edit($id)
    {
        $authUser = Auth::user();

        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_edit'))) {
            abort(403);
        }

        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $clientQuery = User::where('id', $id)->where('is_admin', 'CLI');
        if ($activeCompanyId) {
            $clientQuery->where('company_id', $activeCompanyId);
        }
        $client = $clientQuery->firstOrFail();

        $clientDocuments = $client->clientDocuments()->latest()->get();
        $clientProjects = Project::where('client_id', $client->id)->latest()->get();
        $allProjects = Project::latest()->get(['id', 'project_name', 'client_id']);
        $allEmployees = User::whereIn('is_admin', ['EMP', 'COM', 'ADM'])
            ->where('id', '!=', $client->id)
            ->with('role')
            ->orderBy('name')
            ->get(['id', 'name', 'employee_code', 'role_id', 'is_admin']);
        return view('client.edit', compact('client', 'clientDocuments', 'clientProjects', 'allProjects', 'allEmployees'));
    }

    /* ================= SHOW ================= */
    public function show($id)
    {
        $authUser = Auth::user();

        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_show') || $this->hasClientPermission('all_client_view'))) {
            abort(403);
        }

        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $clientQuery = User::where('id', $id)->where('is_admin', 'CLI');
        if ($activeCompanyId) {
            $clientQuery->where('company_id', $activeCompanyId);
        }
        $client = $clientQuery->firstOrFail();

        $clientProjects = Project::where('client_id', $client->id)->latest()->get();
        $projectIds = $clientProjects->pluck('id')->all();

        $clientTickets = Ticket::where(function($q) use ($client, $projectIds) {
            $q->where('auth_id', $client->id)
              ->orWhereRaw('LOWER(email) = ?', [strtolower(trim((string)$client->email))]);
            if (!empty($projectIds)) {
                $q->orWhereIn('project_id', $projectIds);
            }
        })->latest()->get();

        $totalTickets = $clientTickets->count();
        $openTickets = $clientTickets->whereIn('status', ['pending', 'assigned', 'in_progress', 'reopen'])->count();
        $criticalTickets = $clientTickets->whereIn('status', ['pending', 'assigned', 'in_progress', 'reopen'])
            ->filter(fn($t) => in_array(strtolower((string)$t->priority), ['high', 'urgent']))->count();

        $attentionLevel = 'healthy';
        if ($openTickets >= 2 || $totalTickets >= 5 || $criticalTickets >= 1) {
            $attentionLevel = 'high';
        } elseif ($openTickets >= 1 || $totalTickets >= 2) {
            $attentionLevel = 'moderate';
        }

        $clientDocuments = $client->clientDocuments()->latest()->get();
        $allProjects = Project::latest()->get(['id', 'project_name', 'client_id']);
        $allEmployees = User::whereIn('is_admin', ['EMP', 'COM', 'ADM'])
            ->where('id', '!=', $client->id)
            ->with('role')
            ->orderBy('name')
            ->get(['id', 'name', 'employee_code', 'role_id', 'is_admin']);

        return view('client.show', compact('client', 'clientProjects', 'clientTickets', 'totalTickets', 'openTickets', 'criticalTickets', 'attentionLevel', 'clientDocuments', 'allProjects', 'allEmployees'));
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();

        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_edit'))) {
            abort(403);
        }

        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,'.$id,
            'mobile_no'  => 'required|digits:10',
            'address'    => 'nullable|string',
            'password'   => 'nullable|min:6',
            'image'      => 'nullable|image|max:2048',
        ]);

        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $clientQuery = User::where('id', $id)->where('is_admin', 'CLI');
        if ($activeCompanyId) {
            $clientQuery->where('company_id', $activeCompanyId);
        }
        $user = $clientQuery->firstOrFail();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile_no = $request->mobile_no;
        $user->address = $request->address;
        $user->bio = $request->bio;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->password_word = $request->password;
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/client'), $name);
            $user->image = $name;
        }

        $user->save();

        // Handle attached client / employee documents
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                if ($file && $file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $ext = strtolower($file->getClientOriginalExtension());
                    $fileName = time() . '_' . uniqid() . '.' . $ext;
                    $sizeBytes = $file->getSize();
                    $sizeStr = $sizeBytes >= 1048576 
                        ? round($sizeBytes / 1048576, 2) . ' MB' 
                        : round($sizeBytes / 1024, 1) . ' KB';

                    $file->move(public_path('uploads/client_documents'), $fileName);

                    ClientDocument::create([
                        'client_id'      => $user->id,
                        'document_title' => $request->document_title ?: pathinfo($originalName, PATHINFO_FILENAME),
                        'document_type'  => $request->document_type ?: 'general',
                        'file_path'      => 'uploads/client_documents/' . $fileName,
                        'original_name'  => $originalName,
                        'file_size'      => $sizeStr,
                        'file_extension' => $ext,
                        'uploaded_by'    => $authUser->id,
                        'notes'          => $request->document_notes ?: null,
                    ]);
                }
            }
        } elseif ($request->hasFile('document')) {
            $file = $request->file('document');
            if ($file && $file->isValid()) {
                $originalName = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension());
                $fileName = time() . '_' . uniqid() . '.' . $ext;
                $sizeBytes = $file->getSize();
                $sizeStr = $sizeBytes >= 1048576 
                    ? round($sizeBytes / 1048576, 2) . ' MB' 
                    : round($sizeBytes / 1024, 1) . ' KB';

                $file->move(public_path('uploads/client_documents'), $fileName);

                ClientDocument::create([
                    'client_id'      => $user->id,
                    'document_title' => $request->document_title ?: pathinfo($originalName, PATHINFO_FILENAME),
                    'document_type'  => $request->document_type ?: 'general',
                    'file_path'      => 'uploads/client_documents/' . $fileName,
                    'original_name'  => $originalName,
                    'file_size'      => $sizeStr,
                    'file_extension' => $ext,
                    'uploaded_by'    => $authUser->id,
                    'notes'          => $request->document_notes ?: null,
                ]);
            }
        }

        Activity::create([
            'company_id' => $activeCompanyId ?: ($user->company_id ?: 102),
            'auth_id' => $authUser->id,
            'table_name' => 'clients',
            'table_id' => $user->id,
            'operation' => 'update',
            'description' => 'Updated client: '.$user->name,
        ]);

        return redirect()->route('clients.index')
            ->with('success', 'Client updated successfully');
    }

    /* ================= DELETE ================= */
    public function destroy($id)
    {
        $authUser = Auth::user();

        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_delete'))) {
            abort(403);
        }

        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $clientQuery = User::where('id', $id)->where('is_admin', 'CLI');
        if ($activeCompanyId) {
            $clientQuery->where('company_id', $activeCompanyId);
        }
        $client = $clientQuery->firstOrFail();

        $client->delete();

        Activity::create([
            'company_id' => $activeCompanyId ?: ($client->company_id ?: 102),
            'auth_id' => $authUser->id,
            'table_name' => 'clients',
            'table_id' => $client->id,
            'operation' => 'delete',
            'description' => 'Deleted client: '.$client->name,
        ]);

        return redirect()->route('clients.index')
            ->with('success', 'Client deleted successfully');
    }

    /* ================= UPLOAD DOCUMENT ================= */
    public function uploadDocument(Request $request, $id)
    {
        $authUser = Auth::user();
        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_edit') || $this->hasClientPermission('client_add'))) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            abort(403);
        }

        $request->validate([
            'document'       => 'required|file|max:25600', // max 25MB
            'document_title' => 'nullable|string|max:255',
            'document_type'  => 'nullable|string|max:100',
            'notes'          => 'nullable|string|max:1000',
        ]);

        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $clientQuery = User::where('id', $id)->where('is_admin', 'CLI');
        if ($activeCompanyId) {
            $clientQuery->where('company_id', $activeCompanyId);
        }
        $client = $clientQuery->firstOrFail();

        $file = $request->file('document');
        $originalName = $file->getClientOriginalName();
        $ext = strtolower($file->getClientOriginalExtension());
        $fileName = time() . '_' . uniqid() . '.' . $ext;
        $sizeBytes = $file->getSize();
        $sizeStr = $sizeBytes >= 1048576 
            ? round($sizeBytes / 1048576, 2) . ' MB' 
            : round($sizeBytes / 1024, 1) . ' KB';

        $file->move(public_path('uploads/client_documents'), $fileName);

        $doc = ClientDocument::create([
            'client_id'      => $client->id,
            'document_title' => $request->document_title ?: pathinfo($originalName, PATHINFO_FILENAME),
            'document_type'  => $request->document_type ?: 'general',
            'file_path'      => 'uploads/client_documents/' . $fileName,
            'original_name'  => $originalName,
            'file_size'      => $sizeStr,
            'file_extension' => $ext,
            'uploaded_by'    => $authUser->id,
            'notes'          => $request->notes ?: null,
        ]);

        Activity::create([
            'company_id'  => $activeCompanyId ?: ($client->company_id ?: 102),
            'auth_id'     => $authUser->id,
            'table_name'  => 'client_documents',
            'table_id'    => $doc->id,
            'operation'   => 'create',
            'description' => "Uploaded document '{$doc->document_title}' for client {$client->name}",
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Document uploaded successfully!',
                'document' => [
                    'id'            => $doc->id,
                    'title'         => $doc->document_title,
                    'type'          => $doc->document_type,
                    'type_label'    => $doc->formatted_type,
                    'badge_class'   => $doc->badge_class,
                    'icon_class'    => $doc->icon_class,
                    'file_name'     => $doc->original_name,
                    'file_size'     => $doc->file_size,
                    'file_url'      => $doc->file_url,
                    'uploaded_date' => $doc->created_at->format('d M Y, h:i A'),
                    'notes'         => $doc->notes,
                ],
            ]);
        }

        return redirect()->back()->with('success', "Document '{$doc->document_title}' uploaded successfully!");
    }

    /* ================= DELETE DOCUMENT ================= */
    public function deleteDocument(Request $request, $docId)
    {
        $authUser = Auth::user();
        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_edit'))) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            abort(403);
        }

        $doc = ClientDocument::findOrFail($docId);
        $client = $doc->client;

        if ($doc->file_path && file_exists(public_path($doc->file_path))) {
            @unlink(public_path($doc->file_path));
        }

        $docTitle = $doc->document_title;
        $doc->delete();

        Activity::create([
            'company_id'  => $client?->company_id ?: 102,
            'auth_id'     => $authUser->id,
            'table_name'  => 'client_documents',
            'table_id'    => $docId,
            'operation'   => 'delete',
            'description' => "Deleted document '{$docTitle}' from client {$client?->name}",
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully!',
            ]);
        }

        return redirect()->back()->with('success', 'Document deleted successfully!');
    }

    /* ================= GET DOCUMENTS JSON ================= */
    public function getDocumentsJson($id)
    {
        $client = User::where('id', $id)->where('is_admin', 'CLI')->firstOrFail();
        $docs = $client->clientDocuments()->latest()->get()->map(function ($doc) {
            return [
                'id'            => $doc->id,
                'title'         => $doc->document_title,
                'type'          => $doc->document_type,
                'type_label'    => $doc->formatted_type,
                'badge_class'   => $doc->badge_class,
                'icon_class'    => $doc->icon_class,
                'file_name'     => $doc->original_name,
                'file_size'     => $doc->file_size,
                'file_url'      => $doc->file_url,
                'uploaded_date' => $doc->created_at ? $doc->created_at->format('d M Y, h:i A') : '-',
                'notes'         => $doc->notes,
            ];
        });

        return response()->json([
            'success'     => true,
            'client_id'   => $client->id,
            'client_name' => $client->name,
            'documents'   => $docs,
        ]);
    }

    /* ================= SHARE DOCUMENT TO PROJECT CHAT ================= */
    public function shareDocumentToChat(Request $request, $id)
    {
        $authUser = Auth::user();
        if (!($authUser->is_admin === 'ADM' || $this->hasClientPermission('client_show') || $this->hasClientPermission('client_edit') || $this->hasClientPermission('all_client_view'))) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $doc = ClientDocument::with('client')->findOrFail($id);

        $request->validate([
            'project_id' => 'nullable|exists:projects,id',
            'channel'    => 'nullable|in:team,client',
            'targets'    => 'nullable|array',
            'note'       => 'nullable|string|max:1000',
            'user_ids'   => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $rawTargets = $request->input('targets', []);
        $targets = [];

        if (is_array($rawTargets)) {
            foreach ($rawTargets as $t) {
                if (is_array($t) && !empty($t['project_id'])) {
                    $targets[] = [
                        'project_id' => (int)$t['project_id'],
                        'channel'    => ($t['channel'] ?? 'team') === 'client' ? 'client' : 'team',
                    ];
                } elseif (is_string($t) && str_contains($t, '_')) {
                    [$pid, $ch] = explode('_', $t, 2);
                    if (is_numeric($pid) && (int)$pid > 0) {
                        $targets[] = [
                            'project_id' => (int)$pid,
                            'channel'    => $ch === 'client' ? 'client' : 'team',
                        ];
                    }
                }
            }
        }

        if (empty($targets) && $request->filled('project_id')) {
            $targets[] = [
                'project_id' => (int)$request->input('project_id'),
                'channel'    => $request->input('channel') === 'client' ? 'client' : 'team',
            ];
        }

        if (empty($targets)) {
            return response()->json(['success' => false, 'message' => 'Please select at least one chat to forward to.'], 422);
        }

        $selectedUserIds = $request->input('user_ids', []);
        if (!is_array($selectedUserIds)) {
            $selectedUserIds = array_filter(explode(',', (string)$selectedUserIds));
        }
        $selectedUserIds = array_map('intval', array_filter($selectedUserIds));

        $taggedNames = [];
        if (!empty($selectedUserIds)) {
            $taggedNames = User::whereIn('id', $selectedUserIds)->pluck('name')->toArray();
        }

        $sourcePath = public_path($doc->file_path);
        if (!file_exists($sourcePath)) {
            return response()->json(['success' => false, 'message' => 'Document file not found on disk.'], 404);
        }

        $chatDir = storage_path('app/private/project_chat');
        if (!file_exists($chatDir)) {
            mkdir($chatDir, 0777, true);
        }

        $ext = strtolower($doc->file_extension ?: pathinfo($doc->file_path, PATHINFO_EXTENSION));
        $cleanOrigName = preg_replace('/[^A-Za-z0-9._-]/', '_', $doc->original_name ?: 'document.' . $ext);
        $targetFilename = time() . '_' . uniqid() . '_' . $cleanOrigName;
        copy($sourcePath, $chatDir . '/' . $targetFilename);

        $attachmentPath = 'private/project_chat/' . $targetFilename;

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
            $attachmentType = 'image';
        } elseif ($ext === 'pdf') {
            $attachmentType = 'pdf';
        } elseif (in_array($ext, ['doc', 'docx', 'txt', 'csv'])) {
            $attachmentType = 'doc';
        } elseif (in_array($ext, ['mp4', 'mov', 'avi', 'webm'])) {
            $attachmentType = 'video';
        } else {
            $attachmentType = 'file';
        }

        $clientName = $doc->client ? $doc->client->name : 'Client';
        $userNote = trim((string)$request->input('note', ''));
        $msgText = "📁 [Shared Client Document: {$doc->document_title}]\n"
            . "• Category: {$doc->formatted_type}\n"
            . "• Client: {$clientName}\n";

        if (!empty($taggedNames)) {
            $msgText .= "• 👥 Shared with (" . count($taggedNames) . " people): @" . implode(', @', $taggedNames) . "\n";
        }
        if ($userNote !== '') {
            $msgText .= "• Note: {$userNote}\n";
        }

        $projects = Project::whereIn('id', array_column($targets, 'project_id'))->get()->keyBy('id');
        $createdMessages = [];
        $firstChatUrl = '';
        $now = now();

        foreach ($targets as $t) {
            $projId = $t['project_id'];
            $channel = $t['channel'];
            $project = $projects->get($projId);
            if (!$project) continue;

            $msg = ProjectMessage::create([
                'project_id'      => $project->id,
                'chat_channel'    => $channel,
                'sender_id'       => $authUser->id,
                'message'         => $msgText,
                'attachment'      => $attachmentPath,
                'attachment_name' => $doc->original_name,
                'attachment_type' => $attachmentType,
                'read_by'         => [(int)$authUser->id],
            ]);

            $createdMessages[] = $msg;

            $activeMemberIds = $project->members()->pluck('users.id')->map(fn($uid) => (int)$uid)->toArray();
            if ($channel === 'client') {
                $recipientIds = collect($activeMemberIds)
                    ->push((int)$project->client_id)
                    ->merge($selectedUserIds)
                    ->filter(fn($uid) => $uid > 0 && $uid !== (int)$authUser->id)
                    ->unique()
                    ->values();
                $notifTitle = '🤝 [Client Chat] ' . $project->project_name . ' — Document Shared';
            } else {
                $adminIds = User::where('is_admin', 'ADM')->pluck('id')->map(fn($uid) => (int)$uid)->toArray();
                $recipientIds = collect($activeMemberIds)
                    ->merge($adminIds)
                    ->push((int)$project->auth_id)
                    ->merge($selectedUserIds)
                    ->filter(fn($uid) => $uid > 0 && $uid !== (int)$authUser->id)
                    ->unique()
                    ->values();
                $notifTitle = '💬 ' . $project->project_name . ' — Document Shared';
            }

            $notifSource = '/project-chats?project_id=' . $project->id . '&channel=' . $channel;
            if (empty($firstChatUrl)) {
                $firstChatUrl = $notifSource;
            }
            $preview = '📁 Shared document: ' . $doc->document_title . ' (' . $doc->original_name . ')';

            $receiptRows = [];
            $notifRows = [];
            foreach ($recipientIds as $rid) {
                $receiptRows[] = [
                    'message_id'   => $msg->id,
                    'project_id'   => $project->id,
                    'user_id'      => $rid,
                    'delivered_at' => $now,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
                $notifRows[] = [
                    'auth_id'     => $authUser->id,
                    'receiver_id' => $rid,
                    'company_id'  => $project->company_id ?? ($authUser->company_id ?: 102),
                    'title'       => $notifTitle,
                    'message'     => $preview,
                    'type'        => $channel === 'client' ? 'project_client_chat' : 'project_chat',
                    'source'      => $notifSource,
                    'is_read'     => 0,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
            }

            if (!empty($receiptRows)) {
                ProjectMessageReceipt::insert($receiptRows);
            }
            if (!empty($notifRows)) {
                try {
                    DB::table('notifications')->insert($notifRows);
                } catch (\Throwable $e) {}
                try {
                    \App\Services\RealtimeNotificationService::pushToUsers(
                        $recipientIds->all(),
                        $notifTitle,
                        $preview,
                        $channel === 'client' ? 'project_client_chat' : 'project_chat',
                        $notifSource
                    );
                } catch (\Throwable $e) {}
            }

            Activity::create([
                'company_id'  => $project->company_id ?? 102,
                'auth_id'     => $authUser->id,
                'table_name'  => 'project_messages',
                'table_id'    => $msg->id,
                'operation'   => 'create',
                'description' => "Shared client document '{$doc->document_title}' to project '{$project->project_name}' ({$channel} chat)",
            ]);
        }

        $sentCount = count($createdMessages);
        return response()->json([
            'success'   => true,
            'message'   => $sentCount === 1
                ? "Document '{$doc->document_title}' shared successfully!"
                : "Document '{$doc->document_title}' forwarded to {$sentCount} chats successfully!",
            'chat_url'  => $firstChatUrl ?: '/project-chats',
            'total_sent'=> $sentCount,
        ]);
    }

    public function getProjectMembersJson($projectId)
    {
        $project = Project::with('members:id,name,role_id')->findOrFail($projectId);
        $memberIds = $project->members->pluck('id')->all();
        return response()->json(['success' => true, 'member_ids' => $memberIds]);
    }

    /* ================= GET ALL DOCUMENTS JSON (FOR CHAT HUB VAULT PICKER) ================= */
    public function getAllDocumentsJson(Request $request)
    {
        $query = ClientDocument::with('client:id,name,mobile_no,email')->latest();
        if ($request->has('search') && trim((string)$request->search) !== '') {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('document_title', 'like', "%{$s}%")
                  ->orWhere('original_name', 'like', "%{$s}%")
                  ->orWhere('document_type', 'like', "%{$s}%")
                  ->orWhereHas('client', function($cq) use ($s) {
                      $cq->where('name', 'like', "%{$s}%");
                  });
            });
        }
        if ($request->has('client_id') && $request->client_id) {
            $query->where('client_id', $request->client_id);
        }

        $docs = $query->limit(50)->get()->map(function($doc) {
            return [
                'id'            => $doc->id,
                'title'         => $doc->document_title,
                'type'          => $doc->document_type,
                'type_label'    => $doc->formatted_type,
                'badge_class'   => $doc->badge_class,
                'icon_class'    => $doc->icon_class,
                'file_name'     => $doc->original_name,
                'file_size'     => $doc->file_size,
                'file_url'      => $doc->file_url,
                'client_name'   => $doc->client?->name ?? 'Client',
                'client_mobile' => $doc->client?->mobile_no ?? '',
                'uploaded_date' => $doc->created_at ? $doc->created_at->format('d M Y') : '-',
            ];
        });

        return response()->json(['success' => true, 'documents' => $docs]);
    }
}
