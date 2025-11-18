<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $products = Product::with('provider')->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.products.index', compact('products'));
    }

        // nuevo método público para buscar / listar catálogo
    public function catalog(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $query = Product::query();

        if ($buscar !== '') {
            // dividir en palabras y buscar todas (cada palabra debe aparecer en el name)
            $words = preg_split('/\s+/', $buscar);

            $query->where(function($q) use ($words) {
                foreach ($words as $word) {
                    $q->where('name', 'LIKE', "%{$word}%");
                }
            });

            // si quieres buscar también en descripción, añade ->orWhere(...) dentro del closure con lógica apropiada
        }

        $products = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('carrito.agregar', compact('products', 'buscar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $providers = \App\Models\Provider::all();
        return view('admin.products.create', compact('providers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'required|string|max:100',
            'category' => 'required|string|max:30',
            'stock' => 'required|integer',
            'price' => 'required|numeric',
            'provider_id' => 'required|exists:providers,id',
        ]);

        Product::create($request->all());

        return redirect()->route('admin.products.index')->with('success', 'Producto creado correctamente.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $providers = \App\Models\Provider::all();
        return view('admin.products.edit', compact('product', 'providers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'required|string|max:100',
            'category' => 'required|string|max:30',
            'stock' => 'required|integer',
            'price' => 'required|numeric',
            'provider_id' => 'required|exists:providers,id',
        ]);

        $product->update($request->all());

        return redirect()->route('admin.products.index')->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Producto eliminado correctamente.');
    }
}
