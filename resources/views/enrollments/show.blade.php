@extends('layouts.master')

@section('title', 'Enrollment Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Enrollment Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Student Information</h6>
                        <p><strong>Name:</strong> {{ $enrollment->student->name }}</p>
                        <p><strong>Email:</strong> {{ $enrollment->student->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Course Information</h6>
                        <p><strong>Course:</strong> {{ $enrollment->course->name }}</p>
                        <p><strong>Price:</strong> ${{ number_format($enrollment->course->price, 2) }}</p>
                        <p><strong>Status:</strong>
                            <span class="badge bg-{{ $enrollment->course->status === 'published' ? 'success' : 'secondary' }}">
                                {{ ucfirst($enrollment->course->status) }}
                            </span>
                        </p>
                    </div>
                </div>
                <hr>
                <p><strong>Enrolled At:</strong> {{ $enrollment->enrolled_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Enrollments
            </a>
        </div>
    </div>
</div>
@endsection