@extends('contents.Design')

@section('title', 'View Menu')

@section('contents')
    <h1 class="text-center mb-4">All Drinks</h1>

    <!-- Toast -->
    @if(session('success'))
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <strong class="me-auto">Notification</strong>
                    <small>just now</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <form action="{{ route('search') }}" method="GET" class="d-flex">
            <input type="text" name="query" class="form-control search-bar" placeholder="ค้นหาเครื่องดื่ม...">
            <button type="submit" class="btn btn-outline-primary btn-search ms-2">ค้นหา</button>
        </form>
        <div class="d-flex align-items-center">
            <span class="badge badge-count ms-2 me-3">จำนวนเมนูทั้งหมด: {{ $productCount }}</span>
            <a href="{{route('payment.index')}}" class="btn btn-outline-primary btn-purchase">Payment</a>
            <a href="{{ url('/welcome') }}" role="button" class="btn btn-outline-secondary btn-back ms-2">Back</a>
        </div>
    </div>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-6 col-md-3 mb-4">
                <div class="card shadow-sm product-card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ $product->description }}</p>
                        <p class="card-text"><strong>Price: {{ number_format($product->price, 2) }} THB</strong></p>
                        <p class="card-text"><small class="text-muted">Stock: {{ $product->stock }}</small></p>
                        <a href="{{ route('drinks.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('drinks.destroy', $product->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('คุณแน่ใจว่าจะลบสินค้านี้?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        // เริ่มต้น Toasts หลังจากโหลดหน้า
        var toastElList = [].slice.call(document.querySelectorAll('.toast'))
        var toastList = toastElList.map(function (toastEl) {
            return new bootstrap.Toast(toastEl)
        })

        // แสดง Toasts
        if (document.getElementById('liveToast')) {
            toastList.forEach(toast => toast.show());
        }
    </script>

    <style>
        /* ... (your existing styles) ... */
    </style>
@endsection
