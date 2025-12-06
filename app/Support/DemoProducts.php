<?php

namespace App\Support;

class DemoProducts
{
    public static function all(): array
    {
        $dbProducts = \App\Models\Product::where('active', true)->get();
        if ($dbProducts->count()) {
            return $dbProducts->mapWithKeys(function ($product) {
                return [$product->key => [
                    'name' => $product->name,
                    'amount' => $product->amount,
                    'currency' => $product->currency,
                    'description' => $product->description,
                    'features' => $product->features ?? [],
                ]];
            })->toArray();
        }
        return config('demo.products', []);
    }

    public static function find(string $key): ?array
    {
        $products = self::all();
        return $products[$key] ?? null;
    }

    public static function subscription(): array
    {
        return config('demo.subscription', []);
    }

    public static function plans(): array
    {
        $plans = \App\Models\Plan::where('active', true)->get();
        if ($plans->count()) {
            return $plans->map(function ($plan) {
                return [
                    'key' => $plan->key,
                    'name' => $plan->name,
                    'amount' => $plan->amount,
                    'currency' => $plan->currency,
                    'interval' => $plan->interval,
                    'stripe_price_id' => $plan->stripe_price_id,
                ];
            })->toArray();
        }
        return config('demo.plans', []);
    }

    public static function testCards(): array
    {
        return config('demo.test_cards', []);
    }
}
