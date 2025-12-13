<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Http\Requests\StoreorderRequest;
use App\Http\Requests\UpdateorderRequest;
use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil kategori beserta relasi produk
        $data['categories'] = Category::with('product')->get();
        $data['members'] = Member::all();

        return view('order.index')->with($data);
        // return dd($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua data pelanggan dari database
        $members = Member::all(); // sesuaikan dengan model dan nama tabel kamu

        // Kirim data ke view
        return view('order.create', compact('members'));
    }

    public function store(Request $request)
    {
        // validate incoming request
        try {
            $validated = $request->validate([
                'member_id' => 'required|exists:members,id',
                'order_payload' => 'required|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        }

        $payload = json_decode($validated['order_payload'], true);
        if (!$payload || empty($payload['items'])) {
            $msg = 'No items in order';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 400);
            }
            return redirect()->back()->with('error', $msg);
        }


        DB::beginTransaction();

        try {
            // create order
            $order = new Order();
            $order->invoice = 'INV' . time();
            $order->total = $payload['total'] ?? array_sum(array_column($payload['items'], 'price'));
            $order->user_id = Auth::id() ?? 1;
            $order->member_id = $validated['member_id'];
            $order->save();


            // create order details
            foreach ($payload['items'] as $item) {
                $detail = new OrderDetail();
                $detail->order_id = $order->id;
                $detail->product_id = $item['id'];
                $detail->quantity = $item['qty'];
                // store per-item total (qty * unitPrice)
                $detail->price = $item['price'];
                $detail->save();
            }

            DB::commit();

            return redirect()->route('order.print', $order->id)->with('success', 'Order created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            
            $msg = 'Failed to create order: ' . $e->getMessage();
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 500);
            }
            return redirect()->back()->with('error', $msg);
        }
    }

    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateorderRequest $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
    /**
     * Show printable invoice for the order and trigger print.
     */
    public function print(Order $order)
    {
        // load order details and customer
        $details = \App\Models\OrderDetail::where('order_id', $order->id)->get();
        // collect product ids and load products map
        $productIds = $details->pluck('product_id')->unique()->toArray();
        $products = \App\Models\Product::whereIn('id', $productIds)->get()->keyBy('id');

        return view('order.print', [
            'order'    => $order,
            'details'  => $details,
            'products' => $products,
        ]);
    }
}
