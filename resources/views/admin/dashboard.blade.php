@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Overview')

@section('content')
<div class="cards-grid">
    <div class="card-box">
        <div class="lbl">Total Customers</div>
        <div class="val">{{ $stats['total_users'] }}</div>
    </div>
    <div class="card-box">
        <div class="lbl">Pending Deposits</div>
        <div class="val" style="color:var(--orange);">{{ $stats['pending_deposits'] }}</div>
    </div>
    <div class="card-box">
        <div class="lbl">Pending Withdrawals</div>
        <div class="val" style="color:#ef4444;">{{ $stats['pending_withdrawals'] }}</div>
    </div>
    <div class="card-box">
        <div class="lbl">System Balance</div>
        <div class="val">$ {{ number_format($stats['total_balance'], 2) }}</div>
    </div>
</div>

<div class="panel" style="margin-top:24px;">
    <h3>Quick Actions</h3>
    <p style="color:var(--muted);">Go to Deposits or Withdrawals section to approve pending requests.</p>
    <div style="display:flex;gap:10px;margin-top:15px;">
        <a href="{{ route('admin.deposits.index') }}" class="btn btn-primary">View Deposits</a>
        <a href="{{ route('admin.withdrawals.index') }}" class="btn btn-outline">View Withdrawals</a>
    </div>
</div>
@endsection