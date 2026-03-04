@extends('layouts.admin')

@section('title', 'Invoice Details')

@section('content')
<div class="container-xxl">
    <div class="mb-4 d-flex justify-content-between">
        <div>
            <a href="{{ route('invoices.index') }}" class="btn btn-link link-secondary ps-0">
                <i class="bi bi-arrow-left me-1"></i> Back to Invoices
            </a>
            <h4 class="mt-2">Invoice: {{ $invoice->invoice_number }}</h4>
        </div>
        <div class="d-flex align-items-end gap-2">
            <a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="btn btn-outline-secondary">
                <i class="bi bi-printer me-1"></i> Print Receipt
            </a>
            @if($invoice->status === 'pending')
                <form method="POST" action="{{ route('invoices.pay', $invoice) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success" onclick="return confirm('Confirm payment received via Cash/POS?')">
                        <i class="bi bi-check-circle me-1"></i> Mark as Paid
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between border-bottom pb-4 mb-4">
                        <div>
                            <h6 class="text-muted fw-bold mb-3">BILL TO:</h6>
                            <h5 class="mb-0">{{ $invoice->patient->full_name }}</h5>
                            <p class="text-muted small mb-0">{{ $invoice->patient->hospital_id }}</p>
                            <p class="text-muted small">{{ $invoice->patient->phone }}</p>
                        </div>
                        <div class="text-end">
                            <h6 class="text-muted fw-bold mb-3">INVOICE INFO:</h6>
                            <p class="mb-1 fw-bold">Number: <span class="text-primary">{{ $invoice->invoice_number }}</span></p>
                            <p class="mb-1">Date: {{ $invoice->created_at->format('d M Y') }}</p>
                            <p class="mb-0">Status: 
                                <span class="badge {{ $invoice->status === 'paid' ? 'bg-success' : 'bg-warning' }}">
                                    {{ strtoupper($invoice->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Description</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoice->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">₦{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end fw-bold">₦{{ number_format($item->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-top-0">
                            <tr>
                                <td colspan="4" class="text-end fw-bold fs-5 pt-4">GRAND TOTAL</td>
                                <td class="text-end fw-bold fs-5 pt-4 text-primary">₦{{ number_format($invoice->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 mb-3 bg-light">
                <div class="card-body">
                    <h6 class="card-title fw-bold small text-muted text-uppercase mb-3">Payment Summary</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Patient Wallet Balance</span>
                        <span class="fw-bold">₦{{ number_format($invoice->patient->wallet->balance ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold small text-muted text-uppercase mb-3">Invoice Details</h6>
                    <p class="small mb-1"><span class="text-muted">Generated By:</span> {{ $invoice->generator->name ?? 'System' }}</p>
                    <p class="small mb-0"><span class="text-muted">Source:</span> Administration/Billing Module</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
