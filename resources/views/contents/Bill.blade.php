@extends('contents.Design')

@section('title', 'Bill')

@section('contents')
<div class="container mt-5" id="bill-container">
    <h2 class="text-center mb-4">Cafe Bill</h2>
    <div class="bill-summary border p-4 rounded">
        <h3>Bill Summary</h3>
        <ul class="list-unstyled">
            @foreach($selectedProducts as $product)
            <li class="d-flex justify-content-between mb-2">
                <span>{{ $product['name'] }} ({{ $product['quantity'] }} x {{ $product['price'] }} THB)</span>
                <span>{{ $product['quantity'] * $product['price'] }} THB</span>
            </li>
            @endforeach
        </ul>
        <hr>
        <div class="d-flex justify-content-between">
            <h4>Total:</h4>
            <h4>{{ $totalPrice }} THB</h4>
        </div>
    </div>
    
    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ url('/welcome') }}" class="btn btn-secondary">Back to Menu</a>
        <button onclick="printBill()" class="btn btn-primary">Print Bill</button>
    </div>
</div>

<script>
    function printBill() {
        const printContents = document.getElementById('bill-container').innerHTML;
        const originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>

<style>
    body {
        background-color: #faf9f7;
        color: #333;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        max-width: 600px;
    }

    h2, h3 {
        color: #83360a;
    }

    .bill-summary {
        background-color: #fff;
        border: 1px solid #e1e1e1;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }

    .bill-summary ul li {
        font-size: 1.1rem;
        color: #555;
    }

    .btn-primary {
        background-color: #83360a;
        border-color: #83360a;
    }

    .btn-primary:hover {
        background-color: #a44e22;
        border-color: #a44e22;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }
</style>
@endsection
