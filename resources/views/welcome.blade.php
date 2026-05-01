@extends('contents.Design')

@section('title', 'Cafe Home')

@section('contents')
<div class="mt-2">
    <nav class="navbar navbar-expand-lg navbar-light bg-transparent">
        <div class="container">
            <a class="navbar-brand text-brown">Cafe Demo</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="ms-auto">
                <a href="{{ route('login') }}" class="btn btn-outline-brown mx-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-brown mx-2">Register</a>
            </div>
        </div>
    </nav>
    
    <!-- Welcome Message Section -->
    <div class="text-center mb-5">
        <h2 class="display-4 text-muted">Welcome to Our Café</h2>
        <p class="lead text-muted mt-2">Discover the perfect blend of coffee and ambiance.</p>
        <p class="text-muted">Address: 123 Cafe Street, Coffee Town<br>Open Hours: 8:00 AM - 10:00 PM</p>
    </div>

    <!-- About the Cafe Section -->
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <!-- Cafe Image Section -->
            <div class="col-md-6 mb-4">
                
                    <img src="https://th.bing.com/th/id/OIP.iMM63muyFiWv64cWua5QyAHaFj?rs=1&pid=ImgDetMain" alt="Description of image" class="img-fluid">
                
            </div>
            

            <!-- Cafe Information Section -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0" style="background-color: #f5f5f5;">
                    <div class="card-body">
                        <h4 class="card-title text-brown">About Our Cafe</h4>
                        <p class="card-text text-muted">We are a cozy neighborhood café offering the best coffee, pastries, and a relaxing ambiance. Enjoy your coffee while reading a book or catching up with friends!</p>
                        <ul class="list-unstyled text-muted">
                            <li><strong>Specialties:</strong> Handcrafted Coffee, Artisan Pastries, Seasonal Beverages</li>
                            <li><strong>Our Story:</strong> Founded in 2015, inspired by the warmth of community and quality coffee.</li>
                            <li><strong>Ambiance:</strong> Rustic and cozy with a modern touch.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #faf9f7;
        color: #5c5c5c;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .text-brown {
        color: #8b5e3c;
    }

    .btn-outline-brown {
        border-color: #8b5e3c;
        color: #8b5e3c;
    }

    .btn-outline-brown:hover {
        background-color: #a46f4c;
        color: #fff;
    }

    .card {
        border-radius: 10px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
    }
</style>
@endsection
