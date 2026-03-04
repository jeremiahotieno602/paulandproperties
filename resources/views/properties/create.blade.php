@extends('layouts.app')

@section('title','Add Property')
@section('page-heading','Add New Property')

@section('content')
    <div class="form-container">
        <div class="form-card">
            <div class="form-header">
                <h1><i class="bi bi-plus-circle"></i> Add New Property</h1>
                <p>Fill in the property details below</p>
            </div>

            <form action="{{ route('properties.store') }}" method="POST" id="propertyForm">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="bi bi-house-door"></i> Property Name
                    </label>
                    <input type="text" id="name" class="form-control" name="name"
                           placeholder="Enter property name" required>
                </div>

                <div class="form-group">
                    <label for="location" class="form-label">
                        <i class="bi bi-geo-alt"></i> Location
                    </label>
                    <input type="text" id="location" class="form-control" name="location"
                           placeholder="Enter property location" required>
                </div>

                <div class="form-group">
                    <label for="total_units" class="form-label">
                        <i class="bi bi-door-closed"></i> Total Units
                    </label>
                    <input type="number" id="total_units" class="form-control" name="total_units"
                           placeholder="Number of units" min="1" required>
                </div>

                <div class="form-group">
                    <label for="caretaker" class="form-label">
                        <i class="bi bi-person"></i> Caretaker Name
                    </label>
                    <input type="text" id="caretaker" class="form-control" name="caretaker"
                           placeholder="Enter caretaker name (optional)">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-lg"></i> Save Property
                    </button>
                    <a href="{{ route('properties.index') }}" class="btn-cancel">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
