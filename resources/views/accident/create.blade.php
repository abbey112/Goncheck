@extends('layouts.app')

@section('content')

<div class="container">
    <h2 class="mb-4">Create Accident</h2>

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

    <form action="{{ route('accident.store') }}" method="POST">
        @csrf

            {{-- Accident Date --}}
            <div class="mb-3">
                <label class="form-label">Accident Date</label>
                <input 
                    type="date" 
                    name="accident_date" 
                    class="form-control"
                    value="{{ old('inspection_date') }}"
                    required
                >
            </div>

           {{-- Equipment --}}
            <div class="mb-3">
                <label class="form-label">Equipment</label>
                <select name="equipment_id" class="form-control" required>
                    <option value="">-- Select Equipment --</option>
                    @foreach ($equipments as $equipment)
                        <option 
                            value="{{ $equipment->id }}"
                            {{ old('equipment_id') == $equipment->id ? 'selected' : '' }}
                        >
                            {{ $equipment->name }} ({{ $equipment->serial_number }})
                        </option>
                    @endforeach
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

          {{--injury_level --}}
            <div class="mb-3">
                <label class="form-label">Injury Level</label>
                <select name="injury_level" class="form-control" required>
                    <option value="">-- Select Injury level --</option>
                    <option value="minor" {{ old('injury_level') == 'minor' ? 'selected' : '' }}>Minor</option>
                    <option value="major" {{ old('injury_leve;') == 'major' ? 'selected' : '' }}>Major</option>
                    <option value="fatal" {{ old('injury_level') == 'fatal' ? 'selected' : '' }}>Fatal</option>
                </select>
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea 
                    name="description" 
                    class="form-control" 
                    rows="4"
                >{{ old('description') }}</textarea>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn btn-primary">
                Create Accident
            </button>
            <a href="{{ route('accident.index') }}" class="btn btn-secondary">
                Cancel
            </a>
    </form>
</div>
@endsection
