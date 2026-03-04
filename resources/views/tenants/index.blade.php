@extends('layouts.app')

@section('title','Tenants')
@section('page-heading','Tenants')

@section('content')
    <div class="d-flex justify-content-between mb-4">
        <h4>Tenants</h4>
        <a href="{{ route('tenants.create') }}" class="btn btn-add-property"><i class="bi bi-plus-lg"></i> Add Tenant</a>
    </div>

    @if($tenants->count())
        <div class="list-group">
            @foreach($tenants as $tenant)
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $tenant->name }}</strong>
                            <div class="text-muted">Unit: {{ $tenant->unit->name ?? '—' }} • {{ $tenant->email }}</div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('tenants.edit', $tenant->id) }}" class="btn btn-sm btn-edit">Edit</a>
                            <form action="{{ route('tenants.destroy', $tenant->id) }}" method="POST" onsubmit="return confirm('Delete tenant?');">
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
            <h3>No Tenants</h3>
            <p>Add tenants to units.</p>
        </div>
    @endif
@endsection
