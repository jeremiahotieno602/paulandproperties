@extends('layouts.app')

@section('title','Add Unit')
@section('page-heading','Add Unit')

@section('content')
    <div class="form-card">
        <form action="{{ route('units.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Property</label>
                <select name="property_id" class="form-control" required>
                    <option value="">Select property</option>
                    @foreach(App\Models\Property::all() as $prop)
                        <option value="{{ $prop->id }}">{{ $prop->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Unit Name / Number</label>
                <input name="name" class="form-control" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Rent</label>
                <input name="rent" type="number" step="0.01" class="form-control" />
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-save">Save Unit</button>
                <a href="{{ route('units.index') }}" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
@endsection
