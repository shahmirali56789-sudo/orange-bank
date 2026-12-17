@extends('layouts.dashboard')
@section('title', 'Bill Payments')
@section('content')
<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3><i class="fas fa-file-invoice" style="color:var(--orange);"></i> Bill Payment History</h3>
        <a href="{{ route('customer.bills.create') }}" class="btn btn-primary" style="padding:10px 20px;">Pay New Bill</a>
    </div>
    @if($bills->count() > 0)
        <table>
            <thead><tr><th>Date</th><th>Bill Type</th><th>Consumer No</th><th>Amount</th></tr></thead>
            <tbody>
                @foreach($bills as $bill)
                    <tr>
                        <td>{{ $bill->created_at->format('M d, Y') }}</td>
                        <td><span class="badge badge-blue">{{ ucfirst(str_replace('_', ' ', $bill->description)) }}</span></td>
                        <td>{{ explode('-', $bill->description)[2] ?? 'N/A' }}</td>
                        <td class="amt-out">- ${{ number_format($bill->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align:center;color:var(--muted);padding:20px;">No bill payments yet.</p>
    @endif
</div>
@endsection