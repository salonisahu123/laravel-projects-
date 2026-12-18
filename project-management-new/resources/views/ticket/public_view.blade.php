<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #{{ $ticket->ticket_id }} - ACT T CONNECT Support Portal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --light-bg: #f8fafc;
            --border: #e2e8f0;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: #334155;
            padding-bottom: 60px;
        }
        .header-bar {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 16px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .ticket-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            margin-bottom: 24px;
        }
        .ticket-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: #ffffff;
            padding: 28px 32px;
        }
        .status-tracker {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin: 25px 0 10px;
        }
        .status-step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
        }
        .status-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #ffffff;
            color: #94a3b8;
            border: 2px solid #cbd5e1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            transition: all 0.3s;
        }
        .status-step.active .status-icon {
            background: #10b981;
            border-color: #10b981;
            color: #ffffff;
            box-shadow: 0 0 0 5px rgba(16, 185, 129, 0.2);
        }
        .status-step.current .status-icon {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 0 0 5px rgba(37, 99, 235, 0.25);
        }
        .status-label {
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
            color: #475569;
            text-transform: uppercase;
        }
        .chat-bubble {
            border-radius: 14px;
            padding: 16px 20px;
            margin-bottom: 16px;
            max-width: 85%;
            line-height: 1.5;
        }
        .chat-client {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            margin-left: auto;
            border-bottom-right-radius: 2px;
        }
        .chat-staff {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            margin-right: auto;
            border-bottom-left-radius: 2px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }
        .file-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,0,0,0.05);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            text-decoration: none;
            color: inherit;
            margin-top: 8px;
            font-weight: 500;
            transition: background 0.2s;
        }
        .file-pill:hover {
            background: rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <!-- Header bar -->
    <header class="header-bar mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('assets/images/icons/main-logo.jpeg') }}" alt="ACT T CONNECT Logo" height="34" onerror="this.src='{{ asset('assets/images/icons/icon.jpeg') }}'">
                <span class="fw-bold fs-5 text-dark">ACT T CONNECT Support Portal</span>
            </a>
            <a href="{{ url('/') }}#raise-ticket" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                <i class="ri-add-circle-line me-1"></i> Raise Another Ticket
            </a>
        </div>
    </header>

    <div class="container">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ri-checkbox-circle-fill me-2 fs-5 align-middle"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            
            <!-- Left: Ticket Details & Status -->
            <div class="col-lg-5">
                <div class="ticket-card">
                    <div class="ticket-header">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-white text-primary px-3 py-1 rounded-pill fw-bold">
                                #{{ $ticket->ticket_id }}
                            </span>
                            <span class="badge 
                                @if($ticket->priority=='high') bg-danger 
                                @elseif($ticket->priority=='average') bg-warning text-dark 
                                @else bg-info text-dark @endif rounded-pill px-3 py-1 text-uppercase">
                                {{ ucfirst($ticket->priority) }} Priority
                            </span>
                        </div>
                        <h4 class="fw-bold mb-1 text-white">{{ $ticket->subject }}</h4>
                        <small class="text-white-50">Project: <strong>{{ $ticket->project_name ?? ($ticket->project->project_name ?? 'General') }}</strong></small>
                    </div>

                    <div class="p-4">
                        <!-- Visual Lifecycle Tracker -->
                        <h6 class="fw-bold text-dark text-uppercase small mb-3">Live Progress Timeline</h6>
                        
                        @php
                            $status = $ticket->status;
                            $steps = ['pending' => 'Pending Review', 'assigned' => 'Assigned', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed'];
                            $order = ['pending', 'assigned', 'in_progress', 'resolved', 'closed'];
                            $currentIndex = array_search($status, $order);
                            if ($currentIndex === false) { $currentIndex = 0; }
                        @endphp

                        <div class="status-tracker mb-4">
                            @foreach($order as $idx => $st)
                                @php
                                    $isPassed = $idx < $currentIndex;
                                    $isCurrent = $idx === $currentIndex;
                                @endphp
                                <div class="status-step {{ $isPassed ? 'active' : ($isCurrent ? 'current' : '') }}">
                                    <div class="status-icon">
                                        @if($isPassed)
                                            <i class="ri-check-line"></i>
                                        @else
                                            {{ $idx + 1 }}
                                        @endif
                                    </div>
                                    <div class="status-label" style="font-size: 10px;">{{ $steps[$st] }}</div>
                                </div>
                            @endforeach
                        </div>

                        <hr class="my-4">

                        <!-- Information Table -->
                        <table class="table table-borderless small mb-0">
                            <tr>
                                <th class="text-muted fw-normal" style="width: 40%;">Client Name:</th>
                                <td class="fw-bold text-dark">{{ $ticket->client_name ?? $ticket->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Client Email:</th>
                                <td class="fw-bold text-dark">{{ $ticket->email }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Mobile No:</th>
                                <td class="fw-bold text-dark">{{ $ticket->mobile_no }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Assigned Engineer(s):</th>
                                <td class="fw-bold text-primary">
                                    @php $assignedGroup = $ticket->assigned_staff_members; @endphp
                                    @if($assignedGroup->isNotEmpty())
                                        {{ $assignedGroup->pluck('name')->implode(', ') }}
                                    @else
                                        {{ $ticket->staff->name ?? 'Reviewing & Assigning...' }}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Created On:</th>
                                <td class="fw-bold text-dark">{{ $ticket->created_at ? $ticket->created_at->format('d M Y, h:i A') : 'N/A' }}</td>
                            </tr>
                            @if($ticket->resolved_at)
                            <tr>
                                <th class="text-muted fw-normal">Resolved On:</th>
                                <td class="fw-bold text-success">{{ \Carbon\Carbon::parse($ticket->resolved_at)->format('d M Y, h:i A') }}</td>
                            </tr>
                            @endif
                        </table>

                        @if($ticket->file)
                            <div class="mt-4 p-3 bg-light rounded-3">
                                <small class="text-muted d-block fw-bold mb-1">Initial Attachment:</small>
                                <a href="{{ asset('uploads/tickets/' . $ticket->file) }}" target="_blank" class="file-pill">
                                    <i class="ri-attachment-line text-primary"></i>
                                    <span>Download Attachment</span>
                                    <i class="ri-download-2-line ms-1 text-muted"></i>
                                </a>
                            </div>
                        @endif

                    </div>
                </div>

                <!-- Support Guarantee Banner -->
                <div class="card border-0 shadow-sm p-3 rounded-4 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <i class="ri-shield-star-line text-primary fs-2"></i>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">ACT T CONNECT Tech Desk</h6>
                            <p class="text-muted small mb-0">Email: <a href="mailto:tech@acttconnect.com">tech@acttconnect.com</a></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Live Conversation & File Sharing Thread -->
            <div class="col-lg-7">
                <div class="ticket-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ri-chat-3-line text-primary fs-4"></i>
                            <h5 class="fw-bold mb-0 text-dark">Conversation &amp; Updates</h5>
                        </div>
                        <span class="badge bg-light text-muted border px-3 py-1">
                            {{ $feedbacks->count() }} Updates
                        </span>
                    </div>

                    <!-- Messages list -->
                    <div class="conversation-container mb-4" style="max-height: 480px; overflow-y: auto; padding-right: 5px;">
                        
                        <!-- Initial Description from Ticket -->
                        <div class="chat-bubble chat-client">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="small text-primary"><i class="ri-user-line me-1"></i> {{ $ticket->client_name ?? 'You (Client)' }}</strong>
                                <small class="text-muted" style="font-size: 11px;">{{ $ticket->created_at ? $ticket->created_at->format('h:i A, d M') : '' }}</small>
                            </div>
                            <div class="text-dark" style="white-space: pre-line;">{{ $ticket->description }}</div>
                            @if($ticket->file)
                                <a href="{{ asset('uploads/tickets/' . $ticket->file) }}" target="_blank" class="file-pill mt-2">
                                    <i class="ri-file-text-line text-primary"></i> Download {{ $ticket->file }}
                                </a>
                            @endif
                        </div>

                        <!-- Feedback responses -->
                        @foreach($feedbacks as $fb)
                            @if($fb->feedback !== $ticket->description)
                                @php
                                    $isClient = $fb->sender_type === 'client' || (empty($fb->auth_id) && empty($fb->sender_type));
                                @endphp
                                <div class="chat-bubble {{ $isClient ? 'chat-client' : 'chat-staff' }}">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong class="small {{ $isClient ? 'text-primary' : 'text-success' }}">
                                            @if($isClient)
                                                <i class="ri-user-line me-1"></i> {{ $fb->sender_name ?? 'Client' }}
                                            @else
                                                <i class="ri-customer-service-2-fill me-1"></i> {{ $fb->auth->name ?? ($fb->sender_name ?? 'ACT T CONNECT Technical Team') }}
                                            @endif
                                        </strong>
                                        <small class="text-muted" style="font-size: 11px;">{{ $fb->created_at->format('h:i A, d M') }}</small>
                                    </div>
                                    <div class="text-dark" style="white-space: pre-line;">{{ $fb->feedback }}</div>
                                    
                                    @if($fb->attachment)
                                        <a href="{{ asset('uploads/tickets/' . $fb->attachment) }}" target="_blank" class="file-pill mt-2">
                                            <i class="ri-attachment-line text-primary"></i> Attachment: {{ $fb->attachment }}
                                        </a>
                                    @endif
                                </div>
                            @endif
                        @endforeach

                    </div>

                    <!-- Reply Form for Client -->
                    <div class="reply-box pt-3 border-top">
                        <h6 class="fw-bold mb-3 text-dark">
                            <i class="ri-reply-line me-1 text-primary"></i> Revert / Reply to Technical Team
                        </h6>
                        <form action="{{ route('public.ticket.reply', $ticket->ticket_id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token ?? $ticket->access_token }}">

                            <div class="mb-3">
                                <textarea name="feedback" rows="3" class="form-control" placeholder="Type your message, questions, or clarification here..." required></textarea>
                            </div>

                            <div class="row align-items-center g-2">
                                <div class="col-md-7">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="ri-attachment-2"></i></span>
                                        <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.zip">
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 11px;">Supported formats: Screenshots, PDFs, logs, or documents (Max 10MB)</small>
                                </div>
                                <div class="col-md-5 text-end">
                                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                                        <i class="ri-send-plane-fill me-1"></i> Send Reply
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Clean Footer -->
    <footer class="text-center py-4 text-muted small border-top bg-white mt-5">
        <div class="container">
            &copy; {{ date('Y') }} <strong>ACT T CONNECT</strong> &bull; Technical Support &amp; Engineering Operations Desk &bull; <a href="mailto:tech@acttconnect.com" class="text-primary text-decoration-none">tech@acttconnect.com</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

