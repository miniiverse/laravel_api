<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Ambil semua produk.
     *
     * Endpoint ini mengembalikan seluruh data produk yang tersedia.
     */
    public function index()
    {
        $products = Product::all();
    
        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }

     /**
 * Ambil produk berdasarkan ID.
 *
 * Endpoint ini mengembalikan data produk sesuai dengan ID yang diberikan.
 */
    public function show($id)
    {
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status' => false,
            'message' => 'Product tidak ditemukan'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'data' => $product
    ]);
    }



    /**
 * Tambah produk baru.
 *
 * Endpoint ini digunakan untuk menambahkan data produk baru ke database.
 */
    public function store(Request $request)
    {
    $request->validate([
        'nama' => 'required',
        'deskripsi' => 'required',
        'harga' => 'required|numeric'
    ]);

    $product = Product::create($request->all());

    return response()->json([
        'status' => true,
        'message' => 'Product berhasil ditambahkan',
        'data' => $product
    ]);
    }


   /**
 * Update produk.
 *
 * Endpoint ini digunakan untuk memperbarui data produk berdasarkan ID.
 */
public function update(Request $request, $id)
    {
    $product = Product::find($id);
    if (!$product) {
        return response()->json([
            'status' => false,
            'message' => 'Product tidak ditemukan'
        ], 404);
    }

    $request->validate([
        'nama' => 'required',
        'deksripsi' => 'required',
        'harga' => 'required|numeric'
    ]);

    $product->update($request->all());
    return response()->json([
        'status' => true,
        'message' => 'Product berhasil diupdate',
        'data' => $product
    ]);
    }


    /**
 * Hapus produk.
 *
 * Endpoint ini digunakan untuk menghapus data produk berdasarkan ID.
 */
    public function destroy($id)
    {
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status' => false,
            'message' => 'Product tidak ditemukan'
        ], 404);
    }

    $product->delete();

    return response()->json([
        'status' => true,
        'message' => 'Product berhasil dihapus'
    ]);
    }

}
