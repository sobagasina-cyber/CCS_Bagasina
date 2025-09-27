@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="mt-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">About the CCS Department</h1>
        <p class="lead">Providing quality education in computer science and IT.</p>
    </div>

    <!-- Mission & Vision Section -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h3 class="card-title text-primary">Our Mission</h3>
                    <p class="card-text">To develop highly competent IT professionals who are equipped with technical knowledge, research capabilities, and ethical values.</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h3 class="card-title text-success">Our Vision</h3>
                    <p class="card-text">To be recognized as a leading college in IT education and research, producing innovative and socially responsible graduates.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Core Values Section -->
    <div class="mt-5 p-4 bg-light rounded shadow-sm">
        <h3 class="mb-3 text-center text-warning">Core Values</h3>
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <div class="border rounded p-3 h-100 bg-white shadow-sm">
                    <h5>Excellence</h5>
                    <p>Strive for the highest quality in everything we do.</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="border rounded p-3 h-100 bg-white shadow-sm">
                    <h5>Integrity</h5>
                    <p>Maintain honesty, ethics, and transparency in all actions.</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="border rounded p-3 h-100 bg-white shadow-sm">
                    <h5>Innovation</h5>
                    <p>Encourage creative solutions and technological advancement.</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="border rounded p-3 h-100 bg-white shadow-sm">
                    <h5>Collaboration</h5>
                    <p>Work together with students, faculty, and the community.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
