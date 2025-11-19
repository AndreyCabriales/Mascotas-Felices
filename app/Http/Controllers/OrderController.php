<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = OrderItem::orderBy('created_at', 'desc')->paginate(15);
        $order = Order::with(['user', 'items.product'])->orderBy('created_at', 'desc')->paginate(15);
        return view('orders.index', compact('order','orders'));
    }

    public function create()
    {
        $clients = \App\Models\User::all();
        $products = Product::all();
        return view('orders.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $product = Product::findOrFail($request->product_id);
            $total = $request->quantity * $request->unit_price;

            $order = Order::create([
                'user_id'        => $request->user_id,
                'total'          => $total,
                'status'         => 'Pendiente',
                'payment_method' => null,
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'price'      => $request->unit_price,
                'quantity'   => $request->quantity,
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Venta registrada correctamente.');
    }

    public function show(Order $order)
{
    // Verifica que el usuario autenticado sea el propietario de la orden
    if (Auth::id() !== $order->user_id) {
        abort(403, 'No tienes permiso para ver esta orden.');
    }

    $order->load(['user', 'items.product']);
    return view('orders.show', compact('order'));
}

    public function payment(Order $order)
    {
        if (Auth::id() !== $order->user_id && (Auth::user()->is_admin ?? false) === false) {
            abort(403);
        }

        $methods = [
            'tarjeta' => 'Tarjeta (prueba)',
            'transferencia' => 'Transferencia bancaria',
            'efectivo' => 'Efectivo / Contra entrega',
        ];

        return view('orders.payment', compact('order', 'methods'));
    }

    public function pay(Request $request, Order $order)
    {
        if (Auth::id() !== $order->user_id && (Auth::user()->is_admin ?? false) === false) {
            abort(403);
        }

        $request->validate([
            'payment_method' => 'required|string',
        ]);

        $order->payment_method = $request->payment_method;
        $order->status = 'Pagado';
        $order->paid_at = now();
        $order->save();

        return redirect()->route('orders.track', $order->id)
                 ->with('success', 'Pago registrado correctamente.');
    }

    public function track($id)
    {
        $methods = [
            'efectivo' => 'Efectivo',
            'tarjeta'  => 'Tarjeta de crédito o débito',
            'paypal'   => 'PayPal',
            'transferencia' => 'Transferencia bancaria',
        ];
        $order = Order::with('items.product')->findOrFail($id);
        return view('orders.track', compact('order','methods'));
    }
}
