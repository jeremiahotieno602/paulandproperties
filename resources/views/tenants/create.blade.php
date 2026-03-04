@extends('layouts.app')

@section('title','Add Tenant')
@section('page-heading','Add Tenant')

@section('content')
    <div class="form-card">
        <form action="{{ route('tenants.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Unit</label>
                <select name="unit_id" class="form-control" required>
                    <option value="">Select unit</option>
                    @foreach(App\Models\Unit::with('property')->get() as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->property->name ?? '—' }} - {{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tenant Name</label>
                <input name="name" class="form-control" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" />
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-save">Save Tenant</button>
                <a href="{{ route('tenants.index') }}" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
@endsection
