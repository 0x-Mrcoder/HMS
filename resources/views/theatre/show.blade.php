@extends('layouts.admin')

@section('title', 'Surgery #' . $surgery->id)

@section('content')
<div class="container-xxl">
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted text-uppercase mb-1">Patient</p>
                    <h4 class="mb-0">{{ $surgery->patient->full_name }}</h4>
                    <small class="text-muted">{{ $surgery->patient->hospital_id }} · {{ $surgery->patient->phone }}</small>
                    <hr>
                    <p class="text-muted text-uppercase mb-1">Wallet Balance</p>
                    <h5 class="mb-0">₦{{ number_format(optional($surgery->patient->wallet)->balance ?? 0, 2) }}</h5>
                    <small class="text-muted">Min: ₦{{ number_format(optional($surgery->patient->wallet)->low_balance_threshold ?? 0, 2) }}</small>
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Procedure Info</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><span class="text-muted">Procedure:</span> {{ $surgery->procedure_name }}</p>
                    <p class="mb-1"><span class="text-muted">Surgeon:</span> {{ $surgery->surgeon_name ?? 'TBD' }}</p>
                    <p class="mb-1"><span class="text-muted">Scheduled:</span> {{ $surgery->scheduled_at?->format('d M, h:ia') ?? 'N/A' }}</p>
                    <p class="mb-1"><span class="text-muted">Started:</span> {{ $surgery->started_at?->format('d M, h:ia') ?? 'N/A' }}</p>
                    <p class="mb-1"><span class="text-muted">Completed:</span> {{ $surgery->completed_at?->format('d M, h:ia') ?? 'Pending' }}</p>
                    <p class="mb-0"><span class="text-muted">Materials:</span>
                        @if ($surgery->materials_used)
                            <ul class="ps-3 mb-0">
                                @foreach ($surgery->materials_used as $material)
                                    <li>{{ $material }}</li>
                                @endforeach
                            </ul>
                        @else
                            <span>Not documented</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Update Status</h5>
                    <span class="badge bg-secondary-subtle text-capitalize">{{ str_replace('_', ' ', $surgery->status) }}</span>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('theatre.surgeries.update', $surgery) }}">
                        @csrf
                        @method('PATCH')
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    @foreach(['scheduled' => 'Scheduled', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'billed' => 'Billed'] as $key => $label)
                                        <option value="{{ $key }}" @selected(old('status', $surgery->status) === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Surgeon</label>
                                <input type="text" name="surgeon_name" class="form-control" value="{{ old('surgeon_name', $surgery->surgeon_name) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Actual Cost (₦)</label>
                                <input type="number" step="0.01" min="0" name="actual_cost" class="form-control" value="{{ old('actual_cost', $surgery->actual_cost) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Materials (one per line)</label>
                                <textarea name="materials_used" class="form-control" rows="3">{{ old('materials_used', $surgery->materials_used ? implode("\n", $surgery->materials_used) : '') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="4">{{ old('notes', $surgery->notes) }}</textarea>
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Consumables & Materials Tracking</h5>
                    <span class="badge bg-primary-subtle text-primary">Total: ₦{{ number_format($surgery->consumables->sum('total_cost'), 2) }}</span>
                </div>
                <div class="card-body">
                    <form action="{{ route('theatre.surgeries.consumables.store', $surgery) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label">Item Name</label>
                                <input type="text" name="item_name" class="form-control form-control-sm" required placeholder="e.g. Sutures, Gloves">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Qty</label>
                                <input type="number" name="quantity" class="form-control form-control-sm" required min="1" value="1">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Unit Cost (₦)</label>
                                <input type="number" name="unit_cost" class="form-control form-control-sm" required min="0" step="0.01">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary btn-sm w-100" type="submit">Add Item</button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th>Unit Cost</th>
                                    <th>Total Cost</th>
                                    <th>Recorded By</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($surgery->consumables as $item)
                                    <tr>
                                        <td>{{ $item->item_name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>₦{{ number_format($item->unit_cost, 2) }}</td>
                                        <td>₦{{ number_format($item->total_cost, 2) }}</td>
                                        <td><small class="text-muted">{{ $item->recorded_by }}</small></td>
                                        <td class="text-end">
                                            <form action="{{ route('theatre.consumables.destroy', $item) }}" method="POST" onsubmit="return confirm('Remove this item?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-soft-danger btn-sm py-0 px-1"><i class="iconoir-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No consumables recorded.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mt-3 shadow-sm border-info">
                <div class="card-header bg-info-subtle text-info">
                    <h5 class="mb-0">Request Drugs from Pharmacy</h5>
                </div>
                <div class="card-body">
                    @if(!$surgery->visit_id)
                        <div class="alert alert-warning">Cannot request drugs because this surgery is not linked to an active Admission/Visit.</div>
                    @else
                        <form action="{{ route('theatre.surgeries.pharmacy.store', $surgery) }}" method="POST">
                            @csrf
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">Drug Name</label>
                                    <input type="text" name="drug_name" class="form-control form-control-sm" required placeholder="e.g. Paracetamol">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Dosage</label>
                                    <input type="text" name="dosage" class="form-control form-control-sm" required placeholder="e.g. 500mg">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Frequency</label>
                                    <input type="text" name="frequency" class="form-control form-control-sm" required placeholder="e.g. BD">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Duration</label>
                                    <input type="text" name="duration" class="form-control form-control-sm" required placeholder="e.g. 5 Days">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">Qty</label>
                                    <input type="number" name="quantity" class="form-control form-control-sm" required min="1" value="1">
                                </div>
                                <div class="col-md-12 mt-2">
                                    <div class="d-flex gap-2">
                                        <input type="text" name="notes" class="form-control form-control-sm w-100" placeholder="Optional notes for pharmacist...">
                                        <button class="btn btn-info btn-sm text-white px-4" type="submit">Request</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

            @if($surgery->status == 'completed' || $surgery->status == 'billed')
                <div class="card mt-3 border-danger shadow-sm">
                    <div class="card-header bg-danger-subtle text-danger d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Assign Post-Op Nursing Tasks</h5>
                        <i class="iconoir-bell-notification fs-5"></i>
                    </div>
                    <div class="card-body">
                        @if(!$surgery->visit_id)
                            <div class="alert alert-warning">Cannot assign tasks because this surgery is not linked to an active Admission/Visit.</div>
                        @else
                            <form action="{{ route('theatre.surgeries.tasks.store', $surgery) }}" method="POST">
                                @csrf
                                <div class="row g-2 align-items-start">
                                    <div class="col-md-5">
                                        <label class="form-label">Task/Activity</label>
                                        <input type="text" name="activity_name" class="form-control" required placeholder="e.g. Wound Dressing, Monitor BP">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">Instructions / Notes</label>
                                        <input type="text" name="instructions" class="form-control" placeholder="Optional details...">
                                    </div>
                                    <div class="col-md-2 mt-4 pt-1">
                                        <button class="btn btn-danger w-100 fw-bold" type="submit">Assign</button>
                                    </div>
                                </div>
                            </form>
                            <p class="text-muted mt-3 mb-0 fs-12"><i class="iconoir-info-circle me-1"></i> Assigned tasks will appear directly in the Nurse Portal for immediate action.</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
