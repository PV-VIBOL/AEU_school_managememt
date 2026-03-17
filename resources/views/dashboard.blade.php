@extends('layouts.app')

@section('page-title', 'School Overview')

@section('content')
<div class="container-fluid">
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Students</h6>
                        <h2 class="mb-0 fw-bold">{{ $stats['students'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Teachers</h6>
                        <h2 class="mb-0 fw-bold">{{ $stats['teachers'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-person-badge fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Courses</h6>
                        <h2 class="mb-0 fw-bold">{{ $stats['courses'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-journal-bookmark fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Enrollments</h6>
                        <h2 class="mb-0 fw-bold">{{ $stats['enrollments'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-card-checklist fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm p-4">
                <h5 class="card-title mb-4 fw-bold">Registration Analytics</h5>
                <div style="height: 300px; position: relative;">
                    <canvas id="dashboardChart" data-stats="{{ base64_encode(json_encode($stats)) }}"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="mb-0 fw-bold">Recent Courses</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @forelse($recentCourses as $course)
                        <div class="list-group-item px-0 py-3 border-0 border-bottom">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $course->title }}</h6>
                                    <small class="text-muted">{{ $course->teacher->name ?? 'No Teacher' }}</small>
                                </div>
                                <span class="badge bg-blue-soft text-primary rounded-pill">ID: {{ $course->id }}</span>
                            </div>
                        </div>
                        @empty
                        <p class="text-center text-muted my-4">No recent courses found.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('dashboardChart');
        if (!ctx) return;

        // Decode data
        const stats = JSON.parse(atob(ctx.dataset.stats));

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Students', 'Teachers', 'Courses', 'Enrollments'],
                datasets: [{
                    label: 'Count',
                    data: [stats.students, stats.teachers, stats.courses, stats.enrollments],
                    backgroundColor: [
                        'rgba(13, 110, 253, 0.8)', 
                        'rgba(25, 135, 84, 0.8)', 
                        'rgba(255, 193, 7, 0.8)', 
                        'rgba(220, 53, 69, 0.8)'
                    ],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false }, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endpush