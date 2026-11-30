<?php

namespace App\Console\Commands;

use App\Models\DiscountCode;
use Illuminate\Console\Command;

class CreateDiscountCodeCommand extends Command
{
    protected $signature = 'discount-codes:create
        {code : The exact code customers will type, e.g. FORTA}
        {percent : Percent off the product subtotal this code gives}
        {--label= : Free-text note shown in the admin list, e.g. "Forta — brand ambassador"}
        {--unlimited : Allow this code to be used by many different customers instead of just once. First-order-only still applies per customer either way.}';

    protected $description = 'Create a single, specifically-named discount code (e.g. a brand ambassador code), instead of a random batch.';

    public function handle(): int
    {
        $code = strtoupper(trim((string) $this->argument('code')));
        $percent = (int) $this->argument('percent');
        $label = $this->option('label') ?: null;
        $unlimited = (bool) $this->option('unlimited');

        if ($code === '') {
            $this->error('Code cannot be empty.');

            return self::FAILURE;
        }

        if ($percent < 1 || $percent > 100) {
            $this->error('Percent must be between 1 and 100.');

            return self::FAILURE;
        }

        if (DiscountCode::query()->where('code', $code)->exists()) {
            $this->error("A discount code \"{$code}\" already exists.");

            return self::FAILURE;
        }

        DiscountCode::create([
            'code' => $code,
            'label' => $label,
            'percent_off' => $percent,
            'unlimited_uses' => $unlimited,
        ]);

        $this->info(sprintf(
            'Created code "%s": %d%% off, %s, first order only.',
            $code,
            $percent,
            $unlimited ? 'usable by any number of different customers' : 'single use',
        ));

        return self::SUCCESS;
    }
}
