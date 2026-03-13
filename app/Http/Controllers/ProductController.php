<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman utama untuk user (Home)
     */
    public function index()
    {
        $produk = Product::all();
        return view('home', compact('produk'));
    }

    /**
     * Menampilkan dashboard admin dengan proteksi Session manual
     */
    public function admin()
    {
        if (!Session::get('user') || Session::get('user')->role != 'admin') {
            return redirect('/')->with('error', 'Akses ditolak! Anda bukan admin.');
        }

        $produk = Product::all();
        return view('admin', compact('produk'));
    }

    /**
     * Menyimpan produk baru beserta upload gambar
     */
    public function store(Request $request)
    {
        if (!Session::get('user') || Session::get('user')->role != 'admin') {
            return redirect('/')->with('error', 'Tindakan tidak diizinkan.');
        }

        $request->validate([
            'nama'      => 'required',
            'deskripsi' => 'required',
            'foto'      => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $file = $request->file('foto');
        $namaFile = time() . '.' . $file->extension();
        $file->move(public_path('img'), $namaFile);

        Product::create([
            'nama_produk' => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'foto'        => $namaFile
        ]);

        return redirect('/admin')->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit produk
     */
    public function edit($id)
    {
        if (!Session::get('user') || Session::get('user')->role != 'admin') {
            return redirect('/')->with('error', 'Tindakan tidak diizinkan.');
        }

        $produk = Product::findOrFail($id);
        return view('editproduk', compact('produk'));
    }

    /**
     * Mengupdate data produk
     */
    public function update(Request $request, $id)
    {
        if (!Session::get('user') || Session::get('user')->role != 'admin') {
            return redirect('/')->with('error', 'Tindakan tidak diizinkan.');
        }

        $request->validate([
            'nama'      => 'required',
            'deskripsi' => 'required',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $produk = Product::findOrFail($id);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada sebelum upload yang baru
            $oldFilePath = public_path('img/' . $produk->foto);
            if (File::exists($oldFilePath)) {
                File::delete($oldFilePath);
            }

            $file = $request->file('foto');
            $namaFile = time() . '.' . $file->extension();
            $file->move(public_path('img'), $namaFile);
            $produk->foto = $namaFile;
        }

        $produk->nama_produk = $request->nama;
        $produk->deskripsi = $request->deskripsi;
        $produk->save();

        return redirect('/admin')->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Menghapus produk dan file gambarnya
     */
    public function destroy($id)
    {
        if (!Session::get('user') || Session::get('user')->role != 'admin') {
            return redirect('/')->with('error', 'Tindakan tidak diizinkan.');
        }

        $product = Product::findOrFail($id);
        
        $filePath = public_path('img/' . $product->foto);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $product->delete();
        
        return back()->with('success', 'Produk berhasil dihapus!');
    }
}