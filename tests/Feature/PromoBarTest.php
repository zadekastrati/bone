<?php

namespace Tests\Feature;

use Tests\TestCase;

class PromoBarTest extends TestCase
{
    public function test_the_homepage_shows_the_new_collection_announcement(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('New collection just dropped');
    }

    public function test_the_homepage_shows_the_configured_free_shipping_threshold(): void
    {
        config(['store.shipping.free_over' => '59.00']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Free shipping on orders over');

        $html = $this->get(route('home'))->getContent();
        $this->assertStringContainsString('€59', $html);
        $this->assertStringNotContainsString('€100', $html);
    }
}
