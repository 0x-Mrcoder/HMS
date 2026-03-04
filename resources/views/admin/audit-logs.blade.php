@extends('layouts.admin')

@section('title', 'Security Audit Logs')

@section('content')
<div class="container-xxl">
    <div class="mb-4">
        <h4 class="mb-0">System Audit Logs</h4>
        <p class="text-muted small">Real-time tracking of state-changing actions across the platform</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-uppercase small">
                    <tr>
                        <th class="ps-4">Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Model/Resource</th>
                        <th>IP Address</th>
                        <th class="text-end pe-4">Details</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="ps-4 text-muted">
                                {{ $log->created_at->format('d M, H:i:s') }}
                            </td>
                            <td>
                                <div class="fw-bold">{{ $log->user->name ?? 'System' }}</div>
                                <div class="text-muted" style="font-size: 10px;">{{ $log->user->role ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <span class="badge {{ in_array($log->action, ['DELETE']) ? 'bg-danger' : 'bg-primary' }} px-2">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td>
                                <span class="text-dark fw-semibold">{{ str_replace('App\\Models\\', '', $log->model_type) }}</span>
                                <span class="text-muted">#{{ $log->model_id }}</span>
                            </td>
                            <td>
                                <code class="text-muted">{{ $log->ip_address }}</code>
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-link" data-bs-toggle="modal" data-bs-target="#logModal{{ $log->id }}">
                                    View Payload
                                </button>

                                <!-- Modal -->
                                <div class="modal fade text-start" id="logModal{{ $log->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Log Entry #{{ $log->id }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h6>Payload Data:</h6>
                                                <pre class="bg-light p-3 rounded"><code>{{ json_encode($log->payload, JSON_PRETTY_PRINT) }}</code></pre>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">No audit logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-3">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
