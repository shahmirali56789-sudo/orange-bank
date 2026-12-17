@extends('layouts.dashboard')
@section('title', 'Transfer History')
@section('content')
<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3><i class="fas fa-history" style="color:var(--orange-1);"></i> Transfer History</h3>
        <a href="{{ route('customer.transfers.create') }}" class="btn btn-primary" style="padding:10px 20px;">New Transfer</a>
    </div>
    @if($transfers->count() > 0)
        <table>
            <thead><tr><th>Ref</th><th>Receiver Account</th><th>Amount</th><th>Purpose</th><th>Date</th></tr></thead>
            <tbody>
                @foreach($transfers as $t)
                    <tr>
                        <td><code>{{ $t->reference }}</code></td>
                        <td>{{ $t->receiverAccount->account_number }}</td>
                        <td class="amt-out">- ${{ number_format($t->amount, 2) }}</td>
                        <td>{{ $t->purpose }}</td>
                        <td>{{ $t->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align:center;color:var(--muted);padding:20px;">No transfers yet.</p>
    @endif
</div>
@endsection