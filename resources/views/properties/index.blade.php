@extends('layouts.app')

@section('title','Dashboard')
@section('page-heading','Property Dashboard')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card-stats">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ $properties->count() }}</h3>
                        <p>Total Properties</p>
                    </div>
                    <div class="icon"><i class="bi bi-houses"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stats">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ $unitsCount ?? 0 }}</h3>
                        <p>Total Units</p>
                    </div>
                    <div class="icon"><i class="bi bi-door-closed"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stats">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>{{ $tenantsCount ?? 0 }}</h3>
                        <p>Total Tenants</p>
                    </div>
                    <div class="icon"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 text-end">
            <div class="card-stats">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>₱{{ number_format($paymentsTotal ?? 0,2) }}</h3>
                        <p>Total Payments</p>
                    </div>
                    <div class="icon"><i class="bi bi-cash-stack"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <h4>Properties</h4>
        <a href="{{ route('properties.create') }}" class="btn btn-add-property">
            <i class="bi bi-plus-lg"></i> Add New Property
        </a>
    </div>

    @if($properties->count() > 0)
        <div class="properties-grid">
            @foreach($properties as $property)
                <div class="property-card">
                    <div class="property-card-header">
                        <h5 class="property-card-title">{{ $property->name }}</h5>
                    </div>
                    <div class="property-card-body">
                        <div class="property-info">
                            <i class="bi bi-geo-alt"></i>
                            <div class="property-info-text">
                                <div class="property-info-label">Location</div>
                                <div class="property-info-value">{{ $property->location }}</div>
                            </div>

                        <div class="property-info">
                            <i class="bi bi-door-closed"></i>
                            <div class="property-info-text">
                                <div class="property-info-label">Total Units</div>
                                <div class="property-info-value">{{ $property->total_units }} Units</div>
                            </div>
                        </div>

                        <div class="property-info">
                            <i class="bi bi-person"></i>
                            <div class="property-info-text">
                                <div class="property-info-label">Caretaker</div>
                                <div class="property-info-value">{{ $property->caretaker ?? 'Not Assigned' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="property-card-footer">
                        <a href="{{ route('properties.edit', $property->id) }}" class="btn-edit">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('properties.destroy', $property->id) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Are you sure you want to delete this property?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete w-100">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h3>No Properties Yet</h3>
            <p>Start building your real estate portfolio by adding your first property.</p>
            <a href="{{ route('properties.create') }}" class="btn btn-add-property">
                <i class="bi bi-plus-lg"></i> Add First Property
            </a>
        </div>
    @endif
@endsection
