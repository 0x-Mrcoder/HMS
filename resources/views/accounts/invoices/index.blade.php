@extends('layouts.admin')

@section('title', 'Billing & Invoices')

@section('content')
<div class="container-xxl">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Invoice Management</h4>
            <p class="text-muted small mb-0">Track payments, consultations, and pharmacy billing</p>
        </div>
        <div class="d-flex gap-2">
            <form method="GET" action="{{ route('invoices.index') }}" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" style="width: 150px;">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Invoice # or Patient" value="{{ request('search') }}">
                <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Invoice #</th>
                        <th>Patient</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-primary">{{ $invoice->invoice_number }}</span>
                            </td>
                            <td>
                                <div>
                                    <div class="fw-bold">{{ $invoice->patient->full_name }}</div>
                                    <div class="text-muted small">{{ $invoice->patient->hospital_id }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold">₦{{ number_format($invoice->total_amount, 2) }}</span>
                            </td>
                            <td>
                                @if($invoice->status === 'paid')
                                    <span class="badge bg-success-soft text-success border border-success px-2" style="background: rgba(25, 135, 84, 0.1);">Paid</span>
                                @elseif($invoice->status === 'pending')
                                    <span class="badge bg-warning-soft text-warning border border-warning px-2" style="background: rgba(255, 193, 7, 0.1);">Pending</span>
                                @else
                                    <span class="badge bg-danger-soft text-danger border border-danger px-2" style="background: rgba(220, 53, 69, 0.1);">{{ ucfirst($invoice->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted small">{{ $invoice->created_at->format('d M Y, h:ia') }}</span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-outline-secondary">View</a>
                                    <a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="btn btn-outline-primary">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-3">
            {{ $invoices->links() }}
        </div>
    </div>
</div>
@endsection
