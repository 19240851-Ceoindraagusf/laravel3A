<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

use Illuminate\view\View;

use Illuminate\Http\RedirectResponse;


class ProductController extends Controller
{
    public function index () : View
    {
        // Ini coding untuk ambil data ke mode yang namanya
        $products = Product::latest()->paginate(10);

        // Ini coding menuju interface dengan membawa data
        return view('products.index', compact('products'));
    }
    public function create(): View
    {
    #coding menuju tamilan form tampilan produk
    return view('products.tambahproduk');
    }

    public function store(Request $request): RedirectResponse
{
    // Ini untuk membuat validasi form
    $request->validate([
        'txtname' => 'required',
        'txtdeskripsi' => 'required|min:5',
        'txtstok' => 'required|numeric',
        'txtharga' => 'required|numeric'
    ]);

    // Simpan ke database
    Product::create([
        'title' => $request->txtname,
        'description' => $request->txtdeskripsi,
        'price' => $request->txtharga,
        'stock' => $request->txtstok
    ]);

    // Redirect dengan pesan sukses
    return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
}

    public function edit(string $id) : View
    {
        //Ini coding untuk ambil data ke model berdasarkan id (primary key)
        $products = Product::findOrFail($id);

         //Ini coding menuju interface sambil membawa data yang di ambil berdasarkan id
        return view('products.editproduk', compact('products'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
    // Ini untuk membuat validasi form
    $request->validate([
        'txtname' => 'required',
        'txtdeskripsi' => 'required|min:5',
        'txtstok' => 'required|numeric',
        'txtharga' => 'required|numeric'
    ]);

    //Menacari dulu data yang mau di edit ada atau tidak berdasarkan ID (primary key)
    $products = Product::findOrFail($id);

    // Simpan ke database
    $products->update([
        'title' => $request->txtname,
        'description' => $request->txtdeskripsi,
        'price' => $request->txtharga,
        'stock' => $request->txtstok
    ]);

    // Redirect ke halaman utama
    return redirect()->route('products.index');
    }
    
    public function destroy(string $id): RedirectResponse
    {
        //Cari data produkberdasarkan ID
        $products = Product::findOrFail($id);

        // Hapus data dari database
        $products->delete();

         //Kembali ke halaman index dengan pesan sukses
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}