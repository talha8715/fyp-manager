@extends('layouts.app')
@section('title', 'Reports')
@section('header', 'Reports & Analytics')
@section('content')

{{-- Summary Cards --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h6>Students</h6>
                <p class="display-6 mb-0">{{ $totalStudents }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h6>Supervisors</h6>
                <p class="display-6 mb-0">{{ $totalSupervisors }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info">
            <div class="card-body">
                <h6>Teams</h6>
                <p class="display-6 mb-0">{{ $totalTeams }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h6>Proposals</h6>
                <p class="display-6 mb-0">{{ $totalProposals }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Proposal Status Chart --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Proposal Status Distribution</div>
            <div class="card-body">
                <canvas id="proposalStatusChart" height="260"></canvas>
            </div>
        </div>
    </div>

    {{-- Domain Distribution Chart --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Projects by Domain</div>
            <div class="card-body">
                <canvas id="domainChart" height="260"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Supervisor Load --}}
<div class="card">
    <div class="card-header">Supervisor Workload</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Supervisor</th><th>Email</th><th>Teams Assigned</th><th>Load</th></tr>
            </thead>
            <tbody>
                @foreach($supervisorLoad as $sup)
                <tr>
                    <td>{{ $sup->name }}</td>
                    <td>{{ $sup->email }}</td>
                    <td>{{ $sup->supervised_teams_count }}</td>
                    <td>
                        <div class="progress" style="height: 20px; min-width: 100px;">
                            @php $pct = $totalTeams > 0 ? min(round($sup->supervised_teams_count / max($totalTeams, 1) * 100), 100) : 0; @endphp
                            <div class="progress-bar bg-{{ $pct > 60 ? 'danger' : ($pct > 30 ? 'warning' : 'success') }}" style="width: {{ $pct }}%">
                                {{ $sup->supervised_teams_count }}
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Proposal Status Pie
    const statusData = @json($proposalStatuses);
    const statusLabels = Object.keys(statusData).map(s => s.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase()));
    const statusColors = {
        'draft': '#6c757d', 'submitted': '#0dcaf0', 'under_review': '#0d6efd',
        'approved': '#198754', 'revision_required': '#ffc107', 'rejected': '#dc3545'
    };
    new Chart(document.getElementById('proposalStatusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: Object.keys(statusData).map(s => statusColors[s] || '#adb5bd')
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    // Domain Bar Chart
    const domainLabels = @json($domainStats->pluck('name'));
    const domainCounts = @json($domainStats->pluck('proposals_count'));
    new Chart(document.getElementById('domainChart'), {
        type: 'bar',
        data: {
            labels: domainLabels,
            datasets: [{
                label: 'Proposals',
                data: domainCounts,
                backgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endpush
@endsection
