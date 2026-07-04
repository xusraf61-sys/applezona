<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        if(!$cart) {
            return redirect()->back()->with('error', 'Savat bo`sh!');
        }

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            foreach ($cart as $item) {
                $totalPrice += $item['price'] * $item['quantity'];
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'full_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                'phone' => Auth::user()->phone,
                'address' => $request->address ?? 'Manzil ko`rsatilmagan',
                'total_price' => $totalPrice,
                'status' => 'pending',
                'payment_method' => 'cash'
            ]);

            foreach ($cart as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
            }

            session()->forget('cart');
            DB::commit();

            return redirect()->route('home')->with('success', 'Buyurtmangiz qabul qilindi!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage());
        }
    }
}
