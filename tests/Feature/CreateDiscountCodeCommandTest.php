<?php

namespace Tests\Feature;

use App\Models\DiscountCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateDiscountCodeCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_single_use_code_by_default(): void
    {
        $this->artisan('discount-codes:create', ['code' => 'forta', 'percent' => 15, '--label' => 'Forta'])
            ->assertSuccessful();

        $code = DiscountCode::query()->where('code', 'FORTA')->firstOrFail();
        $this->assertSame(15, $code->percent_off);
        $this->assertSame('Forta', $code->label);
        $this->assertFalse($code->unlimited_uses);
    }

    public function test_the_unlimited_flag_creates_a_reusable_code(): void
    {
        $this->artisan('discount-codes:create', ['code' => 'FORTA', 'percent' => 15, '--unlimited' => true])
            ->assertSuccessful();

        $code = DiscountCode::query()->where('code', 'FORTA')->firstOrFail();
        $this->assertTrue($code->unlimited_uses);
        $this->assertFalse($code->isUsed());
    }

    public function test_it_refuses_to_create_a_duplicate_code(): void
    {
        $this->artisan('discount-codes:create', ['code' => 'FORTA', 'percent' => 15])->assertSuccessful();

        $this->artisan('discount-codes:create', ['code' => 'forta', 'percent' => 20])
            ->assertFailed();

        $this->assertSame(1, DiscountCode::query()->count());
    }

    public function test_it_refuses_an_out_of_range_percent(): void
    {
        $this->artisan('discount-codes:create', ['code' => 'FORTA', 'percent' => 0])->assertFailed();
        $this->artisan('discount-codes:create', ['code' => 'FORTA', 'percent' => 101])->assertFailed();

        $this->assertSame(0, DiscountCode::query()->count());
    }
}
