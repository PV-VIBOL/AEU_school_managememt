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
        <h2 class="fw-bold">📚 Course Management</h2>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addCourseModal">
            + Add Course
        </button>
    </div>

    <form method="GET" action="{{ route('courses.index') }}" class="mb-3">
        <div class="input-group shadow-sm">
            <input type="text" name="search" class="form-control" placeholder="Search courses..." value="{{ request('search') }}">
            <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i> Search</button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Teacher</th>
                        <th>Video</th>
                        <th width="120" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        {{-- Fixed numbering for pagination --}}
                        <td>{{ $courses->firstItem() + $loop->index }}</td>
                        <td class="fw-bold">{{ $course->title }}</td>
                        <td>{{ $course->teacher->name }}</td>
                        <td>
                            @if($course->video)
                                <video width="120" class="rounded shadow-sm" controls>
                                    <source src="{{ asset('storage/'.$course->video) }}" type="video/mp4">
                                </video>
                            @else
                                <span class="badge bg-light text-dark border">No Video</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-danger delete-btn shadow-sm" 
                                    data-bs-toggle="modal" data-bs-target="#deleteCourseModal"
                                    data-id="{{ $course->id }}" data-title="{{ $course->title }}">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No courses found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $courses->appends(['search' => request('search')])->links() }}
    </div>
</div>

<div class="modal fade" id="addCourseModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('courses.store') }}" class="modal-content border-0 shadow" enctype="multipart/form-data">
        @csrf
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">Add New Course</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label fw-bold">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Teacher</label>
                <select name="teacher_id" class="form-select" required>
                    <option value="">Select Teacher</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Video (Optional)</label>
                <input type="file" name="video" class="form-control" accept="video/mp4">
            </div>
        </div>
        <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Course</button>
        </div>
    </form>
  </div>
</div>

<div class="modal fade" id="deleteCourseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p>Are you sure you want to delete course:<br><strong id="delete_course_title"></strong>?</p>
                <p class="text-muted small">This will permanently remove the course data.</p>
            </div>
            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">No, Keep it</button>
                <form id="deleteCourseForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Handle Delete Modal Logic
    const deleteButtons = document.querySelectorAll('.delete-btn');
    const deleteForm = document.getElementById('deleteCourseForm');
    const courseTitleSpan = document.getElementById('delete_course_title');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');

            // Update modal text and form action
            courseTitleSpan.textContent = title;
            deleteForm.action = `/courses/${id}`;
        });
    });
});
</script>
@endsection
