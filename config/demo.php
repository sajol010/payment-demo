<?php

return [
    'products' => [
        'site-audit' => [
            'name' => 'Instant Site Audit',
            'amount' => 2900,
            'currency' => 'usd',
            'description' => 'One-time QA checkout to prove Stripe + PayPal card captures.',
            'features' => ['Card + Wallet payments', 'Webhook capture', 'Refund ready'],
        ],
        'subscription-consult' => [
            'name' => 'Subscription Demo',
            'amount' => 1900,
            'currency' => 'usd',
            'description' => 'Monthly billing flow with cancel + webhook visibility.',
            'features' => ['Stripe subscription', 'Webhook history', 'Status updates'],
        ],
        'priority-support' => [
            'name' => 'Priority Support Call',
            'amount' => 9900,
            'currency' => 'usd',
            'description' => 'High-touch example to show larger ticket handling.',
            'features' => ['Higher amounts', 'Refund showcase', 'Gateway comparison'],
        ],
    ],
    'subscription' => [
        'plan_name' => 'Creator Lab Monthly',
        'amount' => 1900,
        'currency' => 'usd',
        'stripe_price_id' => env('STRIPE_PRICE_ID'),
    ],
    'plans' => [
        [
            'key' => 'monthly',
            'name' => 'Growth Monthly',
            'amount' => 1900,
            'currency' => 'usd',
            'stripe_price_id' => env('STRIPE_PRICE_ID', 'price_monthly'),
            'interval' => 'Monthly',
        ],
        [
            'key' => 'yearly',
            'name' => 'Scale Yearly',
            'amount' => 19000,
            'currency' => 'usd',
            'stripe_price_id' => env('STRIPE_PRICE_ID_YEARLY', 'price_yearly'),
            'interval' => 'Yearly',
        ],
    ],
    'test_cards' => [
        ['label' => 'Standard approval', 'number' => '4242 4242 4242 4242', 'details' => 'Any future date, any CVC'],
        ['label' => '3D Secure', 'number' => '4000 0027 6000 3184', 'details' => 'Requires 3DS challenge'],
        ['label' => 'Decline', 'number' => '4000 0000 0000 9995', 'details' => 'Always fails'],
    ],
];
