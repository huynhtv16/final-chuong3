@extends('layouts.master')

@section('title', $lesson->title)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>{{ $lesson->title }}</h5>
                <small class="text-muted">Course: {{ $course->name }}</small>
            </div>
            <div class="card-body">
                <p><strong>Order:</strong> {{ $lesson->order }}</p>
                <p><strong>Content:</strong></p>
                <div class="mb-3">
                    {!! nl2br(e($lesson->content)) !!}
                </div>
                @if($lesson->video_url)
                    <p><strong>Video:</strong></p>
                    <div class="ratio ratio-16x9 mb-3">
                        <iframe src="{{ $lesson->video_url }}" allowfullscreen></iframe>
                    </div>
                    <p><a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-outline-primary">Open Video in New Tab</a></p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6>Quick Actions</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-warning mb-2 w-100">
                    <i class="fas fa-edit"></i> Edit Lesson
                </a>
                <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary mb-2 w-100">
                    <i class="fas fa-list"></i> All Lessons
                </a>
                <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left"></i> Back to Course
                </a>
            </div>
        </div>
    </div>
</div>
@endsection