@extends('layouts.admin')
@section('title', 'Withdrawals')
@section('page_title', 'Manage Withdrawals')

@section('content')
<div class="panel">
    <table>
        <thead>
            <tr>
                <th>Ref</th>
                <th>Customer</th>
                <th>Account</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($withdrawals as $w)
                <tr>
                    <td><code>{{ $w->reference }}</code></td>
                    <td>{{ $w->user->full_name }}</td>
                    <td>{{ $w->account->account_number }}</td>
                    <td style="font-weight:bold;">${{ number_format($w->amount, 2) }}</td>
                    <td>{{ ucfirst($w->method) }}</td>
                    <td>
                        <span class="badge badge-{{ $w->status == 'approved' ? 'green' : ($w->status == 'rejected' ? 'yellow' : 'blue') }}">
                            {{ ucfirst($w->status) }}
                        </span>
                    </td>
                    <td>{{ $w->created_at->format('M d, Y') }}</td>
                    <td>
                        @if($w->status == 'pending')
                            <form method="POST" action="{{ route('admin.withdrawals.approve', $w->id) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary" style="padding:6px 12px;font-size:12px;">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.withdrawals.reject', $w->id) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-outline" style="padding:6px 12px;font-size:12px;border-color:#ef4444;color:#ef4444;">Reject</button>
                            </form>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection