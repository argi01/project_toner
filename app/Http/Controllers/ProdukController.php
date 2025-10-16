<?php namespace App\Http\Controllers; use App\Models\Produk; use Illuminate\Http\Request; 

class ProdukController extends Controller 
{
     public function index() {
    $produk = Produk::all();
    return view('produk.index', compact('produk'));
}

    public function create() { 
        return view('produk.create'); 
    } 
    public function store(Request $request) { 
        $produk = new Produk(); 
        $produk->nama = $request->nama; 
        $produk->kode = $request->kode; 
        $produk->tipe_printer = 
        $request->tipe_printer; 
        $produk->harga = $request->harga; 
        $produk->stok = $request->stok; 
        $produk->save(); return redirect('/produk'); 
    }
}