@extends('layouts.app')

@section('title','Payments')
@section('page-heading','Payments')

@section('content')
    <div class="d-flex justify-content-between mb-4">
        <h4>Payments</h4>
        <a href="{{ route('payments.create') }}" class="btn btn-add-property"><i class="bi bi-plus-lg"></i> Record Payment</a>
    </div>

    @if($payments->count())
        <div class="list-group">
            @foreach($payments as $p)
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>₱{{ number_format($p->amount,2) }}</strong>
                            <div class="text-muted">Tenant: {{ $p->tenant->name ?? '—' }} • {{ $p->paid_at ? $p->paid_at->format('Y-m-d') : '—' }}</div>
                        </div>
                        <div class="d-flex gap-2">
                            <form action="{{ route('payments.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Delete payment?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-delete" type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h3>No Payments</h3>
            <p>Record payments received from tenants.</p>
        </div>
    @endif
@endsection
