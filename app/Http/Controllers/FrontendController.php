<?php


namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class FrontendController extends Controller
{
    public function order(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1'
    ]);

    Order::create([
        'product_id' => $request->product_id,
        'user_id' => auth()->id(),
        'quantity' => $request->quantity
    ]);

    return back()->with('success', 'Added to orders!');
}
}
