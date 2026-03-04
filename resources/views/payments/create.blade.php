@extends('layouts.app')

@section('title','Record Payment')
@section('page-heading','Record Payment')

@section('content')
    <div class="form-card">
        <form action="{{ route('payments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tenant</label>
                <select name="tenant_id" class="form-control" required>
                    <option value="">Select tenant</option>
                    @foreach(App\Models\Tenant::with('unit.property')->get() as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} — {{ $t->unit->property->name ?? '—' }} / {{ $t->unit->name ?? '—' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input name="amount" type="number" step="0.01" class="form-control" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Method</label>
                <input name="method" class="form-control" />
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-save">Record Payment</button>
                <a href="{{ route('payments.index') }}" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
@endsection
