<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Recipe;
use App\Models\Step;
use App\Models\StepCompletion;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PurchaseController extends Controller
{
    /** POST /recipe-api/purchase  body: {"recipe_id": 1} */
    public function store(Request $request)
    {
        $data = $request->validate([
            'recipe_id' => ['required', 'integer', 'exists:recipes,id'],
        ]);

        $recipe = Recipe::whereNull('deleted_at')->find($data['recipe_id']);
        if (!$recipe) {
            return response()->json(['message' => 'Recipe not found'], 404);
        }

        // Уже куплено
        $exists = Purchase::where('user_id', $request->user()->id)
            ->where('recipe_id', $recipe->id)
            ->where('status', 'paid')
            ->exists();
        if ($exists) {
            return response()->json(['message' => 'Recipe already purchased'], 409);
        }

        // Бесплатный — сразу paid
        if ((float) $recipe->price <= 0) {
            $purchase = Purchase::create([
                'user_id' => $request->user()->id,
                'recipe_id' => $recipe->id,
                'total_amount' => 0,
                'status' => 'paid',
                'paid_at' => Carbon::now(),
                'expires_at' => null,
            ]);

            return response()->json([
                'purchase_id' => $purchase->id,
                'status' => 'paid',
                'payment_link' => null,
            ], 201);
        }

        $purchase = Purchase::create([
            'user_id' => $request->user()->id,
            'recipe_id' => $recipe->id,
            'total_amount' => $recipe->price,
            'status' => 'pending',
            'expires_at' => Carbon::now()->addMinute(), // 1 минута по ТЗ
        ]);

        $payUrl = url('/pay/'.$purchase->id.'?token='.md5((string) $purchase->id));

        return response()->json([
            'purchase_id' => $purchase->id,
            'status' => 'pending',
            'payment_link' => $payUrl,
        ], 201);
    }

    public function index(Request $request)
    {
        $items = Purchase::with('recipe')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Purchase $p) => [
                'id' => $p->id,
                'status' => $p->status,
                'total_amount' => (float) $p->total_amount,
                'recipe' => $p->recipe ? [
                    'id' => $p->recipe->id,
                    'title' => $p->recipe->title,
                ] : null,
                'payment_link' => $p->status === 'pending'
                    ? url('/pay/'.$p->id.'?token='.md5((string) $p->id))
                    : null,
                'created_at' => $p->created_at?->toISOString(),
            ]);

        return response()->json($items);
    }

    public function show(Request $request, int $id)
    {
        $p = Purchase::with('recipe')->where('user_id', $request->user()->id)->find($id);
        if (!$p) {
            return response()->json(['message' => 'Purchase not found'], 404);
        }

        return response()->json([
            'id' => $p->id,
            'status' => $p->status,
            'total_amount' => (float) $p->total_amount,
            'recipe' => $p->recipe,
            'expires_at' => $p->expires_at?->toISOString(),
            'paid_at' => $p->paid_at?->toISOString(),
        ]);
    }

    public function progress(Request $request, int $id)
    {
        $p = Purchase::where('user_id', $request->user()->id)->find($id);
        if (!$p || $p->status !== 'paid') {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        $total = Step::where('recipe_id', $p->recipe_id)->count();
        $completed = StepCompletion::where('user_id', $request->user()->id)
            ->where('recipe_id', $p->recipe_id)
            ->where('completed', true)
            ->count();

        return response()->json([
            'purchase_id' => $p->id,
            'recipe_id' => $p->recipe_id,
            'total_steps' => $total,
            'completed_steps' => $completed,
        ]);
    }

    public function completeStep(Request $request, int $stepId)
    {
        $data = $request->validate([
            'recipe_id' => ['required', 'integer'],
            'completed' => ['required', 'boolean'],
        ]);

        $step = Step::where('id', $stepId)->where('recipe_id', $data['recipe_id'])->first();
        if (!$step) {
            return response()->json(['message' => 'Step not found'], 404);
        }

        $paid = Purchase::where('user_id', $request->user()->id)
            ->where('recipe_id', $data['recipe_id'])
            ->where('status', 'paid')
            ->exists();

        $recipe = Recipe::find($data['recipe_id']);
        if (!$paid && $recipe && (float) $recipe->price > 0) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        StepCompletion::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'recipe_id' => $data['recipe_id'],
                'step_id' => $stepId,
            ],
            ['completed' => $data['completed']]
        );

        return response()->json(['success' => true]);
    }
}
