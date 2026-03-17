@extends('layouts.app')

@section('page-title', 'Teacher Management')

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
        <h2 class="fw-bold text-dark">👨‍🏫 Teacher Management</h2>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
            <i class="bi bi-plus-lg"></i> Add Teacher
        </button>
    </div>

    <form method="GET" action="{{ route('teachers.index') }}" class="mb-4">
        <div class="input-group shadow-sm">
            <input type="text" name="search" class="form-control" 
                   placeholder="Search by name or email..." 
                   value="{{ request('search') }}">
            <button class="btn btn-dark" type="submit">
                <i class="bi bi-search"></i> Search
            </button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Avatar</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th width="180" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $teacher)
                        <tr>
                            <td class="ps-3">{{ $teachers->firstItem() + $loop->index }}</td>
                            <td>
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=random&color=fff" 
                                     class="rounded-circle shadow-sm" width="35">
                            </td>
                            <td class="fw-bold">{{ $teacher->name }}</td>
                            <td>{{ $teacher->email }}</td>
                            <td>{{ $teacher->phone ?? 'N/A' }}</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td class="text-center">
                                <button type="button" 
                                        class="btn btn-sm btn-warning edit-btn" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editTeacherModal"
                                        data-id="{{ $teacher->id }}"
                                        data-name="{{ $teacher->name }}"
                                        data-email="{{ $teacher->email }}"
                                        data-phone="{{ $teacher->phone }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>

                                <button type="button" 
                                        class="btn btn-sm btn-danger delete-btn" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteTeacherModal"
                                        data-id="{{ $teacher->id }}"
                                        data-name="{{ $teacher->name }}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No teachers found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $teachers->withQueryString()->links() }}
    </div>
</div>

<div class="modal fade" id="addTeacherModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('teachers.store') }}" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add New Teacher</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Phone Number</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Teacher</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editTeacherModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editTeacherForm" method="POST" class="modal-content border-0 shadow">
            @csrf
            @method('PUT')
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold">Edit Teacher Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name</label>
                    <input type="text" name="name" id="edit_teacher_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="email" name="email" id="edit_teacher_email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Phone Number</label>
                    <input type="text" name="phone" id="edit_teacher_phone" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Changes</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="deleteTeacherModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle text-danger fs-1 mb-3 d-block"></i>
                <p class="mb-0">Are you sure you want to delete <strong id="delete_teacher_display_name"></strong>?</p>
            </div>
            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">No</button>
                <form id="deleteTeacherForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // Handle Edit Modal Data
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                document.getElementById('edit_teacher_name').value = this.getAttribute('data-name');
                document.getElementById('edit_teacher_email').value = this.getAttribute('data-email');
                document.getElementById('edit_teacher_phone').value = this.getAttribute('data-phone');
                document.getElementById('editTeacherForm').action = `/teachers/${id}`;
            });
        });

        // Handle Delete Modal Data
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                document.getElementById('delete_teacher_display_name').textContent = this.getAttribute('data-name');
                document.getElementById('deleteTeacherForm').action = `/teachers/${id}`;
            });
        });
    });
</script>
@endpush
@endsection