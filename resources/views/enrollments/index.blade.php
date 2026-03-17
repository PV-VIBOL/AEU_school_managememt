@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📝 Enrollment Management</h2>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addEnrollmentModal">
            + Enroll Student
        </button>
    </div>

    <form method="GET" action="{{ route('enrollments.index') }}" class="mb-4">
        <div class="input-group shadow-sm">
            <input type="text" name="search" class="form-control" 
                   placeholder="Search by student or course name..." 
                   value="{{ request('search') }}">
            <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i> Search</button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                        <th width="180" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                    <tr>
                        <td>{{ $enrollments->firstItem() + $loop->index }}</td>
                        <td class="fw-bold">{{ $enrollment->student->name }}</td>
                        <td>{{ $enrollment->course->title }}</td>
                        <td>{{ $enrollment->created_at->format('Y-m-d') }}</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-warning edit-btn shadow-sm" 
                                    data-bs-toggle="modal" data-bs-target="#editEnrollmentModal"
                                    data-id="{{ $enrollment->id }}" 
                                    data-student="{{ $enrollment->student_id }}"
                                    data-course="{{ $enrollment->course_id }}">
                                Edit
                            </button>

                            <button type="button" class="btn btn-sm btn-danger delete-btn shadow-sm" 
                                    data-bs-toggle="modal" data-bs-target="#deleteEnrollmentModal"
                                    data-id="{{ $enrollment->id }}" 
                                    data-name="{{ $enrollment->student->name }}"
                                    data-course="{{ $enrollment->course->title }}">
                                Delete
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No enrollments found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $enrollments->appends(['search' => request('search')])->links() }}
    </div>
</div>

<div class="modal fade" id="addEnrollmentModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('enrollments.store') }}" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">New Enrollment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Student</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Select Student --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Course</label>
                    <select name="course_id" class="form-select" required>
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Process Enrollment</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editEnrollmentModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editEnrollmentForm" method="POST" class="modal-content border-0 shadow">
            @csrf @method('PUT')
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold">Edit Enrollment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Student</label>
                    <select name="student_id" id="edit_student_id" class="form-select" required>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Course</label>
                    <select name="course_id" id="edit_course_id" class="form-select" required>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Enrollment</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="deleteEnrollmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Cancel Enrollment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p>Are you sure you want to remove enrollment for:<br>
                <strong id="del_student_name"></strong> from <strong id="del_course_title"></strong>?</p>
            </div>
            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Keep it</button>
                <form id="deleteEnrollmentForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Remove</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Edit Modal Logic
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            document.getElementById('edit_student_id').value = this.dataset.student;
            document.getElementById('edit_course_id').value = this.dataset.course;
            document.getElementById('editEnrollmentForm').action = `/enrollments/${id}`;
        });
    });

    // Delete Modal Logic
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            document.getElementById('del_student_name').innerText = this.dataset.name;
            document.getElementById('del_course_title').innerText = this.dataset.course;
            document.getElementById('deleteEnrollmentForm').action = `/enrollments/${id}`;
        });
    });
});
</script>
@endsection