@extends('layouts.dashboard')
@section('content')
<div class="panel" style="max-width:600px;">
    <h3>Request Withdrawal</h3>
    <form method="POST" action="{{ route('customer.withdrawals.store') }}">
        @csrf
        <div style="margin-bottom:16px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Amount ($)</label>
            <input type="number" name="amount" step="0.01" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;" required>
            @error('amount') <span style="color:red;font-size:12px;">{{ $message }}</span> @enderror
        </div>
        <div style="margin-bottom:20px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Method</label>
            <select name="method" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">
                <option value="bank_transfer">Bank Transfer</option>
                <option value="atm">ATM</option>
                <option value="cash">Cash</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;">Submit Request</button>
    </form>
</div>
@endsection