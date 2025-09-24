<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Company</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4>Create Company</h4>
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ url('/companies/update/'.$companies->id) }}" method="POST">
                @csrf
           

                <div class="mb-3">
                    <label for="companyname" class="form-label">Company Name</label>
                    <input type="text" class="form-control @error('companyname') is-invalid @enderror"
                           id="companyname" name="companyname"  value="{{$companies->companyname}}">
                    @error('companyname')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    
                    <input type="hidden" class="form-control @error('user_id') is-invalid @enderror"
                           id="user_id" name="user_id" value="{{$companies->user_id}}">
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control @error('address') is-invalid @enderror"
                              id="address" name="address" rows="3">{{$companies->address}}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="industry" class="form-label">Industry</label>
                    <select class="form-select @error('industry') is-invalid @enderror"
            id="industry" name="industry">
        <option value="">-- Select Industry --</option>
        <option value="IT" {{ old('industry', $companies->industry ?? '') == 'IT' ? 'selected' : '' }}>Information Technology</option>
        <option value="Finance" {{ old('industry', $companies->industry ?? '') == 'Finance' ? 'selected' : '' }}>Finance</option>
        <option value="Manufacturing" {{ old('industry', $companies->industry ?? '') == 'Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
        <option value="Healthcare" {{ old('industry', $companies->industry ?? '') == 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
        <option value="Education" {{ old('industry', $companies->industry ?? '') == 'Education' ? 'selected' : '' }}>Education</option>
        <option value="Other" {{ old('industry', $companies->industry ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
    </select>
                    @error('industry')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Company Status</label>
                    <select class="form-select @error('status') is-invalid @enderror"
            id="status" name="status">
        <option value="">-- Select Industry --</option>
        <option value="active" {{ old('status', $companies->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
        <option value="inactive" {{ old('status', $companies->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
       
    </select>
                    @error('industry')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Save</button>
            </form>
        </div>
    </div>
</div>
</x-app-layout>
</body>
</html>
