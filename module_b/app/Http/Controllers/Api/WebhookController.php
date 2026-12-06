<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class WebhookController extends Controller
{
    /**
     * POST /recipe-api/webhook
     * purchase_id приходит как MD5 от реального id заказа.
     * Валидная карта в платёжке: 123456789 (обрабатывается на стороне pay-страницы).
     */
    public function handle(Request $request)
    {
        $data = $request->validate([
            'purchase_id' => ['required', 'string'],
            'status' => ['required', 'string', 'in:paid,failed'],
        ]);

        $md5 = $data['purchase_id'];
        $purchase = null;

        foreach (Purchase::query()->whereIn('status', ['pending', 'failed', 'expired'])->cursor() as $p) {
            if (md5((string) $p->id) === $md5) {
                $purchase = $p;
                break;
            }
        }

        // Фоллбек: поиск среди всех (на случай повторной оплаты)
        if (!$purchase) {
            foreach (Purchase::query()->cursor() as $p) {
                if (md5((string) $p->id) === $md5) {
                    $purchase = $p;
                    break;
                }
            }
        }

        if (!$purchase) {
            return response()->json(['message' => 'Purchase not found'], 404);
        }

        if ($purchase->status === 'paid') {
            return response()->json(['message' => 'Recipe already purchased'], 409);
        }

        if ($purchase->status === 'failed') {
            return response()->json([
                'message' => 'You cannot purchase an order if a payment error occurs',
            ], 408);
        }

        if ($purchase->expires_at && Carbon::now()->greaterThan($purchase->expires_at)) {
            $purchase->update(['status' => 'expired']);
            return response()->json(['message' => 'Time is left'], 419);
        }

        if ($data['status'] === 'paid') {
            $purchase->update([
                'status' => 'paid',
                'paid_at' => Carbon::now(),
            ]);
        } else {
            $purchase->update(['status' => 'failed']);
        }

        return response()->json(['message' => 'Success']);
    }
}
