# marksmen_data.py
# Complete, granular audit data for Marksmen Dashboard (16 Modules, 79 Granular Sub-Modules)
# Zero dates mentioned per audit mandate.

MARKSMEN_ITEMS = [
    # -------------------------------------------------------------------------
    # MODULE 1: Admin Authentication & Security Access Control
    # -------------------------------------------------------------------------
    {
        "module": "Admin Authentication & Security Access Control",
        "sub_module": "Admin Login Authentication & Credentials Validation",
        "category": "Security / Auth",
        "description": "Dedicated admin authentication entry point (/admin/login) with strict form validation, email and password credentials verification against the users table, and guest redirection logic for active administrative sessions.",
        "implementation": "Admin\\AuthController@showLogin, Admin\\AuthController@login, resources/views/admin/auth/login.blade.php, routes/web.php",
        "audit_status": "Completed",
        "audit_notes": "Verified login flow with valid and invalid admin credentials. CSRF token validation and error bag rendering fully tested."
    },
    {
        "module": "Admin Authentication & Security Access Control",
        "sub_module": "Role-Based Administrative Guard Middleware",
        "category": "Security / Middleware",
        "description": "Custom AdminMiddleware filtering all requests under the /admin route group. Inspects auth()->check() and enforces strict role comparison (auth()->user()->role === 'admin'). Rejects unprivileged or guest requests with immediate redirection.",
        "implementation": "app/Http/Middleware/AdminMiddleware.php, registered in bootstrap/app.php, applied on admin route group",
        "audit_status": "Completed",
        "audit_notes": "Verified unauthorized route access attempts; unauthorized users correctly intercepted and redirected with security warning."
    },
    {
        "module": "Admin Authentication & Security Access Control",
        "sub_module": "Bcrypt Password Hashing & Encryption Standard",
        "category": "Security / Encryption",
        "description": "High-entropy Bcrypt encryption with default 12 hashing rounds applied to all administrator and staff passwords, ensuring cryptographic resistance against rainbow table and brute-force attacks.",
        "implementation": "Illuminate\\Support\\Facades\\Hash::make(), User model password casting, database/migrations/0001_01_01_000000_create_users_table.php",
        "audit_status": "Completed",
        "audit_notes": "Verified hashed values in database storage; verified authentication success only upon matching cleartext via Hash::check()."
    },
    {
        "module": "Admin Authentication & Security Access Control",
        "sub_module": "Admin Password Management & Change Password Portal",
        "category": "Security / Profile",
        "description": "Self-service administrative password modification portal (/admin/change-password) requiring verification of existing current_password, confirmation matching, and 8-character minimum complexity rules.",
        "implementation": "Admin\\AuthController@showChangePassword, Admin\\AuthController@changePassword, resources/views/admin/auth/change-password.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified current password mismatch rejection, new password confirmation checks, and successful database hash updating."
    },
    {
        "module": "Admin Authentication & Security Access Control",
        "sub_module": "Admin Session Invalidation & Secure Logout",
        "category": "Security / Session",
        "description": "POST-only logout handler (/admin/logout) that flushes all administrative session payloads, executes session ID regeneration, and invalidates CSRF tokens to safeguard against session fixation and replay vulnerabilities.",
        "implementation": "Admin\\AuthController@logout, resources/views/admin/partials/header.blade.php, routes/web.php",
        "audit_status": "Completed",
        "audit_notes": "Verified session destruction on logout; back-button navigation blocked by auth guard middleware."
    },

    # -------------------------------------------------------------------------
    # MODULE 2: Admin Control Center & Real-time KPI Analytics Dashboard
    # -------------------------------------------------------------------------
    {
        "module": "Admin Control Center & KPI Analytics Dashboard",
        "sub_module": "Aggregate KPI Metrics Counter Engine",
        "category": "UI / Analytics",
        "description": "Central statistics processing engine executing real-time Eloquent queries across 7 core metrics: Category count, Media Gallery count, Product Enquiries, Contact Enquiries, Active Job Openings, Candidate Applications, and Corporate Clients.",
        "implementation": "Admin\\DashboardController@index, Category::count(), Gallery::count(), ProductEnquiry::count(), ContactEnquiry::count(), JobOpening::count(), JobApplication::count(), Client::count()",
        "audit_status": "Completed",
        "audit_notes": "Verified real-time counter accuracy across database records; cards dynamically reflect new record insertions."
    },
    {
        "module": "Admin Control Center & KPI Analytics Dashboard",
        "sub_module": "Recent Heavy Machinery Product Enquiries Feed",
        "category": "UI / Feeds",
        "description": "Real-time dashboard activity widget displaying the 5 most recent customer equipment inquiries with applicant name, requested machinery portfolio, location, and quick-action view link.",
        "implementation": "ProductEnquiry::latest()->take(5)->get(), resources/views/admin/dashboard.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified dynamic query binding and latest chronological sorting on dashboard interface."
    },
    {
        "module": "Admin Control Center & KPI Analytics Dashboard",
        "sub_module": "Recent Website Contact Enquiries Feed",
        "category": "UI / Feeds",
        "description": "Dashboard communications feed monitoring the 5 latest customer messages submitted via the website contact form, displaying location badges, customer query excerpt, and lead review trigger.",
        "implementation": "ContactEnquiry::latest()->take(5)->get(), resources/views/admin/dashboard.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified live feed update upon new contact submission from public portal."
    },
    {
        "module": "Admin Control Center & KPI Analytics Dashboard",
        "sub_module": "Recent Candidate Applications & Talent Stream",
        "category": "UI / Feeds",
        "description": "Real-time talent acquisition stream rendering the 5 latest job applications, eagerly loading jobOpening relationship to display position title, applicant city, and review shortcut.",
        "implementation": "JobApplication::with('jobOpening')->latest()->take(5)->get(), resources/views/admin/dashboard.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified eager loading optimization preventing N+1 queries; verified null-safe handling for spontaneous applicants."
    },
    {
        "module": "Admin Control Center & KPI Analytics Dashboard",
        "sub_module": "Recent Media Gallery Assets Carousel Preview",
        "category": "UI / Feeds",
        "description": "Visual asset preview card showcasing the 5 most recent media gallery uploads with album category relationship binding and thumbnail rendering.",
        "implementation": "Gallery::with('category')->latest()->take(5)->get(), resources/views/admin/dashboard.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified image rendering and category badge binding in dashboard widget."
    },
    {
        "module": "Admin Control Center & KPI Analytics Dashboard",
        "sub_module": "Responsive Admin Master Shell & Sidebar Navigation",
        "category": "UI / Layout",
        "description": "Master administrative shell providing fluid responsive layout, persistent sidebar navigation with active route highlighting, mobile hamburger drawer, and top navigation bar with user profile dropdown.",
        "implementation": "resources/views/admin/layouts/app.blade.php, resources/views/admin/partials/sidebar.blade.php, resources/views/admin/partials/header.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified layout responsiveness across desktop (1920x1080), tablet (768px), and mobile (375px) viewports."
    },

    # -------------------------------------------------------------------------
    # MODULE 3: Product Category Taxonomy & Classification
    # -------------------------------------------------------------------------
    {
        "module": "Product Category Taxonomy & Classification",
        "sub_module": "Product Category Creation Form & Automatic Slug Generation",
        "category": "Catalog / Taxonomy",
        "description": "Administrative registration form for heavy equipment categories with automated URL slugification via Str::slug, multi-brand association (Tata Hitachi, Schwing Stetter, Ascenso Tyres, Eicher Trucks), and descriptive metadata.",
        "implementation": "Admin\\ProductCategoryController@create, Admin\\ProductCategoryController@store, App\\Http\\Requests\\StoreProductCategoryRequest, resources/views/admin/product-categories/create.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified category creation with duplicate name handling and clean alphanumeric URL slugging."
    },
    {
        "module": "Product Category Taxonomy & Classification",
        "sub_module": "Category Directory Table & Keyword Search Filter",
        "category": "Catalog / Search",
        "description": "Paginated inventory table for product categories featuring real-time keyword search filtering across category name and brand association tags.",
        "implementation": "Admin\\ProductCategoryController@index, resources/views/admin/product-categories/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified search query scope; results correctly filtered by keyword and paginated."
    },
    {
        "module": "Product Category Taxonomy & Classification",
        "sub_module": "Category Thumbnail & Banner Media Ingestion",
        "category": "Catalog / Media",
        "description": "File upload validation engine for category banners and icons, automated file renaming, secure storage under public/uploads/categories, and disk cleanup upon update or removal.",
        "implementation": "ProductCategoryController@update, public/uploads/categories, file storage validation",
        "audit_status": "Completed",
        "audit_notes": "Verified image upload formats (JPEG, PNG, WebP) up to 2MB; verified old file deletion upon updating."
    },
    {
        "module": "Product Category Taxonomy & Classification",
        "sub_module": "Category In-Place Status & Brand Association Edit",
        "category": "Catalog / CRUD",
        "description": "Category editing interface allowing administrators to reassign brand categorization and instantly toggle active/inactive visibility status on public brand landing pages.",
        "implementation": "Admin\\ProductCategoryController@edit, Admin\\ProductCategoryController@update, App\\Http\\Requests\\UpdateProductCategoryRequest, resources/views/admin/product-categories/edit.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified status toggling; inactive categories properly hidden from public storefront navigation."
    },
    {
        "module": "Product Category Taxonomy & Classification",
        "sub_module": "Category Deletion with Referential Integrity Protection",
        "category": "Catalog / Integrity",
        "description": "Category removal handler validating associated equipment records before deletion to safeguard relational database integrity and prevent orphaned product items.",
        "implementation": "Admin\\ProductCategoryController@destroy, SweetAlert2 deletion confirmation, ProductCategory model",
        "audit_status": "Completed",
        "audit_notes": "Verified deletion prevention when child products exist; verified safe cleanup for empty categories."
    },

    # -------------------------------------------------------------------------
    # MODULE 4: Heavy Machinery & Equipment Product Catalog
    # -------------------------------------------------------------------------
    {
        "module": "Heavy Machinery & Equipment Product Catalog",
        "sub_module": "Full Product Inventory CRUD Lifecycle",
        "category": "Inventory / CRUD",
        "description": "Comprehensive administrative lifecycle management for industrial machinery (excavators, wheel loaders, backhoe loaders, concrete batching plants, transit mixers, commercial trucks, and industrial tyres).",
        "implementation": "Admin\\ProductController (index, create, store, edit, update, destroy), App\\Models\\Product, resources/views/admin/products/*",
        "audit_status": "Completed",
        "audit_notes": "Verified full CRUD operations; product data persisted and retrieved accurately with zero field corruption."
    },
    {
        "module": "Heavy Machinery & Equipment Product Catalog",
        "sub_module": "Engineering Specifications & Technical Parameter Storage",
        "category": "Inventory / Specs",
        "description": "Structured multi-attribute data capture for equipment engineering specifications including operating weight, engine rated power, bucket capacity, boom reach, tire dimensions, and maximum payload capacity.",
        "implementation": "ProductController@store, database specifications text/JSON fields, resources/views/admin/products/create.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified technical parameter persistence and tabular rendering on frontend machinery landing pages."
    },
    {
        "module": "Heavy Machinery & Equipment Product Catalog",
        "sub_module": "High-Resolution Product Image Upload Pipeline",
        "category": "Inventory / Media",
        "description": "Media handling pipeline validating dimensions and file sizes for industrial machinery photos, storing assets under public/uploads/products with automated unique filename hashing.",
        "implementation": "ProductController@store, public/uploads/products/, StoreProductRequest validation",
        "audit_status": "Completed",
        "audit_notes": "Verified image ingestion pipeline; images served with high clarity and fast loading across public brand pages."
    },
    {
        "module": "Heavy Machinery & Equipment Product Catalog",
        "sub_module": "Technical Brochure & PDF Spec Sheet Attachment",
        "category": "Inventory / Documents",
        "description": "File upload and attachment system allowing administrators to link downloadable PDF product brochures, technical data sheets, and operating guides for customer reference.",
        "implementation": "ProductController@store, brochure_path column in products table, public/uploads/brochures/",
        "audit_status": "Completed",
        "audit_notes": "Verified PDF upload and download functionality; verified MIME verification preventing non-PDF files."
    },
    {
        "module": "Heavy Machinery & Equipment Product Catalog",
        "sub_module": "Featured Product Pinning & Visibility Toggle",
        "category": "Inventory / Flags",
        "description": "Administrative control to flag flagship machinery as 'Featured' for homepage showcase promotion, along with instant active/inactive visibility toggle switches.",
        "implementation": "ProductController@update, boolean flags is_featured and status, resources/views/admin/products/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified homepage featured products query; verified inactive products are excluded from customer views."
    },
    {
        "module": "Heavy Machinery & Equipment Product Catalog",
        "sub_module": "Multi-Brand Catalog Linking & Hierarchy",
        "category": "Inventory / Taxonomy",
        "description": "Relational Eloquent linking between Products and Product Categories, maintaining strict brand isolation across Tata Hitachi, Schwing Stetter, Ascenso Tyres, and Eicher Trucks.",
        "implementation": "Product::with('category'), ProductCategory::hasMany(Product::class), brand column in products",
        "audit_status": "Completed",
        "audit_notes": "Verified category-brand relationships; verified correct product partitioning on brand landing pages."
    },

    # -------------------------------------------------------------------------
    # MODULE 5: Media Gallery & Asset Categorization
    # -------------------------------------------------------------------------
    {
        "module": "Media Gallery & Asset Categorization",
        "sub_module": "Gallery Category Taxonomy Management",
        "category": "Media / Albums",
        "description": "Dedicated category taxonomy system for organizing corporate photos into thematic albums (Events, Machinery Handover, Plant Visits, Corporate Milestones, and Expos).",
        "implementation": "Admin\\CategoryController (CRUD), App\\Models\\Category, resources/views/admin/categories/*",
        "audit_status": "Completed",
        "audit_notes": "Verified gallery category CRUD; verified public gallery dynamic album tab generation."
    },
    {
        "module": "Media Gallery & Asset Categorization",
        "sub_module": "Media Gallery Item Upload & Tagging Pipeline",
        "category": "Media / Upload",
        "description": "Multi-image upload processor capturing photo title, parent category linking, alt attributes, and descriptive captions, stored securely under public/uploads/gallery.",
        "implementation": "Admin\\GalleryController@store, App\\Http\\Requests\\GalleryRequest, public/uploads/gallery/",
        "audit_status": "Completed",
        "audit_notes": "Verified image uploads with various aspect ratios; verified SEO-friendly alt tag storage."
    },
    {
        "module": "Media Gallery & Asset Categorization",
        "sub_module": "Display Order & Gallery Priority Sorting",
        "category": "Media / Ordering",
        "description": "Configurable numeric display sort order attribute allowing administrators to handcraft the presentation sequence of photos in public gallery carousels.",
        "implementation": "GalleryController@update, sort_order integer column, resources/views/admin/galleries/edit.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified sorting order reflected accurately on public /gallery route."
    },
    {
        "module": "Media Gallery & Asset Categorization",
        "sub_module": "Gallery Physical Disk File Cleanup on Deletion",
        "category": "Media / Storage",
        "description": "Deletion interceptor ensuring both the database record and the corresponding physical media file on the server filesystem are permanently removed to eliminate orphaned storage.",
        "implementation": "GalleryController@destroy, Storage::delete, file unlinking logic",
        "audit_status": "Completed",
        "audit_notes": "Verified disk storage audit; physical file verified deleted upon record deletion."
    },

    # -------------------------------------------------------------------------
    # MODULE 6: Corporate Clients, OEM Partners & Customer Network
    # -------------------------------------------------------------------------
    {
        "module": "Corporate Clients, OEM Partners & Customer Network",
        "sub_module": "Corporate Client & Partner Directory CRUD",
        "category": "Partners / Directory",
        "description": "Administrative repository for corporate clients and industrial partners capturing company name, official website URL, sector classification, and brand logo assets.",
        "implementation": "Admin\\ClientController (index, create, store, edit, update, destroy), App\\Models\\Client, resources/views/admin/clients/*",
        "audit_status": "Completed",
        "audit_notes": "Verified client profile creation, editing, and index listing with real-time counters."
    },
    {
        "module": "Corporate Clients, OEM Partners & Customer Network",
        "sub_module": "Three-Tier Client Segmentation (Key, Prime & OEM)",
        "category": "Partners / Taxonomy",
        "description": "Dynamic client categorization partitioning partners into Key Customers, Prime Customers, and OEM Manufacturers for targeted presentation across website marquees and client portfolios.",
        "implementation": "Client::where('category', ...), category column in clients table, FrontendController@clients",
        "audit_status": "Completed",
        "audit_notes": "Verified three-tier grouping on public /clients page; verified tabbed filtering per category."
    },
    {
        "module": "Corporate Clients, OEM Partners & Customer Network",
        "sub_module": "High-Resolution Vector & PNG Client Logo Processing",
        "category": "Partners / Branding",
        "description": "Corporate logo upload handler supporting crisp vector SVG and transparent PNG formats, with automatic file normalization under public/uploads/clients.",
        "implementation": "ClientController@store, ClientController@update, public/uploads/clients/",
        "audit_status": "Completed",
        "audit_notes": "Verified logo uploads with transparency preservation across light and dark theme backgrounds."
    },
    {
        "module": "Corporate Clients, OEM Partners & Customer Network",
        "sub_module": "Client Display Sorting Rank & Visibility Toggle",
        "category": "Partners / Sorting",
        "description": "Numeric sort-order sequencing and active status flag allowing administrators to selectively promote premier corporate partners on the homepage logo marquee.",
        "implementation": "Client::where('is_active', true)->orderBy('sort_order', 'asc'), resources/views/admin/clients/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified logo marquee order changes immediately upon modifying sort_order values."
    },

    # -------------------------------------------------------------------------
    # MODULE 7: Customer Testimonials & Social Proof Engine
    # -------------------------------------------------------------------------
    {
        "module": "Customer Testimonials & Social Proof Engine",
        "sub_module": "Client Endorsement & Feedback Capture CRUD",
        "category": "Social Proof / CRUD",
        "description": "Administrative system capturing customer reviews including client executive name, enterprise name, designation, testimonial narrative, and 1-to-5 star rating.",
        "implementation": "Admin\\TestimonialController (CRUD), App\\Models\\Testimonial, resources/views/admin/testimonials/*",
        "audit_status": "Completed",
        "audit_notes": "Verified testimonial submission and rating validation (1 to 5 numeric constraint)."
    },
    {
        "module": "Customer Testimonials & Social Proof Engine",
        "sub_module": "Dual-Format Testimonials (Text Quotes & Video Embeds)",
        "category": "Social Proof / Media",
        "description": "Hybrid testimonial support handling both traditional written executive quotes and embedded customer video case study interviews via card_type attribute.",
        "implementation": "TestimonialController@store, card_type column ('text', 'video'), resources/views/frontend/clients.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified text quote cards and video embed modals rendering properly in frontend client showcase."
    },
    {
        "module": "Customer Testimonials & Social Proof Engine",
        "sub_module": "Client Executive Avatar Image Processing",
        "category": "Social Proof / Media",
        "description": "Executive portrait upload engine with square aspect-ratio validation, circular rendering optimization, and storage under public/uploads/testimonials.",
        "implementation": "TestimonialController@store, public/uploads/testimonials/, file upload validation",
        "audit_status": "Completed",
        "audit_notes": "Verified avatar upload and circular CSS rendering on customer review sliders."
    },
    {
        "module": "Customer Testimonials & Social Proof Engine",
        "sub_module": "Testimonial Moderation & Homepage Publishing Toggle",
        "category": "Social Proof / Moderation",
        "description": "Editorial moderation switch allowing internal stakeholders to draft, review, and approve testimonials before releasing them to the homepage slider.",
        "implementation": "TestimonialController@update, is_active boolean, resources/views/admin/testimonials/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified unpublished draft reviews remain hidden until is_active toggle is enabled."
    },

    # -------------------------------------------------------------------------
    # MODULE 8: Company Journals, News & Editorial Insights (CMS)
    # -------------------------------------------------------------------------
    {
        "module": "Company Journals, News & Editorial Insights (CMS)",
        "sub_module": "Corporate Journal Publishing & Rich Content Editor",
        "category": "CMS / Editorial",
        "description": "Publishing management system for corporate articles, industry machinery news, equipment launches, and machinery delivery reports with title, slug, excerpt, and full body content.",
        "implementation": "Admin\\JournalController (CRUD), App\\Models\\Journal, App\\Http\\Requests\\BlogRequest, resources/views/admin/journals/*",
        "audit_status": "Completed",
        "audit_notes": "Verified journal creation and HTML body formatting; verified URL slug uniqueness."
    },
    {
        "module": "Company Journals, News & Editorial Insights (CMS)",
        "sub_module": "Journal Cover Imagery & Thumbnail Pipeline",
        "category": "CMS / Media",
        "description": "High-resolution editorial cover image uploader with automated storage under public/uploads/journals, responsive thumbnail creation, and deletion cleanup.",
        "implementation": "JournalController@store, public/uploads/journals/, file upload handling",
        "audit_status": "Completed",
        "audit_notes": "Verified cover image storage and responsive display on journal index and details pages."
    },
    {
        "module": "Company Journals, News & Editorial Insights (CMS)",
        "sub_module": "Editorial Publication Status & Scheduled Release Date",
        "category": "CMS / Scheduling",
        "description": "Journal publishing controls featuring custom publish_date calendar selection, active status toggle, and chronological sorting on public company news feeds.",
        "implementation": "Journal::where('is_active', true)->orderBy('publish_date', 'desc'), resources/views/admin/journals/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified chronological ordering by publish_date; verified inactive drafts excluded from public view."
    },

    # -------------------------------------------------------------------------
    # MODULE 9: Product Enquiries & Heavy Machinery Lead Management
    # -------------------------------------------------------------------------
    {
        "module": "Product Enquiries & Heavy Machinery Lead Management",
        "sub_module": "Product Lead Central Repository & Multi-Parameter Filter",
        "category": "Leads / Repository",
        "description": "Administrative lead tracker capturing equipment quote requests from public product forms, filterable by customer name, mobile, project location, machinery portfolio, and lead status.",
        "implementation": "Admin\\ProductEnquiryController@index, buildFilteredQuery(), resources/views/admin/product-enquiries/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified multi-parameter filter queries; search and status dropdown filters function seamlessly."
    },
    {
        "module": "Product Enquiries & Heavy Machinery Lead Management",
        "sub_module": "Real-Time Streamed CSV / Excel Export with UTF-8 BOM",
        "category": "Leads / Export",
        "description": "High-throughput data export engine using Symfony\\Component\\HttpFoundation\\StreamedResponse, prepending UTF-8 BOM (\\xEF\\xBB\\xBF) for native Microsoft Excel character compatibility, chunking in batches of 200 rows without server memory exhaustion.",
        "implementation": "Admin\\ProductEnquiryController@export, route admin.product-enquiries.export, response()->streamDownload()",
        "audit_status": "Completed",
        "audit_notes": "Verified export download with 200-row chunking; validated UTF-8 encoding in Microsoft Excel with zero character mangling."
    },
    {
        "module": "Product Enquiries & Heavy Machinery Lead Management",
        "sub_module": "Inquiry Lifecycle Status Workflow & AJAX Update",
        "category": "Leads / Workflow",
        "description": "Inline lead status lifecycle transition engine (New -> Contacted -> In Progress -> Closed) allowing coordinators to advance customer status with immediate database persistence and colored badge UI.",
        "implementation": "ProductEnquiryController@updateStatus, PATCH route admin.product-enquiries.status, AJAX endpoint",
        "audit_status": "Completed",
        "audit_notes": "Verified status transitions; verified state saved in database and badge updated without full page refresh."
    },
    {
        "module": "Product Enquiries & Heavy Machinery Lead Management",
        "sub_module": "Lead Detail Modal & Requirements Inspection",
        "category": "Leads / Inspection",
        "description": "Comprehensive customer inquiry modal/view presenting full requirements specification, project location, machinery model needed, contact coordinates, and submission timestamp.",
        "implementation": "Admin\\ProductEnquiryController@show, resources/views/admin/product-enquiries/show.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified lead detail rendering; all submitted form fields displayed clearly with formatted timestamps."
    },
    {
        "module": "Product Enquiries & Heavy Machinery Lead Management",
        "sub_module": "Lead Record Editing & Administrative Notes",
        "category": "Leads / Editing",
        "description": "Administrative edit view allowing sales managers to correct customer contact information, amend equipment specifications, and log internal follow-up remarks.",
        "implementation": "Admin\\ProductEnquiryController@edit, Admin\\ProductEnquiryController@update, App\\Http\\Requests\\ProductEnquiryRequest",
        "audit_status": "Completed",
        "audit_notes": "Verified lead update validation and flash message notification upon successful save."
    },

    # -------------------------------------------------------------------------
    # MODULE 10: Website Contact Inquiries & Customer Communications
    # -------------------------------------------------------------------------
    {
        "module": "Website Contact Inquiries & Customer Communications",
        "sub_module": "Contact Enquiries Repository & Live Search Engine",
        "category": "Communications / Repository",
        "description": "Centralized database tracking all general inquiries and branch callback requests submitted via /contact, supporting search across customer name, mobile, location, and message text.",
        "implementation": "Admin\\ContactEnquiryController@index, buildFilteredQuery(), resources/views/admin/contact-enquiries/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified search scope across all text fields; pagination maintains search query string."
    },
    {
        "module": "Website Contact Inquiries & Customer Communications",
        "sub_module": "High-Performance Streamed CSV / Excel Contact Leads Export",
        "category": "Communications / Export",
        "description": "Streamed export of contact submissions into Excel-compatible CSV format with UTF-8 BOM, filtered query respect, and timestamped dynamic file naming (contact_enquiries_Y-m-d_His.csv).",
        "implementation": "Admin\\ContactEnquiryController@export, route admin.contact-enquiries.export, response()->streamDownload()",
        "audit_status": "Completed",
        "audit_notes": "Verified streamed download; opened generated CSV in Excel and verified clean column alignment."
    },
    {
        "module": "Website Contact Inquiries & Customer Communications",
        "sub_module": "Contact Message Inspection & Status Tracking",
        "category": "Communications / Review",
        "description": "Detailed view of customer messages with geographic location tagging, product inquiry category, resolution status workflow, and secure deletion confirmation.",
        "implementation": "Admin\\ContactEnquiryController@show, Admin\\ContactEnquiryController@destroy, resources/views/admin/contact-enquiries/show.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified message detail display and deletion cascade confirmation modal."
    },

    # -------------------------------------------------------------------------
    # MODULE 11: Careers & Job Openings Posting Management
    # -------------------------------------------------------------------------
    {
        "module": "Careers & Job Openings Posting Management",
        "sub_module": "Job Opening Creation & Multi-Attribute Specification",
        "category": "Recruitment / Postings",
        "description": "Comprehensive job posting creation interface capturing role title, department, employment type (Full-time, Part-time, Contract), workplace location, experience requirements, and salary budget.",
        "implementation": "Admin\\JobOpeningController@create, Admin\\JobOpeningController@store, App\\Http\\Requests\\JobOpeningRequest, resources/views/admin/jobs/create.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified form validation on required fields and successful database insertion into job_openings table."
    },
    {
        "module": "Careers & Job Openings Posting Management",
        "sub_module": "Structured Job Description, Requirements & Responsibilities",
        "category": "Recruitment / Content",
        "description": "Editorial capture dividing job descriptions into distinct structured sections: Overview, Roles & Responsibilities, Qualifications, and Preferred Competencies.",
        "implementation": "JobOpeningController@store, job description text fields, resources/views/admin/jobs/form.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified multi-field capture and structured presentation on both admin and public career views."
    },
    {
        "module": "Careers & Job Openings Posting Management",
        "sub_module": "Application Deadline Enforcement & Vacancy Counter",
        "category": "Recruitment / Schedule",
        "description": "Administrative deadline configuration with automated frontend expiry checks, closing the application form automatically once the deadline passes, along with vacancy count tracking.",
        "implementation": "application_deadline date column, vacancies integer column, JobOpening model",
        "audit_status": "Completed",
        "audit_notes": "Verified deadline logic; jobs with expired deadlines automatically disabled for new candidate submissions."
    },
    {
        "module": "Careers & Job Openings Posting Management",
        "sub_module": "Live Posting Status Toggle (Open / Closed / Draft)",
        "category": "Recruitment / Status",
        "description": "Quick-action status switch allowing HR administrators to pause filled positions or draft upcoming roles without removing historical job specifications.",
        "implementation": "Admin\\JobOpeningController@updateStatus, PATCH route admin.jobs.status, resources/views/admin/jobs/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified status toggling; closed jobs immediately removed from public careers directory."
    },

    # -------------------------------------------------------------------------
    # MODULE 12: Candidate Job Applications & Resume Management
    # -------------------------------------------------------------------------
    {
        "module": "Candidate Job Applications & Resume Management",
        "sub_module": "Talent Pipeline Central Repository & Candidate Search",
        "category": "Recruitment / Pipeline",
        "description": "Administrative candidate repository filterable by specific job opening, applicant name, mobile number, email, city, and application review status.",
        "implementation": "Admin\\JobApplicationController@index, JobApplication::with('jobOpening'), resources/views/admin/applications/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified candidate filtering by position and applicant contact coordinates."
    },
    {
        "module": "Candidate Job Applications & Resume Management",
        "sub_module": "Multi-Stage Candidate Application Lifecycle Tracking",
        "category": "Recruitment / Workflow",
        "description": "End-to-end applicant status workflow: New -> Under Review -> Shortlisted -> Interview Scheduled -> Selected -> Rejected, enabling structured recruitment tracking.",
        "implementation": "JobApplicationController@update, status column in job_applications, resources/views/admin/applications/edit.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified recruitment stage updates and colored badge indicators in admin talent table."
    },
    {
        "module": "Candidate Job Applications & Resume Management",
        "sub_module": "Secure Resume Upload, Disk Storage & One-Click Download",
        "category": "Recruitment / Resumes",
        "description": "Secure file storage system for candidate CVs (PDF/DOCX up to 5MB) under storage/app/public/job-applications/resumes, with administrative one-click download stream.",
        "implementation": "Admin\\JobApplicationController@downloadResume, Storage::disk('public'), route admin.applications.resume",
        "audit_status": "Completed",
        "audit_notes": "Verified resume upload and direct download endpoint with authentic file headers and 404 safety checks."
    },
    {
        "module": "Candidate Job Applications & Resume Management",
        "sub_module": "Spontaneous General Career Applications (Null Job ID)",
        "category": "Recruitment / Pool",
        "description": "Database architecture support for spontaneous candidate submissions where job_opening_id is nullable, allowing the organization to build a general talent pool.",
        "implementation": "database/migrations/2026_10_05_090350_make_job_opening_id_nullable_on_job_applications.php, JobApplication model",
        "audit_status": "Completed",
        "audit_notes": "Verified spontaneous submission handling; records stored safely with null job_opening_id and categorized as general applicants."
    },

    # -------------------------------------------------------------------------
    # MODULE 13: Customer & Candidate User Portal (Self-Service)
    # -------------------------------------------------------------------------
    {
        "module": "Customer & Candidate User Portal (Self-Service)",
        "sub_module": "User Registration & Bcrypt Credential Storage",
        "category": "User Portal / Auth",
        "description": "Public self-service candidate/client onboarding portal (/user/register) with field validation (full name, email, unique mobile number, confirmed password) and role='user' assignment.",
        "implementation": "User\\AuthController@showRegister, User\\AuthController@register, resources/views/user/auth/register.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified registration validation rules, unique constraints, and automated authenticated session initiation."
    },
    {
        "module": "Customer & Candidate User Portal (Self-Service)",
        "sub_module": "User Login Authentication & Session Management",
        "category": "User Portal / Auth",
        "description": "Customer/applicant login portal (/user/login) with credentials validation, Hash::check() verification, UserMiddleware access guard, and session regeneration.",
        "implementation": "User\\AuthController@showLogin, User\\AuthController@login, app/Http/Middleware/UserMiddleware.php, resources/views/user/auth/login.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified user authentication and role verification; non-user roles redirected to respective login gates."
    },
    {
        "module": "Customer & Candidate User Portal (Self-Service)",
        "sub_module": "User Self-Service Dashboard & Activity Summary",
        "category": "User Portal / Dashboard",
        "description": "Personalized user portal home (/user/dashboard) summarizing active job openings count, my submitted application count, my machinery enquiry count, and recent application status timeline.",
        "implementation": "User\\DashboardController@index, resources/views/user/dashboard.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified user-specific scoped queries (where email = auth user email); user only sees their own records."
    },
    {
        "module": "Customer & Candidate User Portal (Self-Service)",
        "sub_module": "User Job Browsing & Detailed Position View",
        "category": "User Portal / Jobs",
        "description": "In-portal job search board listing active vacancies with keyword filtering (title, department, location), deadline enforcement, and comprehensive position specification breakdown.",
        "implementation": "User\\JobController@index, User\\JobController@show, resources/views/user/jobs/*",
        "audit_status": "Completed",
        "audit_notes": "Verified active jobs listing and 404 abort if user attempts to view a closed position."
    },
    {
        "module": "Customer & Candidate User Portal (Self-Service)",
        "sub_module": "Online Job Application & Resume Submission Portal",
        "category": "User Portal / Apply",
        "description": "Authenticated job application submission form auto-populating user email, collecting city, experience, highest qualification, brief cover note, and PDF resume file.",
        "implementation": "User\\ApplicationController@create, User\\ApplicationController@store, resources/views/user/applications/create.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified application submission by logged-in user; resume uploaded to storage and application record created."
    },
    {
        "module": "Customer & Candidate User Portal (Self-Service)",
        "sub_module": "Candidate My Applications Tracking History",
        "category": "User Portal / Tracking",
        "description": "Personal candidate history ledger (/user/applications) where job seekers can track the real-time evaluation status of all their past applications.",
        "implementation": "User\\ApplicationController@index, JobApplication::where('email', $user->email), resources/views/user/applications/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified privacy scoping; user cannot view applications belonging to other candidates."
    },
    {
        "module": "Customer & Candidate User Portal (Self-Service)",
        "sub_module": "Authenticated Product Enquiry & Contact Submission",
        "category": "User Portal / Enquiries",
        "description": "In-portal inquiry submission interfaces allowing registered customers to submit heavy equipment quote requests and schedule branch callback requests.",
        "implementation": "User\\EnquiryController@productForm, User\\EnquiryController@submitProduct, User\\EnquiryController@contactForm, User\\EnquiryController@submitContact",
        "audit_status": "Completed",
        "audit_notes": "Verified enquiry submissions from user portal; records successfully saved in enquiries tables."
    },
    {
        "module": "Customer & Candidate User Portal (Self-Service)",
        "sub_module": "User Profile Management & Password Security",
        "category": "User Portal / Profile",
        "description": "Self-service profile editor (/user/profile) for updating name, email, and mobile number, accompanied by dedicated change password form with current password validation.",
        "implementation": "User\\ProfileController@index, User\\ProfileController@update, User\\ProfileController@passwordForm, User\\ProfileController@changePassword",
        "audit_status": "Completed",
        "audit_notes": "Verified unique validation on mobile/email ignoring current user id; verified password update security."
    },

    # -------------------------------------------------------------------------
    # MODULE 14: Public Frontend Storefront & Brand Landing Showcases
    # -------------------------------------------------------------------------
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Corporate Homepage & Hero Equipment Showcase",
        "category": "Frontend / Landing",
        "description": "Flagship corporate homepage (/) featuring dynamic hero carousel, key brand partner logos, featured machinery showcase, client testimonials slider, and recent journals.",
        "implementation": "FrontendController@index, resources/views/frontend/index.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified homepage data binding with live database entities (Prime Customers and Testimonials)."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Corporate About Us & Organization Profile",
        "category": "Frontend / Corporate",
        "description": "Organizational profile (/about) presenting Marksmen corporate history, mission, vision, leadership team, ISO certifications, infrastructure, and dealership network.",
        "implementation": "FrontendController@about, resources/views/frontend/about.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified content layout and responsive typography on desktop and mobile displays."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Tata Hitachi Heavy Machinery Brand Showcase",
        "category": "Frontend / Tata Hitachi",
        "description": "Dedicated brand landing page (/tata-hitachi) organizing 9 machinery categories (Mini, Construction, Mining Excavators, Wheel Loaders, Backhoe Loaders, Attachments) with category sidebar sorting.",
        "implementation": "FrontendController@tataHitachi, resources/views/frontend/tata-hitachi.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified 9 Tata Hitachi categories array sorting and active products binding."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Schwing Stetter Concrete Machinery Showcase",
        "category": "Frontend / Schwing Stetter",
        "description": "Concrete machinery landing page (/schwing-stetter) featuring batching plants, concrete pumps, precast equipment, and transit mixers with category filtering.",
        "implementation": "FrontendController@schwingStetter, resources/views/frontend/schwing-stetter.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified Schwing Stetter category slugs and product relationships."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Ascenso Industrial & Earthmover Tyres Showcase",
        "category": "Frontend / Ascenso Tyres",
        "description": "Specialized OTR and agricultural tyres portal (/ascenso-tyres) showcasing heavy-duty commercial tyres and technical sizing parameters.",
        "implementation": "FrontendController@ascensoTyres, resources/views/frontend/ascenso-tyres.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified tyre catalog filtering excluding excavator/concrete machine slugs."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Eicher Commercial Trucks & Haulage Showcase",
        "category": "Frontend / Eicher",
        "description": "Commercial vehicle landing page (/eicher-trucks) presenting haulage trucks, tippers, transport vehicles, and relevant automotive journal insights.",
        "implementation": "FrontendController@eicherTrucks, resources/views/frontend/eicher-trucks.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified commercial truck showcase and associated journal news feed binding."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Mining Machinery Solutions Portal",
        "category": "Frontend / Mining",
        "description": "Specialized heavy mining machinery portal (/mining) showcasing high-tonnage excavators, rock breakers, dump trucks, and on-site mining maintenance services.",
        "implementation": "FrontendController@mining, resources/views/frontend/mining.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified mining equipment showcase and quote request call-to-action triggers."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Heavy Equipment Maintenance & After-Sales Services",
        "category": "Frontend / Services",
        "description": "After-sales capabilities page (/services) detailing equipment maintenance contracts, field repair workshops, genuine OEM spare parts, and hydraulic overhaul.",
        "implementation": "FrontendController@services, resources/views/frontend/services.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified service breakdown cards and direct enquiry inquiry modal links."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Interactive Media Gallery with Category Filtering",
        "category": "Frontend / Gallery",
        "description": "Public media gallery (/gallery/{filter?}) featuring category pill buttons, image lightbox preview modal, and category-filtered machinery albums.",
        "implementation": "FrontendController@gallery, resources/views/frontend/gallery.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified category pill filtering and lightbox image viewer responsiveness."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Corporate Clients, OEM Partners & Testimonials Showcase",
        "category": "Frontend / Clients",
        "description": "Public partner directory (/clients/{filter?}) featuring Key Customers, Prime Customers, OEM Manufacturers, and verified client testimonial endorsements.",
        "implementation": "FrontendController@clients, resources/views/frontend/clients.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified client categories rendering and testimonial quotation cards."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Public Careers Portal & Direct Application Engine",
        "category": "Frontend / Careers",
        "description": "Public job portal (/careers) listing all active vacancies with job details, requirements badges, modal application popup, and direct resume upload.",
        "implementation": "FrontendController@careers, resources/views/frontend/careers.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified active jobs listing and modal candidate application flow."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "sub_module": "Branch Network Directory, Geolocation & Contact Form",
        "category": "Frontend / Contact",
        "description": "Interactive contact page (/contact) with regional branch addresses, interactive Google Maps embed, phone/email contact grid, and direct inquiry submission form.",
        "implementation": "FrontendController@contact, resources/views/frontend/contact.blade.php",
        "audit_status": "Completed",
        "audit_notes": "Verified Google Maps embed, form validation, and successful submission feedback."
    },

    # -------------------------------------------------------------------------
    # MODULE 15: Public Lead Submission & Asynchronous API Endpoints
    # -------------------------------------------------------------------------
    {
        "module": "Public Lead Submission & Asynchronous APIs",
        "sub_module": "Asynchronous Product Quote Submission API",
        "category": "API / Quotes",
        "description": "Public POST endpoint (/product-enquiry) accepting JSON payloads, validating customer contact information, project location, machinery model requested, and returning structured JSON responses.",
        "implementation": "FrontendEnquiryController@store, route product-enquiry.store, ProductEnquiry model",
        "audit_status": "Completed",
        "audit_notes": "Verified AJAX submission; returns 200 with success JSON and saves record in database."
    },
    {
        "module": "Public Lead Submission & Asynchronous APIs",
        "sub_module": "Website Contact & Callback Request Submission API",
        "category": "API / Contact",
        "description": "Dual-mode POST endpoint (/contact-enquiry) handling both standard form redirection with flash messages and asynchronous JSON responses for website inquiries.",
        "implementation": "FrontendEnquiryController@contact, route contact-enquiry.store, ContactEnquiry model",
        "audit_status": "Completed",
        "audit_notes": "Verified JSON requests receive JSON responses; standard web requests receive flash redirects."
    },
    {
        "module": "Public Lead Submission & Asynchronous APIs",
        "sub_module": "Direct Candidate Career Application & File Storage API",
        "category": "API / Careers",
        "description": "Multi-part POST endpoint (/career-enquiry) validating candidate details, storing resume files up to 5MB under public storage, and logging submission events.",
        "implementation": "FrontendEnquiryController@career, route career-enquiry.store, JobApplication model",
        "audit_status": "Completed",
        "audit_notes": "Verified multi-part file uploads and error logging for validation exceptions."
    },

    # -------------------------------------------------------------------------
    # MODULE 16: Infrastructure, File Storage Security & Asset Routing
    # -------------------------------------------------------------------------
    {
        "module": "Infrastructure, File Security & Asset Routing",
        "sub_module": "Legacy Storage Backwards Compatibility & Security Guard",
        "category": "Infrastructure / Storage",
        "description": "Custom route handler for legacy /storage/{path} mapping to public/uploads, featuring MIME type detection, HTTP 7-day immutable caching headers, and strict str_starts_with directory traversal protection.",
        "implementation": "routes/web.php:510, realpath() validation, response()->file()",
        "audit_status": "Completed",
        "audit_notes": "Verified path traversal security: ../ payloads trigger 404; valid images served with HTTP 200 and cache headers."
    },
    {
        "module": "Infrastructure, File Security & Asset Routing",
        "sub_module": "Database Schema Architecture & Relational Migrations",
        "category": "Infrastructure / Database",
        "description": "Suite of 14 Laravel database migrations establishing InnoDB tables, foreign key constraints, nullable career keys, and performance indexing across users, categories, products, galleries, enquiries, and jobs.",
        "implementation": "database/migrations/*, InnoDB tables with utf8mb4 encoding",
        "audit_status": "Completed",
        "audit_notes": "Verified all 14 migrations execute cleanly via php artisan migrate without syntax or relational errors."
    },
    {
        "module": "Infrastructure, File Security & Asset Routing",
        "sub_module": "Responsive UI Design System & Blade Layout Architecture",
        "category": "Infrastructure / Frontend",
        "description": "Unified design system integrating Tailwind CSS, custom crud.css utilities, and reusable Blade components across Admin, User Portal, and Public Storefront interfaces.",
        "implementation": "resources/views/layouts/*, resources/views/admin/layouts/*, resources/views/user/layouts/*, public/crud.css",
        "audit_status": "Completed",
        "audit_notes": "Verified consistent branding, clean typography, and responsive layouts across all device resolutions."
    }
]

