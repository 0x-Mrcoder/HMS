@extends('layouts.admin')

@section('title', 'Financial Reports')

@section('content')
<div class="container-xxl">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Financial Reports</h4>
            <p class="text-muted small mb-0">Revenue analytics &amp; department breakdown</p>
        </div>
        <a href="{{ route('accounts.index') }}" class="btn btn-outline-secondary btn-sm">← Accounts</a>
    </div>

    {{-- Period Selector --}}
    <div class="card mb-4">
        <div class="card-body py-2">
            <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
                <span class="text-muted small fw-semibold me-1">Period:</span>
                @foreach(['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year'] as $key => $label)
                    <a href="?period={{ $key }}"
                       class="btn btn-sm {{ $period === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </form>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total Income</p>
                    <h3 class="fw-bold text-success mb-0">₦{{ number_format($totalIncome, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total Expenses</p>
                    <h3 class="fw-bold text-danger mb-0">₦{{ number_format($totalExpenses, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Net Profit</p>
                    @php $net = $totalIncome - $totalExpenses; @endphp
                    <h3 class="fw-bold {{ $net >= 0 ? 'text-primary' : 'text-danger' }} mb-0">
                        ₦{{ number_format($net, 2) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">

        {{-- By Department --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h6 class="fw-semibold mb-0">Income by Department</h6>
                </div>
                <div class="card-body">
                    @if($byDepartment->isEmpty())
                        <p class="text-muted small">No data for this period.</p>
                    @else
                        @php $deptTotal = $byDepartment->sum('total'); @endphp
                        @foreach($byDepartment as $row)
                            @php $pct = $deptTotal > 0 ? round(($row->total / $deptTotal) * 100) : 0; @endphp
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>{{ $row->department?->name ?? 'General' }}</span>
                                    <span class="fw-semibold">₦{{ number_format($row->total, 2) }}</span>
                                </div>
                                <div class="progress" style="height:6px">
                                    <div class="progress-bar bg-primary" style="width:{{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- By Channel --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h6 class="fw-semibold mb-0">Income by Payment Channel</h6>
                </div>
                <div class="card-body">
                    @if($byChannel->isEmpty())
                        <p class="text-muted small">No data for this period.</p>
                    @else
                        @php $chanTotal = $byChannel->sum(); @endphp
                        @php $colors = ['wallet'=>'bg-info','cash'=>'bg-success','pos'=>'bg-warning','transfer'=>'bg-primary','online'=>'bg-secondary']; @endphp
                        @foreach($byChannel as $channel => $amount)
                            @php $pct = $chanTotal > 0 ? round(($amount / $chanTotal) * 100) : 0; @endphp
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>{{ strtoupper($channel) }}</span>
                                    <span class="fw-semibold">₦{{ number_format($amount, 2) }}</span>
                                </div>
                                <div class="progress" style="height:6px">
                                    <div class="progress-bar {{ $colors[$channel] ?? 'bg-secondary' }}" style="width:{{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Daily Trend --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0 pb-0">
            <h6 class="fw-semibold mb-0">30-Day Daily Trend</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th class="text-end text-success">Income</th>
                            <th class="text-end text-danger">Expenses</th>
                            <th class="text-end text-primary">Net</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailyTrend as $row)
                            @php $dayNet = $row->income - $row->expenses; @endphp
                            <tr>
                                <td>{{ $row->day }}</td>
                                <td class="text-end text-success">₦{{ number_format($row->income, 2) }}</td>
                                <td class="text-end text-danger">₦{{ number_format($row->expenses, 2) }}</td>
                                <td class="text-end {{ $dayNet >= 0 ? 'text-primary' : 'text-danger' }} fw-semibold">
                                    ₦{{ number_format($dayNet, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No transactions in the last 30 days.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
