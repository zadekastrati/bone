<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class MetaPixelEventsTest extends TestCase
{
    use RefreshDatabase;

    private function makeProductWithVariant(): array
    {
        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category-'.uniqid(),
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'The Scrunch Leggings',
            'slug' => 'the-scrunch-leggings-'.uniqid(),
            'price' => '42.00',
            'is_active' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'color' => 'Black',
            'size' => 'S',
            'sku' => 'THE-SCRUNCH-LEGGINGS-BLA-S',
            'stock_quantity' => 10,
        ]);

        return [$category, $product, $variant];
    }

    public function test_view_content_fires_on_the_product_page_with_catalog_matching_ids(): void
    {
        config(['services.meta_pixel.id' => '1582989499361671']);
        [$category, $product] = $this->makeProductWithVariant();

        $this->get(route('shop.product', [$category, $product]))
            ->assertOk()
            ->assertSee("fbq('track', 'ViewContent'", false)
            ->assertSee(strtoupper($product->slug), false)
            ->assertSee("content_type: 'product_group'", false)
            ->assertSee('The Scrunch Leggings', false)
            ->assertSee('value: 42.00', false)
            ->assertSee("currency: 'EUR'", false);
    }

    public function test_view_content_is_absent_when_pixel_is_not_configured(): void
    {
        config(['services.meta_pixel.id' => null]);
        [$category, $product] = $this->makeProductWithVariant();

        $this->get(route('shop.product', [$category, $product]))
            ->assertOk()
            ->assertDontSee('ViewContent', false);
    }

    public function test_ga4_view_item_and_add_to_cart_fire_on_the_product_page(): void
    {
        config(['services.google_analytics.measurement_id' => 'G-K8M211L8J8']);
        [$category, $product] = $this->makeProductWithVariant();

        $this->get(route('shop.product', [$category, $product]))
            ->assertOk()
            ->assertSee("gtag('event', 'view_item'", false)
            ->assertSee(strtoupper($product->slug), false)
            ->assertSee("gtag('event', 'add_to_cart'", false)
            ->assertSee('The Scrunch Leggings', false)
            ->assertSee("currency: 'EUR'", false);
    }

    public function test_ga4_events_are_absent_when_measurement_id_is_not_configured(): void
    {
        config(['services.google_analytics.measurement_id' => null]);
        [$category, $product] = $this->makeProductWithVariant();

        $this->get(route('shop.product', [$category, $product]))
            ->assertOk()
            ->assertDontSee('view_item', false)
            ->assertDontSee('add_to_cart', false);
    }

    public function test_initiate_checkout_and_begin_checkout_fire_on_the_checkout_page(): void
    {
        config([
            'services.meta_pixel.id' => '1582989499361671',
            'services.google_analytics.measurement_id' => 'G-K8M211L8J8',
        ]);
        [, , $variant] = $this->makeProductWithVariant();

        $this->withSession(['store_cart' => [$variant->id => 3]])
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee("fbq('track', 'InitiateCheckout'", false)
            ->assertSee('num_items: 3', false)
            ->assertSee('value: 126.00', false)
            ->assertSee("gtag('event', 'begin_checkout'", false)
            ->assertSee($variant->sku, false)
            ->assertSee("currency: 'EUR'", false);
    }

    public function test_adding_to_cart_returns_the_sku_and_value_needed_for_the_add_to_cart_pixel(): void
    {
        [, , $variant] = $this->makeProductWithVariant();

        $response = $this->postJson(route('cart.store'), [
            'product_id' => $variant->product_id,
            'color' => $variant->color,
            'size' => $variant->size,
            'quantity' => 2,
        ]);

        $response->assertOk()->assertJson([
            'sku' => 'THE-SCRUNCH-LEGGINGS-BLA-S',
            'quantity' => 2,
            'value' => '84.00',
        ]);
    }

    private function makeOrderWithItems(): Order
    {
        $order = Order::create([
            'guest_email' => 'jane@example.com',
            'status' => 'confirmed',
            'payment_method' => 'cash_on_delivery',
            'payment_status' => 'paid',
            'shipping_first_name' => 'Jane',
            'shipping_last_name' => 'Doe',
            'shipping_street' => 'Test street',
            'shipping_building' => '1',
            'shipping_phone' => '044123456',
            'shipping_city' => 'Pristina',
            'shipping_postal_code' => '10000',
            'shipping_country' => 'XK',
            'subtotal' => '106.00',
            'discount_amount' => '0.00',
            'shipping_amount' => '3.00',
            'total' => '109.00',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_name' => 'The Scrunch Leggings',
            'color' => 'Black',
            'size' => 'S',
            'sku' => 'THE-SCRUNCH-LEGGINGS-BLA-S',
            'quantity' => 1,
            'unit_price' => '42.00',
            'line_total' => '42.00',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_name' => 'The Core Tank',
            'color' => 'Taupe',
            'size' => 'M',
            'sku' => 'THE-CORE-TANK-TAU-M',
            'quantity' => 2,
            'unit_price' => '32.00',
            'line_total' => '64.00',
        ]);

        return $order;
    }

    public function test_purchase_fires_on_the_confirmation_page_with_catalog_matching_skus_and_no_shipping_in_value(): void
    {
        config(['services.meta_pixel.id' => '1582989499361671']);
        $order = $this->makeOrderWithItems();

        $url = URL::signedRoute('orders.guest-confirmation', ['order' => $order]);

        $this->withSession(['success' => 'Order placed.'])
            ->get($url)
            ->assertOk()
            ->assertSee("fbq('track', 'Purchase'", false)
            ->assertSee('THE-SCRUNCH-LEGGINGS-BLA-S', false)
            ->assertSee('THE-CORE-TANK-TAU-M', false)
            // Products only (106.00), never the 109.00 that includes shipping.
            ->assertSee('value: 106.00', false)
            ->assertSee($order->order_number, false)
            ->assertSee("currency: 'EUR'", false);
    }

    public function test_purchase_does_not_fire_again_on_a_later_visit_without_the_success_flash(): void
    {
        config(['services.meta_pixel.id' => '1582989499361671']);
        $order = $this->makeOrderWithItems();

        $url = URL::signedRoute('orders.guest-confirmation', ['order' => $order]);

        $this->get($url)
            ->assertOk()
            ->assertDontSee('Purchase', false);
    }

    public function test_ga4_purchase_fires_on_the_confirmation_page_with_the_transaction_id_and_items(): void
    {
        config(['services.google_analytics.measurement_id' => 'G-K8M211L8J8']);
        $order = $this->makeOrderWithItems();

        $url = URL::signedRoute('orders.guest-confirmation', ['order' => $order]);

        $this->withSession(['success' => 'Order placed.'])
            ->get($url)
            ->assertOk()
            ->assertSee("gtag('event', 'purchase'", false)
            ->assertSee("transaction_id: \"{$order->order_number}\"", false)
            ->assertSee('value: 106.00', false)
            ->assertSee('shipping: 3.00', false)
            ->assertSee('THE-SCRUNCH-LEGGINGS-BLA-S', false)
            ->assertSee('THE-CORE-TANK-TAU-M', false);
    }

    public function test_ga4_purchase_does_not_fire_again_on_a_later_visit_without_the_success_flash(): void
    {
        config(['services.google_analytics.measurement_id' => 'G-K8M211L8J8']);
        $order = $this->makeOrderWithItems();

        $url = URL::signedRoute('orders.guest-confirmation', ['order' => $order]);

        $this->get($url)
            ->assertOk()
            ->assertDontSee('purchase', false);
    }
}
