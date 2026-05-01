<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;


class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $productCount = Product::count(); // นับจำนวนสินค้าทั้งหมด
        return view('contents.Menu', compact('products', 'productCount'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $products = Product::where('name', 'LIKE', '%' . $query . '%')->get();
        $productCount = $products->count(); // นับจำนวนสินค้าที่ค้นหาได้
        return view('contents.Menu', compact('products', 'productCount'));
    }

    public function searchProduct(Request $request)
{
    // รับคำค้นหาจาก input
    $query = $request->get('query');

    // ค้นหาเครื่องดื่มในฐานข้อมูลตามคำค้นหา
    $products = Product::where('name', 'LIKE', '%' . $query . '%')->get();

    // ส่งข้อมูลไปยังหน้า Payment พร้อมกับ query ที่ผู้ใช้ค้นหา
    return view('contents.Payment', [
        'products' => $products,
        'query' => $query // ส่งคำค้นหาไปด้วย
    ]);
}


    public function create()
    {
        return view('contents.AddDrink');
    }

    // บันทึกข้อมูลเครื่องดื่มใหม่
    public function store(Request $request)
{
    // ตรวจสอบความถูกต้องของข้อมูล
    $validatedData = $request->validate([
        'name' => 'required|string|max:255|unique:products,name',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'stock' => 'required|integer|min:0',
       
    ]);

    
    // สร้างเครื่องดื่มใหม่
    Product::create($validatedData);

    // เปลี่ยนเส้นทางกลับไปหน้าอื่นหลังจากเพิ่มเสร็จ
    return redirect()->route('drinks.create')->with('success', 'Drink added successfully!');
}
public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('contents.EditDrink', compact('product')); // สร้าง view สำหรับแก้ไขข้อมูลเครื่องดื่ม
}

public function update(Request $request, $id)
{
    // ตรวจสอบความถูกต้องของข้อมูล
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'stock' => 'required|integer|min:0',
    ]);

    $product = Product::findOrFail($id);
    $product->update($validatedData);

    return redirect()->route('drinks.index')->with('success', 'Drink updated successfully!');
}

public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->route('drinks.index')->with('success', 'Drink deleted successfully!'); 
}

}
