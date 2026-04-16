@extends('layouts.app')

@section('content')
<div class="content-container">
    <div class="row">
        <!-- Sidebar Section -->
        <div class="col-md-3">
            @include('admin.partials.sidebar')
        </div>

        <!-- Main Content Section -->
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    Admin Dashboard
                </div>
                <div class="card-body">
                    <h1>Welcome to the Admin Dashboard</h1>
                    <p>Select an option from the panel to manage examiners and other administrative tasks.</p>
                    <a class="btn-analytics" href="{{ route('charts') }}" role="button">
        Analytics
    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
    <style>
        /* General styles */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px;
        }

        .content-container {
            max-width: 1200px;
            margin: 50px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .btn-analytics {
    background-color: #0293d3; /* Strathmore Blue */
    border: none;
    color: #ffffff; /* White text for contrast */
    font-size: 16px; /* Adjust the font size */
    font-weight: bold;
    padding: 10px 20px; /* Adjust padding for size */
    border-radius: 5px; /* Rounded corners */
    text-transform: uppercase; /* Make text uppercase */
    text-decoration: none; /* Remove underline */
    transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth hover effect */
    display: inline-block; /* Ensures the link appears as a block element */
}

.btn-analytics:hover {
    background-color: #c02420; /* Strathmore Red on hover */
    color: #ffffff; /* Ensure text remains white */
    transform: scale(1.05); /* Slightly enlarge button on hover */
    text-decoration: none; /* Ensure underline doesn't appear on hover */
}

.btn-analytics:focus {
    outline: none; /* Remove focus outline */
    box-shadow: 0 0 5px #c02420; /* Add focus shadow */
}

    </style>
@endsection

