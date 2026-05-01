@extends('contents.Design')

@section('title', 'Payment')

@section('contents')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <h3>Select Products</h3>
            <form action="{{ route('Find.Product') }}" method="GET" class="d-flex mb-3">
                <input type="text" name="query" class="form-control search-bar" placeholder="ค้นหาเครื่องดื่ม..." value="{{ request()->get('query') }}">
                <button type="submit" class="btn btn-outline-primary btn-search ms-2">ค้นหา</button>
            </form>
            <div id="product-list">
                @foreach($products as $product)
                <div class="product-item">
                    <h5>{{ $product->name }}</h5>
                    <p>Price: {{ $product->price }} THB</p>
                    <input type="number" min="1" value="1" id="quantity-{{ $product->id }}" class="quantity-input">
                    <button class="btn btn-outline-brown select-product" data-id="{{ $product->id }}">Add to Cart</button>
                </div>
                @endforeach
            </div>
        </div>
        
        <div class="col-md-6">
            <h3>Selected Products</h3>
            <div id="selected-products" class="border p-3">
                <ul id="selected-list"></ul>
            </div>
            <button id="checkout-button" class="btn btn-brown mt-3" disabled>Proceed to Payment</button>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">กลับไปยังหน้าที่มา</a>
    </div>
</div>

<script>
    let selectedProducts = []; // เก็บสินค้าที่เลือก

    document.querySelectorAll('.select-product').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const quantityInput = document.getElementById(`quantity-${productId}`);
            const quantity = parseInt(quantityInput.value);

            const existingProductIndex = selectedProducts.findIndex(item => item.id == productId);

            if (existingProductIndex >= 0) {
                selectedProducts[existingProductIndex].quantity += quantity;
            } else {
                selectedProducts.push({ id: productId, quantity: quantity });
            }

            displaySelectedProducts();
        });
    });

    function displaySelectedProducts() {
        const selectedList = document.getElementById('selected-list');
        selectedList.innerHTML = ''; 

        selectedProducts.forEach((product, index) => {
            const listItem = document.createElement('li');
            listItem.innerText = `Product ID: ${product.id}, Quantity: ${product.quantity}`;

            const removeButton = document.createElement('button');
            removeButton.innerText = 'Remove';
            removeButton.classList.add('btn', 'btn-danger', 'btn-sm', 'ms-2');
            removeButton.addEventListener('click', function() {
                selectedProducts.splice(index, 1);
                displaySelectedProducts();
            });

            listItem.appendChild(removeButton);
            selectedList.appendChild(listItem);
        });

        document.getElementById('checkout-button').disabled = selectedProducts.length === 0;

        document.getElementById('checkout-button').onclick = function() {
        fetch('{{ route('payment.store') }}', {
            method: 'POST',
            headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ products: selectedProducts })
        })
        .then(response => response.json())
        .then(data => {
        if (data.success) {
            window.location.href = data.redirect_url; 
        } else {
            alert(data.message); // แสดง alert หากมีข้อผิดพลาด
        }
        })
        .catch(error => console.error('Error:', error));
        };

    }
</script>

<style>
    body {
        background-color: #faf9f7;
        color: #83360a;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .product-item {
        border: 1px solid #ccc;
        border-radius: 5px;
        padding: 10px;
        margin-bottom: 10px;
    }

    #selected-products {
        height: 200px;
        overflow-y: auto;
    }
</style>
@endsection
