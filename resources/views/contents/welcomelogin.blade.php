@extends('contents.Design')

@section('title', 'Cafe Member')

@section('contents')

<div class="mt-2">
    <nav class="navbar navbar-expand-lg navbar-light bg-transparent">
        <div class="container">
            <a class="navbar-brand text-brown" style="font-weight: 700; font-size: 1.5rem;">Cafe Demo</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="ms-auto d-flex align-items-center">
                <span class="font-size-10 text-brown me-3" style="font-size: 1.1rem; font-weight: 500;">{{ $user->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-brown mx-2">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    @if (session('status'))
        <div class="modal fade" id="loginSuccessModal" tabindex="-1" aria-labelledby="loginSuccessModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <i class="fas fa-check-circle text-success me-2"></i> Login Successful
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{ session('status') }}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-brown" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var loginSuccessModal = new bootstrap.Modal(document.getElementById('loginSuccessModal'));
                loginSuccessModal.show();
            });
        </script>
    @endif

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <!-- Add Drinks Card -->
            <div class="col-md-4 mb-4">
                <a href="{{ route('drinks.create') }}" class="card button-card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <i class="fas fa-coffee fa-3x text-brown mb-3"></i>
                        <h4 class="card-title text-brown">Add Drinks</h4>
                        <p class="card-text text-muted">เพิ่มเครื่องดื่มได้ที่นี่</p>
                    </div>
                </a>
            </div>

            <!-- View Menu Card -->
            <div class="col-md-4 mb-4">
                <a href="{{ route('menu') }}" class="card button-card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <i class="fas fa-list-alt fa-3x text-brown mb-3"></i>
                        <h4 class="card-title text-brown">View Menu</h4>
                        <p class="card-text text-muted">ดูรายการสินค้าทั้งหมดของทางร้านได้ที่นี่</p>
                    </div>
                </a>
            </div>

            <!-- Payments Card -->
            <div class="col-md-4 mb-4">
                <a href="{{ route('payment.index') }}" class="card button-card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <i class="fas fa-credit-card fa-3x text-brown mb-3"></i>
                        <h4 class="card-title text-brown">Payments</h4>
                        <p class="card-text text-muted">สามารถจัดการซื้อเครื่องดื่มได้ที่นี่</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #faf9f7;
        color: #83360a;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .text-brown {
        color: #8b5e3c;
    }

    .btn-brown {
        background-color: #8b5e3c;
        color: #fff;
    }

    .btn-outline-brown {
        border-color: #8b5e3c;
        color: #8b5e3c;
    }

    .btn-brown:hover, .btn-outline-brown:hover {
        background-color: #a46f4c;
        color: #fff;
    }

    .card.button-card {
        cursor: pointer;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        text-decoration: none;
        background-color: #f5f5f5;
        border-radius: 10px;
        padding: 1.5rem;
    }

    .card.button-card:hover {
        transform: translateY(-8px);
        box-shadow: 0px 8px 15px rgba(163, 111, 61, 0.3);
    }

    .card.button-card .card-title,
    .card.button-card .card-text {
        color: inherit;
    }

    .card.button-card i {
        transition: color 0.3s ease-in-out;
    }

    .card.button-card:hover i {
        color: #a46f4c;
    }

    .offcanvas {
        width: 250px;
    }

    .offcanvas-header {
        background-color: #8b5e3c;
        color: #fff;
    }

    .navbar {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>

@endsection
