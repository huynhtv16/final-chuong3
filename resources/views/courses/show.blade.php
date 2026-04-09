@extends('layouts.master')

@section('title', $course->name)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>{{ $course->name }}</h5>
            </div>
            <div class="card-body">
                @if($course->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}" class="img-fluid rounded">
                    </div>
                @endif
                <p><strong>Price:</strong> ${{ number_format($course->price, 2) }}</p>
                <p><strong>Status:</strong>
                    <span class="badge bg-{{ $course->status === 'published' ? 'success' : 'secondary' }}">
                        {{ ucfirst($course->status) }}
                    </span>
                </p>
                <p><strong>Description:</strong></p>
                <p>{{ $course->description ?: 'No description available.' }}</p>
                <p><strong>Created:</strong> {{ $course->created_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Quick Actions</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning mb-2 w-100">
                    <i class="fas fa-edit"></i> Edit Course
                </a>
                <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary mb-2 w-100">
                    <i class="fas fa-list"></i> Manage Lessons
                </a>
                <a href="{{ route('courses.enrollments.index', $course) }}" class="btn btn-primary mb-2 w-100">
                    <i class="fas fa-users"></i> View Students
                </a>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left"></i> Back to Courses
                </a>
            </div>
        </div>
    </div>
</div>

@if($course->lessons->count() > 0)
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h6>Lessons ({{ $course->lessons->count() }})</h6>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @foreach($course->lessons->sortBy('order') as $lesson)
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $lesson->title }}</h6>
                                <small>Order: {{ $lesson->order }}</small>
                            </div>
                            <p class="mb-1">{{ Str::limit($lesson->content, 100) }}</p>
                            @if($lesson->video_url)
                                <small><i class="fas fa-video"></i> Video available</small>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@if($course->enrollments->count() > 0)
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h6>Enrolled Students ({{ $course->enrollments->count() }})</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Enrolled At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($course->enrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->student->name }}</td>
                                    <td>{{ $enrollment->student->email }}</td>
                                    <td>{{ $enrollment->enrolled_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection