@extends('layouts.staff')

@section('title', 'Ward Rounds')

@section('content')
<div class="container-xxl">
    <div class="mb-4">
        <a href="{{ route('nurse.portal.dashboard') }}" class="btn btn-link link-secondary ps-0">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
        <h4 class="mt-2">Inpatient Ward Rounds</h4>
        <p class="text-muted small">Monitor admitted patients across all wards and beds</p>
    </div>

    @foreach($wards as $ward)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">{{ $ward->name }}</h5>
                <span class="badge bg-secondary">{{ $ward->beds->count() }} Beds Total</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @forelse($ward->beds as $bed)
                        <div class="col-md-4">
                            <div class="border rounded p-3 {{ $bed->status === 'occupied' ? 'bg-danger-subtle' : 'bg-success-subtle' }}">
                                <div class="d-flex justify-content-between mb-2">
                                    <h6 class="mb-0 fw-bold">Bed: {{ $bed->bed_number }}</h6>
                                    <span class="badge {{ $bed->status === 'occupied' ? 'bg-danger' : 'bg-success' }}">
                                        {{ strtoupper($bed->status) }}
                                    </span>
                                </div>
                                
                                @if($bed->status === 'occupied' && $bed->visit)
                                    <p class="mb-1 fw-bold text-dark">{{ $bed->visit->patient->full_name }}</p>
                                    <p class="small text-muted mb-2">ID: {{ $bed->visit->patient->hospital_id }}</p>
                                    <div class="d-grid mt-2">
                                        <a href="{{ route('visits.show', $bed->visit) }}" class="btn btn-sm btn-light border">View Patient Case</a>
                                    </div>
                                @else
                                    <p class="text-muted small py-3 mb-0">Bed available for admission.</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted py-3">No beds configured for this ward.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @endforeach

    @if($wards->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body py-5 text-center">
                <i class="bi bi-door-closed display-4 text-muted"></i>
                <p class="mt-3 text-muted">No wards found in the system. Please configure wards in Administration.</p>
            </div>
        </div>
    @endif
</div>
@endsection
