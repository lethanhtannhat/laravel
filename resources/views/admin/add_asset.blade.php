@extends('layouts.app') {{-- or whatever layout you use --}}

@section('title', 'Add New Asset')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Asset</h4>
        </div>

        <div class="card-body">

            {{-- ✅ Success message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ⚠️ Error messages --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ✅ Add Asset Form --}}
            <form method="POST" action="{{ route('admin.assets.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="laptop_asset_id" class="form-label">Laptop Asset ID <span class="text-danger">*</span></label>
                    <input type="text" name="laptop_asset_id" id="laptop_asset_id"
                           class="form-control @error('laptop_asset_id') is-invalid @enderror"
                           value="{{ old('laptop_asset_id') }}" required>
                    @error('laptop_asset_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="mac_or_win" class="form-label">Mac or Win <span class="text-danger">*</span></label>
                    <select name="mac_or_win" id="mac_or_win" class="form-select @error('mac_or_win') is-invalid @enderror" required>
                        <option value="">Select Type</option>
                        <option value="Mac" {{ old('mac_or_win') == 'Mac' ? 'selected' : '' }}>Mac</option>
                        <option value="Win" {{ old('mac_or_win') == 'Win' ? 'selected' : '' }}>Win</option>
                    </select>
                    @error('mac_or_win')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="os" class="form-label">OS <span class="text-danger">*</span></label>
                    <input type="text" name="os" id="os"
                           class="form-control @error('os') is-invalid @enderror"
                           value="{{ old('os') }}" required>
                    @error('os')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="device_model" class="form-label">Device Model <span class="text-danger">*</span></label>
                    <input type="text" name="device_model" id="device_model"
                           class="form-control @error('device_model') is-invalid @enderror"
                           value="{{ old('device_model') }}" required>
                    @error('device_model')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="chip" class="form-label">Chip <span class="text-danger">*</span></label>
                    <input type="text" name="chip" id="chip"
                           class="form-control @error('chip') is-invalid @enderror"
                           value="{{ old('chip') }}" required>
                    @error('chip')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="memory" class="form-label">Memory<span class="text-danger">*</span></label>
                    <input type="text" name="memory" id="memory"
                           class="form-control @error('memory') is-invalid @enderror"
                           value="{{ old('memory') }}" required>
                    @error('memory')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="storage_gb" class="form-label">Storage<span class="text-danger">*</span></label>
                    <input type="text" name="storage_gb" id="storage_gb"
                           class="form-control @error('storage_gb') is-invalid @enderror"
                           value="{{ old('storage_gb') }}" required>
                    @error('storage_gb')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="SerialNumber" class="form-label">Serial Number<span class="text-danger">*</span></label>
                    <input type="text" name="SerialNumber" id="SerialNumber"
                           class="form-control @error('SerialNumber') is-invalid @enderror"
                           value="{{ old('SerialNumber') }}" required>
                    @error('SerialNumber')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                

                {{-- Add more fields here as needed (department, team, etc.) --}}

                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ url('/admin') }}" class="btn btn-secondary">← Back to Dashboard</a>
                    <button type="submit" class="btn btn-success px-4">Save Asset</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
