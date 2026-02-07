@extends('layouts.app')

@section('content')

<div class="container">
    <h2 class="mb-4">Create Equipment</h2>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('equipment.store') }}" method="POST">
        @csrf

        {{-- Equipment Name --}}
        <div class="mb-3">
            <label class="form-label">Equipment Name</label>
            <input 
                type="text" 
                name="name" 
                class="form-control" 
                value="{{ old('name') }}"
                required
            >
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-control" required>
                <option value="">-- Select Category --</option>
                <option value="heavy" {{ old('category') == 'heavy' ? 'selected' : '' }}>Heavy</option>
                <option value="light" {{ old('category') == 'light' ? 'selected' : '' }}>Light</option>
                <option value="vehicle" {{ old('category') == 'vehicle' ? 'selected' : '' }}>Vehicle</option>
            </select>
        </div>

        {{-- Serial Number --}}
        <div class="mb-3">
            <label class="form-label">Serial Number</label>
            <input 
                type="text" 
                name="serial_number" 
                class="form-control"
                value="{{ old('serial_number') }}"
                required
            >
        </div>

        {{-- Condition --}}
        <div class="mb-3">
            <label class="form-label">Condition</label>
            <select name="conditions" class="form-control" required>
                <option value="">-- Select Condition --</option>
                <option value="good" {{ old('condition') == 'good' ? 'selected' : '' }}>Good</option>
                <option value="fair" {{ old('condition') == 'fair' ? 'selected' : '' }}>Fair</option>
                <option value="bad" {{ old('condition') == 'bad' ? 'selected' : '' }}>Bad</option>
            </select>
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="">-- Select Status --</option>
                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="under_maintenance" {{ old('status') == 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                <option value="faulty" {{ old('status') == 'faulty' ? 'selected' : '' }}>Faulty</option>
            </select>
        </div>

        {{-- Site --}}
        <div class="mb-3">
            <label class="form-label">Site</label>
            <select name="site_id" class="form-control" required>
                <option value="">-- Select Site --</option>
                @foreach ($sites as $site)
                    <option 
                        value="{{ $site->id }}"
                        {{ old('site_id') == $site->id ? 'selected' : '' }}
                    >
                        {{ $site->site_name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary">
            Create Equipment
        </button>
        <a href="{{ route('equipment.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>
@endsection
