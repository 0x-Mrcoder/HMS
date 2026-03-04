@extends('layouts.staff')

@section('title', 'Nursing Dashboard')

@section('content')
<div class="container-xxl">
    <!-- Header -->
    <div class="row align-items-center mb-4">
        <div class="col">
            <h4 class="mb-0">Nursing Dashboard</h4>
            <p class="text-muted small mb-0">Welcome back, {{ auth()->user()->name }}</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('nurse.portal.vitals') }}" class="btn btn-danger">
                <i class="bi bi-thermometer-half me-1"></i> Fast Vitals Capture
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-danger-soft text-danger p-3 rounded" style="background: rgba(220, 53, 69, 0.1);">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted small mb-1">Queue / Waiting</h6>
                            <h3 class="mb-0">{{ $stats['total_in_queue'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-info-soft text-info p-3 rounded" style="background: rgba(13, 202, 240, 0.1);">
                            <i class="bi bi-hospital fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted small mb-1">Occupied Beds</h6>
                            <h3 class="mb-0">{{ $stats['occupied_beds'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-success-soft text-success p-3 rounded" style="background: rgba(25, 135, 84, 0.1);">
                            <i class="bi bi-journal-check fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted small mb-1">Nursing Notes</h6>
                            <h3 class="mb-0">{{ $stats['recent_notes'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Active Queue -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">OPD / Consulting Queue</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Patient</th>
                                <th>Department</th>
                                <th>Reason</th>
                                <th>Vitals</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activeVisits as $visit)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold">{{ $visit->patient->full_name }}</div>
                                        <div class="text-muted small">{{ $visit->patient->hospital_id }}</div>
                                    </td>
                                    <td>{{ $visit->department->name }}</td>
                                    <td><span class="text-muted small">{{ Str::limit($visit->reason_for_visit, 30) }}</span></td>
                                    <td>
                                        @if($visit->vitals)
                                            <span class="badge bg-success-soft text-success border border-success px-2" style="background: rgba(25, 135, 84, 0.1);">Captured</span>
                                        @else
                                            <span class="badge bg-danger-soft text-danger border border-danger px-2" style="background: rgba(220, 53, 69, 0.1);">Missing</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('nurse.portal.vitals', ['visit_id' => $visit->id]) }}" class="btn btn-sm btn-outline-danger">
                                            Capture Vitals
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">No active visits in queue.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($activeVisits->hasPages())
                    <div class="card-footer bg-white border-top-0">
                        {{ $activeVisits->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Quick Navigation</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('nurse.portal.ward-round') }}" class="btn btn-outline-primary text-start">
                            <i class="bi bi-door-open me-2"></i> Inpatient Ward Round
                        </a>
                        <a href="{{ route('nursing.notes.index') }}" class="btn btn-outline-primary text-start">
                            <i class="bi bi-file-earmark-medical me-2"></i> All Nursing Notes
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Emergency?</h6>
                    <p class="small opacity-75 mb-3">If this is a critical emergency, please alert the MO on duty immediately and prioritize vitals recording.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
