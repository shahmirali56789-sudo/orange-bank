<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orange Bank - Create Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 16px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .btn-orange { background: #ff8c00; color: #fff; border: none; }
        .btn-orange:hover { background: #e67e00; color: #fff; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark text-center py-3">
                    <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Naya Support Ticket Banayein</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('customer.tickets.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Subject (Unwan)</label>
                            <input type="text" name="subject" class="form-control" placeholder="e.g., Transfer fail ho gaya" required>
                            @error('subject') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Message (Apna masla tafseel se batayein)</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Apna masla yahan likhein..." required></textarea>
                            @error('message') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn btn-orange w-100 fw-bold py-2">
                            <i class="fas fa-paper-plane"></i> Ticket Submit Karein
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('customer.tickets.index') }}" class="text-decoration-none small">← Wapas Tickets List par jayein</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>