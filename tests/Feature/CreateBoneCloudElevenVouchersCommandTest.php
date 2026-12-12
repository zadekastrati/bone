<?php

namespace Tests\Feature;

use App\Models\DiscountCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateBoneCloudElevenVouchersCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_all_134_codes_with_the_right_percentages_and_expiry(): void
    {
        $this->artisan('vouchers:create-bone-cloud-eleven')->assertSuccessful();

        $this->assertSame(134, DiscountCode::query()->count());
        $this->assertSame(134, DiscountCode::query()->distinct()->count('code'));

        // A named guest: one 20% "personal" code, three 15% "gift" codes.
        $this->assertSame(20, DiscountCode::query()->where('code', 'VLERA20')->value('percent_off'));
        $this->assertSame(15, DiscountCode::query()->where('code', 'VLERA15A')->value('percent_off'));
        $this->assertSame(15, DiscountCode::query()->where('code', 'VLERA15B')->value('percent_off'));
        $this->assertSame(15, DiscountCode::query()->where('code', 'VLERA15C')->value('percent_off'));

        // Multi-word name stays intact as the label.
        $this->assertSame('Dhurata Lipovica', DiscountCode::query()->where('code', 'DHURATA20')->value('label'));

        // Numbered batches, first and last of each range.
        $this->assertTrue(DiscountCode::query()->where('code', 'CLOUDELEVEN01')->exists());
        $this->assertTrue(DiscountCode::query()->where('code', 'CLOUDELEVEN50')->exists());
        $this->assertSame(20, DiscountCode::query()->where('code', 'CLOUDELEVEN01')->value('percent_off'));

        $this->assertTrue(DiscountCode::query()->where('code', 'GUEST1-20')->exists());
        $this->assertTrue(DiscountCode::query()->where('code', 'GUEST6-15C')->exists());

        // Every single code: single-use, no reuse, expires 2028-01-01, no start restriction.
        $codes = DiscountCode::query()->get();
        foreach ($codes as $code) {
            $this->assertFalse($code->unlimited_uses, "{$code->code} should be single-use");
            $this->assertNull($code->valid_from, "{$code->code} should have no start restriction");
            $this->assertNotNull($code->valid_until, "{$code->code} should have an expiry");
            $this->assertSame('2028-01-01', $code->valid_until->copy()->timezone(config('store.display_timezone'))->toDateString());
        }
    }

    public function test_dry_run_creates_nothing(): void
    {
        $this->artisan('vouchers:create-bone-cloud-eleven', ['--dry-run' => true])->assertSuccessful();

        $this->assertSame(0, DiscountCode::query()->count());
    }

    public function test_running_it_twice_never_duplicates_or_overwrites_existing_codes(): void
    {
        $this->artisan('vouchers:create-bone-cloud-eleven')->assertSuccessful();
        $this->artisan('vouchers:create-bone-cloud-eleven')->assertSuccessful();

        $this->assertSame(134, DiscountCode::query()->count());
    }

    public function test_it_never_touches_a_pre_existing_unrelated_code(): void
    {
        DiscountCode::create([
            'code' => 'FORTA',
            'label' => 'Forta - brand ambassador',
            'percent_off' => 15,
            'unlimited_uses' => true,
        ]);

        $this->artisan('vouchers:create-bone-cloud-eleven')->assertSuccessful();

        $forta = DiscountCode::query()->where('code', 'FORTA')->firstOrFail();
        $this->assertTrue($forta->unlimited_uses);
        $this->assertNull($forta->valid_until);
        $this->assertSame(135, DiscountCode::query()->count());
    }
}
