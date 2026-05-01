@extends('contents.Design')

@section('title', 'Add Drinks')

@section('contents')
<body>
    <div class="container mt-5">
        <h1 class="text-center">Add New Drink</h1>

        <!-- แสดงข้อความเมื่อเพิ่มข้อมูลสำเร็จ -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- แสดงข้อความเมื่อมีข้อผิดพลาด -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('drinks.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Drink Name:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price:</label>
                <input type="number" step="0.01" id="price" name="price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description:</label>
                <textarea id="description" name="description" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stock:</label>
                <input type="number" id="stock" name="stock" min="0" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-brown">Add Drink</button>
            <a href="{{ url('/welcome') }}" class="btn btn-warning">Back to Menu</a>
        </form>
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

        .btn-brown:hover {
            background-color: #a46f4c;
        }

        .alert {
            margin-top: 20px;
        }
    </style>
</body>
@endsection
