<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MoreToExploreSliderTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(string $name, array $overrides = [], ?\DateTimeInterface $createdAt = null): Product
    {
        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category-'.uniqid(),
        ]);

        $product = Product::create(array_merge([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => 'test-product-'.uniqid(),
            'price' => '25.00',
            'is_active' => true,
        ], $overrides));

        if ($createdAt !== null) {
            $product->timestamps = false;
            $product->created_at = $createdAt;
            $product->save();
        }

        ProductVariant::create([
            'product_id' => $product->id,
            'color' => 'Black',
            'size' => 'M',
            'stock_quantity' => 5,
        ]);

        return $product;
    }

    public function test_more_to_explore_includes_old_products_not_just_the_most_recently_added(): void
    {
        $viewing = $this->makeProduct('Viewing Product');

        $oldProduct = $this->makeProduct('Old Product', [], now()->subYear());
        $newProduct = $this->makeProduct('Brand New Drop', [], now());

        $response = $this->get(route('shop.product', [$viewing->category, $viewing]));

        $response->assertOk();

        $slides = $response->viewData('relatedProductSlides');
        $slideProductIds = $slides->pluck('product.id')->unique();

        $this->assertTrue($slideProductIds->contains($oldProduct->id), 'An older product should still appear in the slider.');
        $this->assertTrue($slideProductIds->contains($newProduct->id), 'A newly added product should still appear in the slider.');
        $this->assertFalse($slideProductIds->contains($viewing->id), 'The product being viewed should not list itself.');
    }

    public function test_more_to_explore_never_shows_inactive_products(): void
    {
        $viewing = $this->makeProduct('Viewing Product');
        $inactive = $this->makeProduct('Hidden Product', ['is_active' => false]);

        $response = $this->get(route('shop.product', [$viewing->category, $viewing]));

        $slides = $response->viewData('relatedProductSlides');
        $this->assertFalse($slides->pluck('product.id')->unique()->contains($inactive->id));
    }
}
