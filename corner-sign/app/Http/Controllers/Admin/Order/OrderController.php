<?php

namespace App\Http\Controllers\Admin\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class OrderController extends Controller
{
    public function orders(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $ordersList = Order::orderBy('id', 'desc')->get();
        // $activeOrders = Order::whereNotIn('status', ['Pending', 'Completed', 'Cancelled'])->orderBy('id', 'desc')->get();
        $activeOrders = Order::whereIn('status', ['Started', 'Signs Picked Up From Agent', 'Signs Placed For Open House', 'Approved By Agent', 'Signs Dropped Off To Agent'])->orderBy('id', 'desc')->get();
        $completedOrders = Order::where('status', 'Completed')->orderBy('id', 'desc')->get();
        return view('admin.orders.list', compact('ordersList', 'activeOrders', 'completedOrders'));
    }

    public function ordersDetail($id): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $orderId = Crypt::decrypt($id);
        $orderInfo = Order::find($orderId);

        return view('admin.orders.detail', compact('orderInfo'));
    }
}
