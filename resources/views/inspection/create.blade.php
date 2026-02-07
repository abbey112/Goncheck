@extends('layouts.app')

@section('content')

<div class="container">
    <h2 class="mb-4">Create Inspection</h2>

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

    <form action="{{ route('inspection.store') }}" method="POST">
        @csrf

            {{-- Inspection Date --}}
            <div class="mb-3">
                <label class="form-label">Inspection Date</label>
                <input 
                    type="date" 
                    name="inspection_date" 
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

          {{-- checklist result --}}
            <div class="mb-3">
                <label class="form-label">Checklist Result</label>
                <select name="checklist_result" class="form-control" required>
                    <option value="">-- Select Condition --</option>
                    <option value="good" {{ old('condition') == 'good' ? 'selected' : '' }}>Good</option>
                    <option value="fail" {{ old('condition') == 'fail' ? 'selected' : '' }}>Fail</option>
                    <option value="clean" {{ old('condition') == 'clean' ? 'selected' : '' }}>Clean</option>
                    <option value="dirty" {{ old('condition') == 'dirty' ? 'selected' : '' }}>Dirty</option>
                </select>
            </div>

            {{-- Remarks --}}
            <div class="mb-3">
                <label class="form-label">Remarks</label>
                <textarea 
                    name="remarks" 
                    class="form-control" 
                    rows="4"
                >{{ old('remarks') }}</textarea>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn btn-primary">
                Create Inspection
            </button>
            <a href="{{ route('inspection.index') }}" class="btn btn-secondary">
                Cancel
            </a>
    </form>
</div>
@endsection
