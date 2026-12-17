<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orange Bank - Support Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 16px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .btn-orange { background: #ff8c00; color: #fff; border: none; }
        .btn-orange:hover { background: #e67e00; color: #fff; }
        .badge-open { background: #0d6efd; }
        .badge-progress { background: #ffc107; color: #000; }
        .badge-closed { background: #198754; }
        .admin-reply-box { background: #e9ecef; padding: 15px; border-radius: 8px; border-left: 4px solid #ff8c00; margin-top: 10px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-headset"></i> Support Tickets</h2>
        <a href="{{ route('customer.tickets.create') }}" class="btn btn-orange"><i class="fas fa-plus"></i> Naya Ticket Banayein</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($tickets->count() > 0)
        <div class="row">
            @foreach($tickets as $ticket)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">{{ $ticket->subject }}</h5>
                                @if($ticket->status == 'open')
                                    <span class="badge badge-open">Open</span>
                                @elseif($ticket->status == 'in_progress')
                                    <span class="badge badge-progress">In Progress</span>
                                @else
                                    <span class="badge badge-closed">Closed</span>
                                @endif
                            </div>
                            <p class="text-muted small mb-2"><i class="far fa-clock"></i> {{ $ticket->created_at->format('d M, Y h:i A') }}</p>
                            <p class="card-text">{{ $ticket->message }}</p>
                            
                            @if($ticket->admin_reply)
                                <div class="admin-reply-box">
                                    <strong class="text-dark"><i class="fas fa-user-shield"></i> Admin Reply:</strong>
                                    <p class="mb-0 mt-1">{{ $ticket->admin_reply }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card p-5 text-center">
            <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">Koi ticket nahi mila</h4>
            <p class="text-muted">Agar aapko koi masla hai, toh upar button daba kar naya ticket banayein.</p>
        </div>
    @endif

    <div class="text-center mt-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none small">← Dashboard par wapas jayein</a>
    </div>
</div>
</body>
</html>