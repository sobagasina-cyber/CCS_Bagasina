@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<div class="mt-5">
    <h1>Contact Us</h1>
    <p>Fill out the form below to reach the CCS Department.</p>

    <div class="row mt-4">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" placeholder="Enter your name">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter your email">
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" id="message" rows="5" placeholder="Write your message"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>

        <div class="col-md-6">
            <div class="p-4 bg-light rounded shadow-sm">
                <h5>Department Contact</h5>
                <p>Email: <strong>ccscspc@cspc.edu.ph</strong></p>
                <p>Phone: <strong>(123) 456-7890</strong></p>
                <p>Address: CCS Building, Main Campus CSPS, Nabua, Bato C.S</p>
            </div>
        </div>
    </div>
</div>
@endsection
