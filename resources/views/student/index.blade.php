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
        <h2 class="fw-bold">👨‍🎓 Student Management</h2>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
            + Add Student
        </button>
    </div>

    <form method="GET" action="{{ route('students.index') }}" class="mb-4">
        <div class="input-group shadow-sm">
            <input type="text" name="search" class="form-control" 
                   placeholder="Search by name or email..." 
                   value="{{ request('search') }}">
            <button class="btn btn-dark" type="submit"> <i class="bi bi-search"></i> Search</button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        {{-- Numbering fix for pagination --}}
                        <td>{{ $students->firstItem() + $loop->index }}</td>
                        <td class="fw-bold">{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning edit-btn shadow-sm" 
                                    data-bs-toggle="modal" data-bs-target="#editStudentModal"
                                    data-id="{{ $student->id }}" data-name="{{ $student->name }}"
                                    data-email="{{ $student->email }}" data-phone="{{ $student->phone }}">
                                Edit
                            </button>

                            <button type="button" class="btn btn-sm btn-danger delete-btn shadow-sm" 
                                    data-bs-toggle="modal" data-bs-target="#deleteStudentModal"
                                    data-id="{{ $student->id }}" data-name="{{ $student->name }}">
                                Delete
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No students found matching your search.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $students->appends(['search' => request('search')])->links() }}
    </div>
</div>

<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('students.store') }}" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add New Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label fw-bold">Name</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label fw-bold">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label fw-bold">Phone</label><input type="text" name="phone" class="form-control" required></div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Student</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editForm" method="POST" class="modal-content border-0 shadow">
            @csrf @method('PUT')
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold">Edit Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label fw-bold">Name</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label fw-bold">Email</label><input type="email" name="email" id="edit_email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label fw-bold">Phone</label><input type="text" name="phone" id="edit_phone" class="form-control" required></div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-warning">Update Changes</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="deleteStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p>Are you sure you want to delete <strong id="delete_name"></strong>?</p>
                <small class="text-muted">This action cannot be undone.</small>
            </div>
            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Edit Logic
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_email').value = this.dataset.email;
            document.getElementById('edit_phone').value = this.dataset.phone;
            document.getElementById('editForm').action = `/students/${this.dataset.id}`;
        });
    });

    // Delete Logic
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('delete_name').innerText = this.dataset.name;
            document.getElementById('deleteForm').action = `/students/${this.dataset.id}`;
        });
    });
});
</script>
@endsection