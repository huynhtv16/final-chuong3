@extends('layouts.master')

@section('title', 'All Enrollments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>All Enrollments</h1>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Enroll Student
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Price</th>
                        <th>Enrolled At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->student->name }}</td>
                            <td>{{ $enrollment->student->email }}</td>
                            <td>{{ $enrollment->course->name }}</td>
                            <td>${{ number_format($enrollment->course->price, 2) }}</td>
                            <td>{{ $enrollment->enrolled_at->format('M d, Y H:i') }}</td>
                            <td>
                                <a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No enrollments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $enrollments->links() }}
    </div>
</div>
@endsection