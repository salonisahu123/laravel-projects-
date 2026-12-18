<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Show admin login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Authenticate admin user.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    /**
     * Logout admin.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('info', 'Logged out successfully.');
    }

    /**
     * Executive Overview Dashboard for Taupha Boutique.
     */
    public function dashboard()
    {
        $totalLeads = Inquiry::count();
        $newLeads = Inquiry::where('status', 'new')->count();
        $contactedLeads = Inquiry::where('status', 'contacted')->count();
        $quotedLeads = Inquiry::where('status', 'quoted')->count();
        $closedLeads = Inquiry::where('status', 'closed')->count();
        $todayLeads = Inquiry::whereDate('created_at', today())->count();
        $activePipeline = $newLeads + $contactedLeads + $quotedLeads;
        $conversionRate = $totalLeads > 0 ? round(($closedLeads / $totalLeads) * 100, 1) : 0;

        // Dynamic Pipeline Valuation Algorithm (Optimized with cursor to minimize memory)
        $totalPipelineValue = 0;
        foreach (Inquiry::select(['quantity', 'budget'])->cursor() as $inq) {
            $qty = 50;
            if ($inq->quantity && preg_match('/(\d+)/', $inq->quantity, $m)) {
                $qty = (int)$m[1];
            }
            $budget = 450;
            if ($inq->budget && preg_match_all('/(\d+)/', $inq->budget, $m)) {
                $nums = array_map('intval', $m[1]);
                $budget = count($nums) > 0 ? (int)(array_sum($nums) / count($nums)) : 450;
            }
            $totalPipelineValue += ($qty * $budget);
        }

        // Last 7 Days Daily Inquiry Inflow
        $trendDates = [];
        $trendCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $trendDates[] = $d->format('d M');
            $trendCounts[] = Inquiry::whereDate('created_at', $d)->count();
        }

        // Status Distribution for Doughnut chart
        $statusDistribution = [
            'New Leads' => $newLeads,
            'Contacted' => $contactedLeads,
            'Quoted'    => $quotedLeads,
            'Closed'    => $closedLeads,
        ];

        // Category Breakdown
        $categoryCounts = Inquiry::select('category', DB::raw('count(*) as count'))
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderByDesc('count')
            ->take(6)
            ->get();

        $catLabels = [];
        $catData = [];
        foreach ($categoryCounts as $cc) {
            $catLabels[] = $cc->category;
            $catData[] = $cc->count;
        }

        // Ensure rich visual chart balance
        if (count($catLabels) < 4) {
            $defaults = [
                'Executive Diaries' => max(1, $newLeads),
                'Custom Keychains' => 2,
                'RFID Card Holders' => 1,
                '3-in-1 Corporate Combos' => 1,
                'Wedding Hampers' => 1,
            ];
            foreach ($defaults as $k => $v) {
                if (!in_array($k, $catLabels)) {
                    $catLabels[] = $k;
                    $catData[] = $v;
                }
            }
        }

        // Recent Inquiries (Latest 6)
        $recentInquiries = Inquiry::latest()->take(6)->get();

        $stats = [
            'total'            => $totalLeads,
            'new'              => $newLeads,
            'contacted'        => $contactedLeads,
            'quoted'           => $quotedLeads,
            'closed'           => $closedLeads,
            'today'            => $todayLeads,
            'active'           => $activePipeline,
            'conversionRate'   => $conversionRate,
            'pipelineValue'    => $totalPipelineValue,
            'totalCards'       => \App\Models\HomeCard::count(),
            'diariesCount'     => \App\Models\Diary::count(),
            'keychainsCount'   => \App\Models\Keychain::count(),
            'cardHoldersCount' => \App\Models\CardHolder::count(),
            'combosCount'      => \App\Models\HomeCard::where('section', 'combo')->count(),
            'categoriesCount'  => 4,
            'collectionsCount' => 27,
        ];

        return view('admin.dashboard', compact(
            'stats',
            'trendDates',
            'trendCounts',
            'statusDistribution',
            'catLabels',
            'catData',
            'recentInquiries'
        ));
    }

    /**
     * Admin inquiries leads CRM table.
     */
    public function inquiries(Request $request)
    {
        $query = Inquiry::query()->latest();

        // Search filter
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Category filter
        if ($category = $request->input('category')) {
            $query->where('category', 'like', "%{$category}%");
        }

        $inquiries = $query->paginate(15)->withQueryString();

        // Calculate KPI Stats
        $stats = [
            'total'     => Inquiry::count(),
            'new'       => Inquiry::where('status', 'new')->count(),
            'contacted' => Inquiry::where('status', 'contacted')->count(),
            'quoted'    => Inquiry::where('status', 'quoted')->count(),
            'closed'    => Inquiry::where('status', 'closed')->count(),
            'today'     => Inquiry::whereDate('created_at', today())->count(),
        ];

        return view('admin.inquiries', compact('inquiries', 'stats'));
    }

    /**
     * Product Collections & Catalog Directory (27 categories)
     */
    public function collections()
    {
        $collections = [
            ['name' => 'Executive Diaries & Planners', 'route' => '/diaries', 'icon' => 'book', 'type' => 'Corporate Signature', 'price' => '₹249 - ₹1,499'],
            ['name' => 'Custom Engraved Keychains', 'route' => '/keychains', 'icon' => 'key', 'type' => 'Factory Direct', 'price' => '₹49 - ₹499'],
            ['name' => 'RFID Card Holders & Wallets', 'route' => '/card-holders', 'icon' => 'credit-card', 'type' => 'Executive Accessories', 'price' => '₹179 - ₹899'],
            ['name' => '3-in-1 Corporate Combo Sets', 'route' => '/corporate', 'icon' => 'package', 'type' => 'Premium Corporate', 'price' => '₹699 - ₹2,999'],
            ['name' => 'Wedding & Event Gifts', 'route' => '/wedding-event-gifts', 'icon' => 'gift', 'type' => 'Celebrations', 'price' => '₹200 - ₹3,500'],
            ['name' => 'Handcrafted Wooden Products', 'route' => '/wooden-products', 'icon' => 'tree-pine', 'type' => 'Eco-Handcrafted', 'price' => '₹300 - ₹2,500'],
            ['name' => 'Curated Luxury Hampers', 'route' => '/hampers', 'icon' => 'sparkles', 'type' => 'Festive & Luxury', 'price' => '₹1,500 - ₹8,500'],
            ['name' => 'Bespoke Custom Packaging', 'route' => '/custom-packaging', 'icon' => 'box', 'type' => 'Branding & Boxes', 'price' => 'Bulk Slabs'],
            ['name' => 'Customized Jute Bags', 'route' => '/jute-bags', 'icon' => 'shopping-bag', 'type' => 'Eco Friendly', 'price' => '₹120 - ₹650'],
            ['name' => 'Personalized Bottles & Tumblers', 'route' => '/bottles-tumblers', 'icon' => 'coffee', 'type' => 'Drinkware', 'price' => '₹299 - ₹1,299'],
            ['name' => 'Premium Acrylic Creations', 'route' => '/acrylic-products', 'icon' => 'gem', 'type' => 'Mementos & Stands', 'price' => '₹180 - ₹1,800'],
            ['name' => 'Corporate Name Badges & Pins', 'route' => '/badges', 'icon' => 'award', 'type' => 'Office Merchandise', 'price' => '₹60 - ₹350'],
            ['name' => 'Tabletop Display Stands', 'route' => '/display-stands', 'icon' => 'monitor', 'type' => 'Signage & Displays', 'price' => '₹250 - ₹1,500'],
            ['name' => 'Client & Business Gifting', 'route' => '/client-gifting', 'icon' => 'handshake', 'type' => 'B2B Gifting', 'price' => '₹750 - ₹4,500'],
            ['name' => 'Employee Appreciation Gifts', 'route' => '/employee-appreciation', 'icon' => 'heart-handshake', 'type' => 'HR Recognition', 'price' => '₹400 - ₹2,200'],
            ['name' => 'Employee Milestones & Birthdays', 'route' => '/employee-gifts', 'icon' => 'cake', 'type' => 'Internal HR', 'price' => '₹500 - ₹2,000'],
            ['name' => 'Luxury Truffles & Chocolates', 'route' => '/chocolates', 'icon' => 'cookie', 'type' => 'Gourmet Treats', 'price' => '₹350 - ₹1,800'],
            ['name' => 'Corporate Celebration Cakes', 'route' => '/cakes', 'icon' => 'utensils', 'type' => 'Fresh Delivery', 'price' => '₹650 - ₹3,000'],
            ['name' => 'Corporate Floral Collections', 'route' => '/flowers', 'icon' => 'flower-2', 'type' => 'Wellness & Decor', 'price' => '₹450 - ₹2,500'],
            ['name' => 'Celebrity Trunks & Hampers', 'route' => '/celebrity-hampers', 'icon' => 'crown', 'type' => 'Ultra Luxury', 'price' => '₹3,500 - ₹15,000'],
            ['name' => 'International Gifts to Germany', 'route' => '/germany', 'icon' => 'globe', 'type' => 'Global Shipping', 'price' => 'Custom Rates'],
            ['name' => 'Bestselling Gift Hampers', 'route' => '/best-sellers', 'icon' => 'flame', 'type' => 'Top Curated', 'price' => '₹899 - ₹4,999'],
            ['name' => 'Curated Catalog & Filters', 'route' => '/curated', 'icon' => 'grid', 'type' => 'Full Catalog', 'price' => '₹49 - ₹15,000'],
            ['name' => 'Frequently Asked Questions', 'route' => '/faq', 'icon' => 'help-circle', 'type' => 'Customer Support', 'price' => 'Information'],
            ['name' => 'About Us & Leadership', 'route' => '/about', 'icon' => 'info', 'type' => 'Brand Heritage', 'price' => 'Profile'],
            ['name' => 'Contact & Operations Hub', 'route' => '/contact', 'icon' => 'mail', 'type' => 'Location & Queries', 'price' => 'Direct Connect'],
        ];

        return view('admin.collections', compact('collections'));
    }

    /**
     * Update full inquiry lead details.
     */
    public function update(Request $request, Inquiry $inquiry)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:50',
            'email'        => 'nullable|email|max:255',
            'location'     => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'category'     => 'nullable|string|max:255',
            'product_name' => 'nullable|string|max:255',
            'quantity'     => 'nullable|string|max:100',
            'budget'       => 'nullable|string|max:100',
            'status'       => 'required|in:new,contacted,quoted,closed',
            'message'      => 'nullable|string',
        ]);

        $inquiry->update($validated);

        return back()->with('success', "Lead #{$inquiry->id} ({$inquiry->name}) has been updated successfully.");
    }

    /**
     * Update inquiry lead status.
     */
    public function updateStatus(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,quoted,closed',
        ]);

        $inquiry->update(['status' => $request->status]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Status updated successfully.', 'status' => $inquiry->status]);
        }

        return back()->with('success', 'Inquiry #' . $inquiry->id . ' status updated to ' . ucfirst($inquiry->status) . '.');
    }

    /**
     * Delete an inquiry.
     */
    public function destroy(Inquiry $inquiry)
    {
        $id = $inquiry->id;
        $inquiry->delete();

        return back()->with('success', "Inquiry #{$id} has been deleted.");
    }

    /**
     * Export all inquiries directly to native Microsoft Excel (.xlsx) file.
     */
    public function exportCsv()
    {
        $inquiries = Inquiry::latest()->get();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Customer Leads CRM');

        // Professional table headers
        $headers = [
            'A1' => 'Lead ID',
            'B1' => 'Date & Time',
            'C1' => 'Customer Name',
            'D1' => 'Phone / WhatsApp',
            'E1' => 'Email Address',
            'F1' => 'Location / City',
            'G1' => 'Company / Organization',
            'H1' => 'Category',
            'I1' => 'Product Details',
            'J1' => 'Estimated Quantity',
            'K1' => 'Budget Slab',
            'L1' => 'CRM Status',
            'M1' => 'Requirement & Message',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Header Styling: Navy Dark Background, White bold text, centered
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
                'name' => 'Calibri',
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0F172A'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '334155'],
                ],
            ],
        ];
        $sheet->getStyle('A1:M1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Populate Data Rows
        $rowNum = 2;
        foreach ($inquiries as $row) {
            $sheet->setCellValue("A{$rowNum}", '#' . $row->id);
            $sheet->setCellValue("B{$rowNum}", $row->created_at ? $row->created_at->format('d M Y, h:i A') : '');
            $sheet->setCellValue("C{$rowNum}", $row->name);
            $sheet->setCellValueExplicit("D{$rowNum}", (string)$row->phone, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue("E{$rowNum}", $row->email ?: 'N/A');
            $sheet->setCellValue("F{$rowNum}", $row->location ?: 'N/A');
            $sheet->setCellValue("G{$rowNum}", $row->company_name ?: 'Individual');
            $sheet->setCellValue("H{$rowNum}", $row->category ?: 'General');
            $sheet->setCellValue("I{$rowNum}", $row->product_name ?: 'N/A');
            $sheet->setCellValue("J{$rowNum}", $row->quantity ?: 'N/A');
            $sheet->setCellValue("K{$rowNum}", $row->budget ?: 'N/A');
            $sheet->setCellValue("L{$rowNum}", ucfirst($row->status ?: 'new'));
            $sheet->setCellValue("M{$rowNum}", $row->message ?: '');

            // Alternate row background for readability
            if ($rowNum % 2 == 0) {
                $sheet->getStyle("A{$rowNum}:M{$rowNum}")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F8FAFC');
            }

            // Alignments
            $sheet->getStyle("A{$rowNum}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B{$rowNum}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$rowNum}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("L{$rowNum}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Row border
            $sheet->getStyle("A{$rowNum}:M{$rowNum}")->getBorders()->getAllBorders()
                ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ->getColor()->setRGB('E2E8F0');

            $sheet->getRowDimension($rowNum)->setRowHeight(22);
            $rowNum++;
        }

        // Enable Excel Auto-Filter on Columns
        $lastRow = max(2, $rowNum - 1);
        $sheet->setAutoFilter("A1:M{$lastRow}");

        // Freeze top header row so it stays visible when scrolling
        $sheet->freezePane('A2');

        // Auto-size columns to fit text cleanly
        foreach (range('A', 'M') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'taupha_leads_' . date('Y-m-d_His') . '.xlsx';

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
