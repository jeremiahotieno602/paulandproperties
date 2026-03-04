@extends('layouts.app')

@section('title','Units')
@section('page-heading','Units')

@section('content')
    <div class="d-flex justify-content-between mb-4">
        <h4>Units</h4>
        <a href="{{ route('units.create') }}" class="btn btn-add-property"><i class="bi bi-plus-lg"></i> Add Unit</a>
    </div>

    @if($units->count())
        <div class="row">
            @foreach($units as $unit)
                <div class="col-md-4 mb-3">
                    <div class="card-stats p-3">
                        <h5>{{ $unit->name ?? 'Unit '.$unit->id }}</h5>
                        <p class="mb-1">Property: {{ $unit->property->name ?? '—' }}</p>
                        <p class="mb-1">Status: {{ ucfirst($unit->status) }}</p>
                        <p class="mb-1">Rent: {{ $unit->rent ? '₱'.number_format($unit->rent,2) : '—' }}</p>
                        <div class="mt-2 d-flex gap-2">
                            <a href="{{ route('units.edit', $unit->id) }}" class="btn btn-sm btn-edit">Edit</a>
                            <form action="{{ route('units.destroy', $unit->id) }}" method="POST" onsubmit="return confirm('Delete unit?');">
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
            <h3>No Units</h3>
            <p>Add units under properties.</p>
        </div>
    @endif
@endsection
