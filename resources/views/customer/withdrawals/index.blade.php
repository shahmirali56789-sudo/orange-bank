@extends('layouts.dashboard')
@section('content')
<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3>Withdrawal History</h3>
        <a href="{{ route('customer.withdrawals.create') }}" class="btn btn-primary" style="padding:10px 20px;">Request Withdrawal</a>
    </div>
    @if($withdrawals->count() > 0)
        <table>
            <thead><tr><th>Ref</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
                @foreach($withdrawals as $w)
                    <tr>
                        <td><code>{{ $w->reference }}</code></td>
                        <td>${{ number_format($w->amount, 2) }}</td>
                        <td>{{ ucfirst($w->method) }}</td>
                        <td><span class="badge badge-{{ $w->status == 'approved' ? 'green' : ($w->status == 'rejected' ? 'yellow' : 'blue') }}">{{ ucfirst($w->status) }}</span></td>
                        <td>{{ $w->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else <p style="text-align:center;color:var(--muted);">No withdrawals yet.</p> @endif
</div>
@endsection