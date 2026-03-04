@extends('layouts.staff')

@section('title', 'Vitals Recording')

@section('content')
<div class="container-xxl">
    <div class="mb-4">
        <a href="{{ route('nurse.portal.dashboard') }}" class="btn btn-link link-secondary ps-0">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
        <h4 class="mt-2 text-danger">Capture Patient Vitals</h4>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('nurse.portal.vitals.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Select Visit / Patient</label>
                            <select name="visit_id" class="form-select form-select-lg" required>
                                <option value="" disabled selected>Choose a patient from queue...</option>
                                @foreach($visits as $visit)
                                    <option value="{{ $visit->id }}" {{ (request('visit_id') == $visit->id) ? 'selected' : '' }}>
                                        {{ $visit->patient->full_name }} ({{ $visit->patient->hospital_id }}) - {{ $visit->department->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('visit_id')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Temperature (°C)</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" name="temperature" class="form-control" required placeholder="36.5">
                                    <span class="input-group-text">°C</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Blood Pressure (mmHg)</label>
                                <input type="text" name="blood_pressure" class="form-control" required placeholder="120/80">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Pulse Rate (bpm)</label>
                                <div class="input-group">
                                    <input type="number" name="pulse_rate" class="form-control" required placeholder="72">
                                    <span class="input-group-text">bpm</span>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Respiratory Rate</label>
                                <input type="number" name="respiratory_rate" class="form-control" placeholder="18">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Weight (kg)</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" name="weight" class="form-control" placeholder="70">
                                    <span class="input-group-text">kg</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">SpO2 (%)</label>
                                <div class="input-group">
                                    <input type="number" name="spo2" class="form-control" placeholder="98">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-danger btn-lg px-5">Submit Vitals & Notify Doctor</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 bg-warning-subtle text-warning-emphasis">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-1"></i> Medical Ranges</h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2"><strong>Temp:</strong> 36.1 - 37.2 °C</li>
                        <li class="mb-2"><strong>BP:</strong> 120/80 mmHg</li>
                        <li class="mb-2"><strong>Pulse:</strong> 60 - 100 bpm</li>
                        <li><strong>SpO2:</strong> 95 - 100%</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
