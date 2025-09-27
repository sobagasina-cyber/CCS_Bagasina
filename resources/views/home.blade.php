@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="text-center mt-5">
    <h1 class="display-4">Welcome to the CCS Department</h1>
    <p class="lead">Providing quality education in computer science and IT.</p>
    <a href="{{ url('/about') }}" class="btn btn-primary btn-lg mt-3">Learn More About Us</a>
</div>

<div class="row mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Programs</h5>
                <p class="card-text">Explore our computer science and IT programs designed for excellence.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Research</h5>
                <p class="card-text">Participate in innovative research projects and technology developments.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Community</h5>
                <p class="card-text">Join our community events and outreach programs.</p>
            </div>
        </div>
    </div>
</div>
@endsection
