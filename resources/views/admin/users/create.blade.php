@extends('layouts.admin')

@section('title', 'Create Staff Account')

@section('content')
<div class="container-xxl">
    <div class="mb-4">
        <a href="{{ route('administration.users.index') }}" class="btn btn-link link-secondary ps-0">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
        <h4 class="mt-2">Add New Personnel</h4>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('administration.users.store') }}">
                        @csrf
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Dr. John Smith">
                                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="staff@hospital.com">
                                @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Access Portal (Role)</label>
                                <select name="role" class="form-select" required>
                                    <option value="" disabled selected>Select Role...</option>
                                    <option value="doctor" {{ old('role') == 'doctor' ? 'selected' : '' }}>Medical Doctor</option>
                                    <option value="nurse" {{ old('role') == 'nurse' ? 'selected' : '' }}>Nurse</option>
                                    <option value="pharmacy" {{ old('role') == 'pharmacy' ? 'selected' : '' }}>Pharmacist</option>
                                    <option value="laboratory" {{ old('role') == 'laboratory' ? 'selected' : '' }}>Lab Scientist</option>
                                    <option value="reception" {{ old('role') == 'reception' ? 'selected' : '' }}>Receptionist</option>
                                    <option value="accounts" {{ old('role') == 'accounts' ? 'selected' : '' }}>Accountant</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                                </select>
                                @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Department (Optional)</label>
                                <select name="department_id" class="form-select">
                                    <option value="">None / Corporate</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Default Password</label>
                                <input type="password" name="password" class="form-control" required>
                                @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light px-4">Reset</button>
                            <button type="submit" class="btn btn-primary px-5">Generate Account</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card bg-light border-0">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2"></i> Role Permissions</h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2"><strong>Doctors:</strong> Access to patient clinical records, prescriptions, and lab orders.</li>
                        <li class="mb-2"><strong>Nurses:</strong> Vitals recording, ward management, and medication administration.</li>
                        <li class="mb-2"><strong>Pharmacy:</strong> Inventory and dispensing logic.</li>
                        <li><strong>Accounts:</strong> Financial records, invoicing, and wallet management.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
