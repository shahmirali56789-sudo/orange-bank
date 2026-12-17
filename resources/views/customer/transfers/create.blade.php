@extends('layouts.dashboard')
@section('title', 'Send Money')
@section('content')
<div class="panel" style="max-width:600px;">
    <h3><i class="fas fa-paper-plane" style="color:var(--orange-1);"></i> Send Money</h3>
    <form method="POST" action="{{ route('customer.transfers.store') }}">
        @csrf
        <div style="margin-bottom:16px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Receiver Account Number (14 digits)</label>
            <input type="text" name="receiver_account" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;" maxlength="14" required>
            @error('receiver_account') <span style="color:red;font-size:12px;">{{ $message }}</span> @enderror
        </div>
        <div style="margin-bottom:16px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Amount ($)</label>
            <input type="number" name="amount" step="0.01" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;" required>
            @error('amount') <span style="color:red;font-size:12px;">{{ $message }}</span> @enderror
        </div>
        <div style="margin-bottom:20px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Purpose (Optional)</label>
            <input type="text" name="purpose" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;">Send Money</button>
    </form>
</div>
@endsection