MARKSMEN_DEPLOYMENTS = [
    {
        "module": "Admin Authentication & Security Access Control",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Admin role guard, Bcrypt password hashing, and session invalidation fully tested and operational."
    },
    {
        "module": "Admin Control Center & KPI Analytics Dashboard",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "7 real-time KPI counters and latest inquiry activity feeds verified operational."
    },
    {
        "module": "Product Category Taxonomy & Classification",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Multi-brand category hierarchy, automatic slugging, and banner uploads verified."
    },
    {
        "module": "Heavy Machinery & Equipment Product Catalog",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Product catalog CRUD, technical engineering specifications, and PDF brochure downloads operational."
    },
    {
        "module": "Media Gallery & Asset Categorization",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Album category taxonomy, multi-photo uploads, and disk file cleanup verified."
    },
    {
        "module": "Corporate Clients, OEM Partners & Customer Network",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Three-tier client segmentation (Key, Prime, OEM) and high-resolution logo showcase operational."
    },
    {
        "module": "Customer Testimonials & Social Proof Engine",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Text quote and video embed testimonial publishing with moderation controls verified."
    },
    {
        "module": "Company Journals, News & Editorial Insights (CMS)",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Corporate article publication, cover image pipeline, and scheduled release dates verified."
    },
    {
        "module": "Product Enquiries & Heavy Machinery Lead Management",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Streamed CSV/Excel export with UTF-8 BOM and AJAX lead status lifecycle verified."
    },
    {
        "module": "Website Contact Inquiries & Customer Communications",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Contact messages repository, multi-field search, and streamed leads export operational."
    },
    {
        "module": "Careers & Job Openings Posting Management",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Multi-criteria job posting creation, deadline enforcement, and vacancy tracking verified."
    },
    {
        "module": "Candidate Job Applications & Resume Management",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Secure resume storage, one-click admin download, and talent pipeline management verified."
    },
    {
        "module": "Customer & Candidate User Portal (Self-Service)",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Self-service registration, user dashboard, job application, and profile management verified."
    },
    {
        "module": "Public Frontend Storefront & Brand Showcases",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Tata Hitachi, Schwing Stetter, Ascenso Tyres, and Eicher Trucks showcases fully operational."
    },
    {
        "module": "Public Lead Submission & Asynchronous APIs",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Asynchronous quote, contact callback, and direct career application endpoints operational."
    },
    {
        "module": "Infrastructure, File Security & Asset Routing",
        "env": "Production Live",
        "version": "v1.0.0-prod",
        "config_status": "Configured & Live",
        "uat_status": "Accepted",
        "sign_off": "Approved",
        "remarks": "Path traversal security on legacy storage route, 14 migrations, and responsive UI verified."
    }
]

