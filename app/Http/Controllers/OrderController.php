<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('user','product')->orderBy('created_at', 'desc')->paginate(15);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            $clients = \App\Models\User::all();
            $products = \App\Models\Product::all();
            return view('orders.create', compact('clients','products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users',
            'product_id' => 'required|exists:products',
            'quantity' => 'required|integer|max:3',
            'unit_price' => 'required|integer',
            'price' => 'required|integer',
        ]);

        Order::create($request->all());

        return redirect()->route('orders.index')
            ->with('success', 'Producto creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return view('orders.show',compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $clients = \App\Models\User::all();
        $products = \App\Models\Product::all();
        return view('orders.edit', compact('clients', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'user_id' => 'required|exists:users',
            'product_id' => 'required|exists:products',
            'quantity' => 'required|integer|max:3',
            'unit_price' => 'required|integer',
            'price' => 'required|integer',
        ]);

        $order->update($request->all());

        return redirect()->route('orders.index')->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('products.index')->with('success', 'Producto eliminado correctamente.');
    }
}
