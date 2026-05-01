<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class PaymentController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('contents.Payment', compact('products'));
    }

    public function store(Request $request)
{
    $products = $request->input('products');
    
    $selectedProducts = [];
    $outOfStock = []; // สินค้าที่หมดสต็อก

    foreach ($products as $productData) {
        $product = json_decode(json_encode($productData));
        $productModel = Product::find($product->id);
        
        // ตรวจสอบว่า stock เพียงพอหรือไม่
        if ($productModel->stock < $product->quantity) {
            $outOfStock[] = $productModel->name; // เก็บชื่อสินค้าที่หมดสต็อก
            continue; // ข้ามไปยังสินค้าตัวถัดไป
        }

        // ลดจำนวน stock
        $productModel->stock -= $product->quantity;
        $productModel->save(); // บันทึกการเปลี่ยนแปลงในฐานข้อมูล
        
        $selectedProducts[] = [
            'id' => $product->id,
            'quantity' => $product->quantity,
            'name' => $productModel->name,
            'price' => $productModel->price,
        ];
    }

    // ตรวจสอบว่ามีสินค้าที่หมดสต็อกหรือไม่
    if (!empty($outOfStock)) {
        return response()->json([
            'success' => false,
            'message' => 'สินค้าไม่พอ: ' . implode(', ', $outOfStock),
        ]);
    }

    $totalPrice = array_reduce($selectedProducts, function($sum, $item) {
        return $sum + ($item['price'] * $item['quantity']);
    }, 0);

    session(['selectedProducts' => $selectedProducts, 'totalPrice' => $totalPrice]);

    return response()->json([
        'success' => true,
        'redirect_url' => route('bill.show')
    ]);
    }


    public function showBill()
    {
        $selectedProducts = session('selectedProducts', []);
        $totalPrice = session('totalPrice', 0);
        
        return view('contents.Bill', compact('selectedProducts', 'totalPrice'));
    }
}

