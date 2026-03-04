@extends('layouts.admin')

@section('title', 'Edit Staff Account')

@section('content')
<div class="container-xxl">
    <div class="mb-4">
        <a href="{{ route('administration.users.index') }}" class="btn btn-link link-secondary ps-0">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
        <h4 class="mt-2">Modify Personnel: {{ $user->name }}</h4>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('administration.users.update', $user) }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Access Portal (Role)</label>
                                <select name="role" class="form-select" required>
                                    <option value="doctor" {{ old('role', $user->role) == 'doctor' ? 'selected' : '' }}>Medical Doctor</option>
                                    <option value="nurse" {{ old('role', $user->role) == 'nurse' ? 'selected' : '' }}>Nurse</option>
                                    <option value="pharmacy" {{ old('role', $user->role) == 'pharmacy' ? 'selected' : '' }}>Pharmacist</option>
                                    <option value="laboratory" {{ old('role', $user->role) == 'laboratory' ? 'selected' : '' }}>Lab Scientist</option>
                                    <option value="reception" {{ old('role', $user->role) == 'reception' ? 'selected' : '' }}>Receptionist</option>
                                    <option value="accounts" {{ old('role', $user->role) == 'accounts' ? 'selected' : '' }}>Accountant</option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                                </select>
                                @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Department</label>
                                <select name="department_id" class="form-select">
                                    <option value="">None / Corporate</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $user->department_id) == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12 mt-4">
                                <div class="alert alert-info py-2 small">
                                    <i class="bi bi-info-circle me-1"></i> Leave password fields blank to keep current password.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">New Password</label>
                                <input type="password" name="password" class="form-control">
                                @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-5">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
