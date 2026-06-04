<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Melihat isi keranjang
    public function index(Request $request)
    {
        $carts = Cart::with('product')->where('user_id', $request->user()->id)->get();
        return response()->json(['keranjang_saya' => $carts]);
    }

    // Menambah barang ke keranjang
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        $existingCart = Cart::where('user_id', $request->user()->id)
                            ->where('product_id', $request->product_id)
                            ->first();

        if ($existingCart) {
            $existingCart->quantity += $request->quantity;
            $existingCart->save();
            return response()->json(['message' => 'Jumlah berhasil ditambahkan!', 'data' => $existingCart], 200);
        }

        $cart = Cart::create([
            'user_id' => $request->user()->id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity
        ]);

        return response()->json(['message' => 'Berhasil masuk keranjang!', 'data' => $cart], 201);
    }

    // FUNGSI UTAMA: Menghapus/Cancel barang dari keranjang
    public function destroy(Request $request, $id)
    {
        $cart = Cart::where('id', $id)->where('user_id', $request->user()->id)->first();
        
        if (!$cart) {
            return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        $cart->delete();
        return response()->json(['message' => 'Berhasil dihapus dari keranjang']);
    }
}