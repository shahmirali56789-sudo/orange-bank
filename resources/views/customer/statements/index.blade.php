@extends('layouts.dashboard')
@section('title', 'Statements')
@section('content')

<div class="panel" style="margin-bottom:24px;">
    <h3><i class="fas fa-filter" style="color:var(--orange);"></i> Filter Statements</h3>
    <form method="GET" action="{{ route('customer.statements.index') }}"
          style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;align-items:end;">
        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ref / Description"
                   style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Type</label>
            <select name="type" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
                <option value="">All Types</option>
                <option value="deposit" @if(request('type')=='deposit') selected @endif>Deposit</option>
                <option value="withdrawal" @if(request('type')=='withdrawal') selected @endif>Withdrawal</option>
                <option value="transfer_in" @if(request('type')=='transfer_in') selected @endif>Transfer In</option>
                <option value="transfer_out" @if(request('type')=='transfer_out') selected @endif>Transfer Out</option>
                <option value="bill_payment" @if(request('type')=='bill_payment') selected @endif>Bill Payment</option>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">From</label>
            <input type="date" name="from" value="{{ request('from') }}"
                   style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">To</label>
            <input type="date" name="to" value="{{ request('to') }}"
                   style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
        </div>
        <div style="grid-column:span 4;display:flex;gap:12px;margin-top:6px;">
            <button type="submit" class="btn btn-primary" style="padding:10px 24px;"><i class="fas fa-search"></i> Apply Filter</button>
            <a href="{{ route('customer.statements.index') }}" class="btn btn-outline" style="padding:10px 24px;">Reset</a>
            <button type="button" onclick="window.print()" class="btn btn-outline" style="padding:10px 24px;margin-left:auto;">
                <i class="fas fa-download"></i> Download / Print
            </button>
        </div>
    </form>
</div>

<!-- Summary -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:24px;">
    <div class="card-box">
        <div class="lbl">Total Money In</div>
        <div class="val" style="color:#10b981;">+ ${{ number_format($totalIn, 2) }}</div>
    </div>
    <div class="card-box">
        <div class="lbl">Total Money Out</div>
        <div class="val" style="color:#ef4444;">- ${{ number_format($totalOut, 2) }}</div>
    </div>
    <div class="card-box">
        <div class="lbl">Net Flow</div>
        <div class="val" style="color:var(--orange);">${{ number_format($totalIn - $totalOut, 2) }}</div>
    </div>
</div>

<!-- Table -->
<div class="panel">
    <h3><i class="fas fa-file-alt" style="color:var(--orange);"></i> Transaction Records ({{ count($transactions) }})</h3>
    @if(count($transactions) > 0)
        <table>
            <thead>
                <tr><th>Date</th><th>Reference</th><th>Type</th><th>Description</th><th>Amount</th><th>Balance After</th></tr>
            </thead>
            <tbody>
                @foreach($transactions as $t)
                    <tr>
                        <td>{{ $t->created_at->format('M d, Y H:i') }}</td>
                        <td><code>{{ $t->reference }}</code></td>
                        <td><span class="badge badge-blue">{{ str_replace('_',' ', $t->type) }}</span></td>
                        <td>{{ $t->description }}</td>
                        <td class="{{ in_array($t->type, ['deposit','transfer_in','interest']) ? 'amt-in' : 'amt-out' }}">
                            {{ in_array($t->type, ['deposit','transfer_in','interest']) ? '+' : '-' }} ${{ number_format($t->amount, 2) }}
                        </td>
                        <td>${{ number_format($t->balance_after, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align:center;color:var(--muted);padding:30px;">No transactions match your filter.</p>
    @endif
</div>

@endsection