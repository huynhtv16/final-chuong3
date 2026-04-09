@extends('layouts.master')

@section('title', 'Enrollments - ' . $course->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Enrolled Students</h1>
        <small class="text-muted">Course: {{ $course->name }}</small>
    </div>
    <div>
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Enroll Student
        </a>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Course
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Enrolled At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->student->name }}</td>
                            <td>{{ $enrollment->student->email }}</td>
                            <td>{{ $enrollment->enrolled_at->format('M d, Y H:i') }}</td>
                            <td>
                                <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-user-times"></i> Unenroll
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No students enrolled in this course.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection