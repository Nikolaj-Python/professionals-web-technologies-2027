<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Recipe;
use App\Models\Step;
use App\Models\StepCompletion;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PurchaseController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'recipe_id' => ['required', 'integer', 'exists:recipes,id'],
        ]);

        $recipe = Recipe::whereNull('deleted_at')->find($request->recipe_id);

        if (!$recipe) {
            return response()->json(['message' => 'Recipe not found'], 404);
        }

        if ((float) $recipe->price <= 0) {
            return response()->json(['message' => 'This recipe is free'], 400);
        }

        $user = $request->user();

        $already = Purchase::where('user_id', $user->id)
            ->where('recipe_id', $recipe->id)
            ->where('status', 'paid')
            ->exists();

        if ($already) {
            return response()->json(['message' => 'Recipe already purchased'], 409);
        }

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'recipe_id' => $recipe->id,
            'total_amount' => $recipe->price,
            'status' => 'pending',
            'expires_at' => Carbon::now()->addMinute(),
        ]);

        $webhookUrl = url('/api/webhook');
        $paymentLink = url("/public/pay?order_id={$purchase->id}&url=" . urlencode($webhookUrl));

        return response()->json([
            'purchase_id' => $purchase->id,
            'status' => $purchase->status,
            'payment_link' => $paymentLink,
            'expires_at' => $purchase->expires_at->toISOString(),
        ], 201);
    }

    public function index(Request $request)
    {
        $purchases = Purchase::with(['recipe.images'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(function ($p) {
                $default = $p->recipe?->defaultImage();

                return [
                    'id' => $p->id,
                    'recipe' => [
                        'id' => $p->recipe->id,
                        'title' => $p->recipe->title,
                        'price' => $p->recipe->price,
                        'default_image' => $default?->thumbnail ?? $default?->path,
                    ],
                    'total_amount' => $p->total_amount,
                    'status' => $p->status,
                    'paid_at' => $p->paid_at,
                    'expires_at' => $p->expires_at,
                    'created_at' => $p->created_at,
                ];
            });

        return response()->json($purchases);
    }

    public function show(Request $request, int $id)
    {
        $purchase = Purchase::with(['recipe.steps', 'recipe.images'])
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$purchase) {
            return response()->json(['message' => 'Purchase not found'], 404);
        }

        $completedIds = StepCompletion::where('purchase_id', $purchase->id)
            ->where('user_id', $request->user()->id)
            ->pluck('step_id')
            ->toArray();

        $recipe = $purchase->recipe;

        return response()->json([
            'id' => $purchase->id,
            'recipe' => [
                'id' => $recipe->id,
                'title' => $recipe->title,
                'description' => $recipe->description,
                'price' => $recipe->price,
                'difficulty' => $recipe->difficulty,
                'cooking_time' => $recipe->cooking_time,
                'formatted_time' => $recipe->formatted_time,
                'steps' => $recipe->steps->map(function ($step) use ($completedIds) {
                    $completed = in_array($step->id, $completedIds);
                    return [
                        'id' => $step->id,
                        'title' => $step->title,
                        'description' => $step->description,
                        'order' => $step->order,
                        'is_completed' => $completed,
                        'completed_at' => $completed
                            ? StepCompletion::where('step_id', $step->id)->value('completed_at')
                            : null,
                    ];
                }),
            ],
            'status' => $purchase->status,
            'paid_at' => $purchase->paid_at,
            'created_at' => $purchase->created_at,
        ]);
    }

    public function progress(Request $request, int $id)
    {
        $purchase = Purchase::with('recipe.steps')
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$purchase) {
            return response()->json(['message' => 'Purchase not found'], 404);
        }

        $steps = $purchase->recipe->steps;
        $completions = StepCompletion::where('purchase_id', $purchase->id)
            ->where('user_id', $request->user()->id)
            ->get()
            ->keyBy('step_id');

        return response()->json([
            'purchase_id' => $purchase->id,
            'recipe_id' => $purchase->recipe_id,
            'recipe_title' => $purchase->recipe->title,
            'total_steps' => $steps->count(),
            'completed_steps' => $completions->count(),
            'steps' => $steps->map(function ($s) use ($completions) {
                $comp = $completions->get($s->id);
                return [
                    'id' => $s->id,
                    'title' => $s->title,
                    'order' => $s->order,
                    'completed' => (bool) $comp,
                    'completed_at' => $comp?->completed_at,
                ];
            }),
        ]);
    }

    public function completeStep(Request $request, int $stepId)
    {
        $request->validate([
            'recipe_id' => ['required', 'integer'],
            'completed' => ['required', 'boolean'],
        ]);

        $user = $request->user();

        $purchase = Purchase::where('user_id', $user->id)
            ->where('recipe_id', $request->recipe_id)
            ->where('status', 'paid')
            ->first();

        if (!$purchase) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        $step = Step::where('id', $stepId)
            ->where('recipe_id', $request->recipe_id)
            ->first();

        if (!$step) {
            return response()->json(['message' => 'Step not found'], 404);
        }

        if ($request->boolean('completed')) {
            StepCompletion::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'step_id' => $step->id,
                    'purchase_id' => $purchase->id,
                ],
                ['completed_at' => now()]
            );
        } else {
            StepCompletion::where('user_id', $user->id)
                ->where('step_id', $step->id)
                ->where('purchase_id', $purchase->id)
                ->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Step marked as completed',
            'step' => [
                'id' => $step->id,
                'title' => $step->title,
                'completed' => $request->boolean('completed'),
                'completed_at' => $request->boolean('completed') ? now()->toISOString() : null,
            ],
        ]);
    }
}
