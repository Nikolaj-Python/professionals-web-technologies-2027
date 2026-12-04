<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Purchase::with(['user', 'recipe'])
            ->latest()
            ->paginate(5);

        return view('admin.orders.index', compact('orders'));
    }

    public function destroy(Purchase $purchase)
    {
        // Удалять можно только при статусах «ошибка оплаты» и «истекло время»
        if (!in_array($purchase->status, ['failed', 'expired'])) {
            return back()->with('error', 'Удаление доступно только для заказов со статусом «ошибка оплаты» или «истекло время»');
        }

        $purchase->delete();
        return back()->with('success', 'Заказ удалён');
    }
}
