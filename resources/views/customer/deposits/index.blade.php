@extends('layouts.dashboard')
@section('content')
<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3>Deposit History</h3>
        <a href="{{ route('customer.deposits.create') }}" class="btn btn-primary" style="padding:10px 20px;">Request Deposit</a>
    </div>
    @if($deposits->count() > 0)
        <table>
            <thead><tr><th>Ref</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
                @foreach($deposits as $d)
                    <tr>
                        <td><code>{{ $d->reference }}</code></td>
                        <td>${{ number_format($d->amount, 2) }}</td>
                        <td>{{ ucfirst($d->method) }}</td>
                        <td><span class="badge badge-{{ $d->status == 'approved' ? 'green' : ($d->status == 'rejected' ? 'yellow' : 'blue') }}">{{ ucfirst($d->status) }}</span></td>
                        <td>{{ $d->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else <p style="text-align:center;color:var(--muted);">No deposits yet.</p> @endif
</div>
@endsection