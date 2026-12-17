@extends('layouts.admin')
@section('title', 'Deposits')
@section('page_title', 'Manage Deposits')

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
            @foreach($deposits as $d)
                <tr>
                    <td><code>{{ $d->reference }}</code></td>
                    <td>{{ $d->user->full_name }}</td>
                    <td>{{ $d->account->account_number }}</td>
                    <td style="font-weight:bold;">${{ number_format($d->amount, 2) }}</td>
                    <td>{{ ucfirst($d->method) }}</td>
                    <td>
                        <span class="badge badge-{{ $d->status == 'approved' ? 'green' : ($d->status == 'rejected' ? 'yellow' : 'blue') }}">
                            {{ ucfirst($d->status) }}
                        </span>
                    </td>
                    <td>{{ $d->created_at->format('M d, Y') }}</td>
                    <td>
                        @if($d->status == 'pending')
                            <form method="POST" action="{{ route('admin.deposits.approve', $d->id) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary" style="padding:6px 12px;font-size:12px;">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.deposits.reject', $d->id) }}" style="display:inline;">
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