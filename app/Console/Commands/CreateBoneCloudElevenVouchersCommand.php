<?php

namespace App\Console\Commands;

use App\Models\DiscountCode;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * One-off command for the BONÉ x Cloud Eleven collaboration/event voucher
 * batch (client PDF "bone x cloud CODES.pdf", Dec 2026). All 134 codes are
 * single-use, valid on a customer's first order only (same as every other
 * discount code), and expire 2028-01-01 per the client's own spec. The
 * per-person and numbered codes are generated here rather than typed out by
 * hand, to avoid transcription mistakes across 134 rows.
 */
class CreateBoneCloudElevenVouchersCommand extends Command
{
    protected $signature = 'vouchers:create-bone-cloud-eleven {--dry-run : Preview changes without writing anything}';

    protected $description = 'Create the BONÉ x Cloud Eleven collaboration voucher batch from the client PDF.';

    private const NAMED_GUESTS = [
        'VLERA' => 'Vlera',
        'ALKETA' => 'Alketa',
        'VALMIRA' => 'Valmira',
        'DINA' => 'Dina',
        'LEDINA' => 'Ledina',
        'MRIKA' => 'Mrika',
        'TEUTA' => 'Teuta',
        'DHURATA' => 'Dhurata Lipovica',
        'ADEA' => 'Adea',
        'TUBA' => 'Tuba',
        'BOENA' => 'Boena',
        'PAOLINA' => 'Paolina',
        'ERZA' => 'Erza',
        'ARIANNE' => 'Arianne',
        'LINDA' => 'Linda',
    ];

    private const CLOUD_ELEVEN_COUNT = 50;

    private const GUEST_PLACEHOLDER_COUNT = 6;

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $validUntil = Carbon::parse('2028-01-01 00:00:00', config('store.display_timezone'))->utc();

        $this->info($dryRun ? 'DRY RUN — no changes will be written.' : 'LIVE RUN — changes will be written now.');
        $this->line("Every code: single use, first order only, expires {$validUntil} (UTC).");
        $this->newLine();

        $rows = $this->buildRows();

        $created = 0;
        $skippedExisting = 0;

        foreach ($rows as $code => [$percent, $label]) {
            $existing = DiscountCode::query()->where('code', $code)->first();

            if ($existing !== null) {
                $this->warn("SKIPPING \"{$code}\": already exists (percent_off={$existing->percent_off}, label={$existing->label}).");
                $skippedExisting++;

                continue;
            }

            $this->line(sprintf('%s %s: %d%% off, label "%s"', $dryRun ? '[would create]' : '[creating]', $code, $percent, $label));

            if (! $dryRun) {
                DiscountCode::create([
                    'code' => $code,
                    'label' => $label,
                    'percent_off' => $percent,
                    'unlimited_uses' => false,
                    'valid_until' => $validUntil,
                ]);
            }

            $created++;
        }

        $this->newLine();
        $this->info("Codes created: {$created}");

        if ($skippedExisting > 0) {
            $this->warn("Already existed (skipped): {$skippedExisting}");
        }

        return self::SUCCESS;
    }

    /**
     * @return array<string, array{0: int, 1: string}> code => [percent_off, label]
     */
    private function buildRows(): array
    {
        $rows = [];

        foreach (self::NAMED_GUESTS as $prefix => $name) {
            $rows["{$prefix}20"] = [20, $name];

            foreach (['A', 'B', 'C'] as $suffix) {
                $rows["{$prefix}15{$suffix}"] = [15, $name];
            }
        }

        for ($i = 1; $i <= self::CLOUD_ELEVEN_COUNT; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $rows["CLOUDELEVEN{$num}"] = [20, 'Cloud Eleven'];
        }

        for ($i = 1; $i <= self::GUEST_PLACEHOLDER_COUNT; $i++) {
            $rows["GUEST{$i}-20"] = [20, "Guest {$i}"];

            foreach (['A', 'B', 'C'] as $suffix) {
                $rows["GUEST{$i}-15{$suffix}"] = [15, "Guest {$i}"];
            }
        }

        return $rows;
    }
}
