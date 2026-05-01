@extends('contents.Design')

@section('title', 'Edit Drink')

@section('contents')
    <div class="container mt-5">
        <h1 class="text-center mb-4">Edit Drink</h1>

        <form action="{{ route('drinks.update', $product->id) }}" method="POST" class="border p-4 rounded shadow">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4">{{ $product->description }}</textarea>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price (THB)</label>
                <input type="number" class="form-control" id="price" name="price" value="{{ $product->price }}" required>
            </div>
            <div class="mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="stock" name="stock" value="{{ $product->stock }}" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('drinks.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <style>
        body {
            background-color: #f8f9fa; /* เปลี่ยนสีพื้นหลัง */
            color: #343a40; /* เปลี่ยนสีข้อความ */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* ฟอนต์สวย */
        }

        h1 {
            color: #8b5e3c; /* เปลี่ยนสีหัวข้อ */
        }

        .form-control {
            border-radius: 5px; /* ทำให้มุมของ input ดูนุ่มนวล */
            border: 1px solid #ced4da; /* สีกรอบที่นุ่มนวล */
            transition: border-color 0.3s; /* เปลี่ยนสีกรอบเมื่อ hover */
        }

        .form-control:focus {
            border-color: #8b5e3c; /* สีกรอบเมื่ออยู่ในโฟกัส */
            box-shadow: 0 0 5px rgba(139, 94, 60, 0.5); /* เงาเมื่อโฟกัส */
        }

        .btn-primary {
            background-color: #8b5e3c; /* สีพื้นหลังของปุ่ม */
            border: none;
            transition: background-color 0.3s; /* การเปลี่ยนสีพื้นหลัง */
        }

        .btn-primary:hover {
            background-color: #6f4d31; /* เปลี่ยนสีเมื่อ hover */
        }

        .btn-secondary {
            background-color: #6c757d; /* สีพื้นหลังของปุ่ม Cancel */
            border: none;
            transition: background-color 0.3s;
        }

        .btn-secondary:hover {
            background-color: #5a6268; /* เปลี่ยนสีเมื่อ hover */
        }

        /* เพิ่มขอบและเงาให้กับฟอร์ม */
        form {
            background-color: #ffffff; /* สีพื้นหลังของฟอร์ม */
            border: 1px solid #ced4da; /* สีกรอบของฟอร์ม */
            border-radius: 8px; /* มุมของฟอร์ม */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* เงาของฟอร์ม */
        }
    </style>
@endsection
