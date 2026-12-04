<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class WebhookController extends Controller
{
    /**
     * POST /webhook
     * Body: { "purchase_id": "md5hash", "status": "paid" }
     * purchase_id приходит как MD5 от реального id заказа
     */
    public function handle(Request $request)
    {
        $request->validate([
            'purchase_id' => ['required', 'string'],
            'status' => ['required', 'string'],
        ]);

        $md5Hash = $request->purchase_id;
        $status = $request->status;

        // Ищем заказ, у которого md5(id) === пришедшему hash
        $purchase = Purchase::all()->first(function ($p) use ($md5Hash) {
            return md5((string) $p->id) === $md5Hash;
        });

        if (!$purchase) {
            return response()->json(['message' => 'Purchase not found'], 404);
        }

        // Уже оплачен
        if ($purchase->status === 'paid') {
            return response()->json(['message' => 'Recipe already purchased'], 409);
        }

        // Ошибка оплаты — повторно купить нельзя
        if ($purchase->status === 'failed') {
            return response()->json([
                'message' => 'You cannot purchase an order if a payment error occurs',
            ], 408);
        }

        // Время вышло
        if ($purchase->expires_at && Carbon::now()->greaterThan($purchase->expires_at)) {
            $purchase->update(['status' => 'expired']);
            return response()->json(['message' => 'Time is left'], 419);
        }

        // Здесь можно проверить карту, но по заданию валидная только 123456789
        // (проверка карты обычно на стороне платёжки, здесь принимаем status)

        if ($status === 'paid') {
            $purchase->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            return response()->json(['message' => 'Success']);
        }

        // Любой другой статус считаем ошибкой
        $purchase->update(['status' => 'failed']);

        return response()->json(['message' => 'Success']);
    }
}
