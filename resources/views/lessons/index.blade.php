@extends('layouts.master')

@section('title', 'Lessons - ' . $course->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Lessons</h1>
        <small class="text-muted">Course: {{ $course->name }}</small>
    </div>
    <div>
        <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Lesson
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
                        <th>Order</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Video</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lessons as $lesson)
                        <tr>
                            <td>{{ $lesson->order }}</td>
                            <td>{{ $lesson->title }}</td>
                            <td>{{ Str::limit($lesson->content, 50) }}</td>
                            <td>
                                @if($lesson->video_url)
                                    <i class="fas fa-video text-success"></i>
                                    <a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                @else
                                    <span class="text-muted">No video</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('courses.lessons.show', [$course, $lesson]) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No lessons found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection