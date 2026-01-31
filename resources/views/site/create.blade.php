@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Add New Site</h3>

    <form action="{{ route('site.store') }}" method="POST">
        @if ($errors->any())
    <div style="background:#fee; padding:10px; margin-bottom:10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color:red">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        @csrf
        <!-- Site Name -->
        <div class="mb-3">
            <label class="form-label">Site Name</label>
            <input type="text" name="site_name" class="form-control"
                   value="{{ old('name') }}" placeholder= "Enter site name">
            @error('site name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <!-- Location -->
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control"
                   value="{{ old('location') }}" placeholder= "Enter site location">
            @error('location') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description"
                                      class="form-control @error('description') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Optional description">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

        <button class="btn btn-success">Add Site</button>
        <a href="{{ route('site.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
