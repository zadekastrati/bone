<?php

namespace Tests\Feature;

use App\Models\SitePage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_the_migration_seeds_exactly_the_three_expected_pages_with_content(): void
    {
        $pages = SitePage::query()->pluck('content_en', 'key');

        $this->assertSame(['about', 'returns', 'terms'], $pages->keys()->sort()->values()->toArray());

        foreach ($pages as $key => $content) {
            $this->assertNotEmpty($content, "{$key} should have seeded English content");
        }

        $this->assertSame(3, SitePage::query()->whereNotNull('content_sq')->count());
    }

    public function test_about_page_renders_the_database_content(): void
    {
        $page = SitePage::query()->where('key', 'about')->firstOrFail();
        $page->update(['content_en' => '<p>Custom about text for the test.</p>']);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Custom about text for the test.', false);
    }

    public function test_terms_page_renders_the_database_content(): void
    {
        $page = SitePage::query()->where('key', 'terms')->firstOrFail();
        $page->update(['content_en' => '<section><h2>Custom Terms Heading</h2></section>']);

        $this->get(route('terms'))
            ->assertOk()
            ->assertSee('Custom Terms Heading');
    }

    public function test_returns_page_renders_the_database_content(): void
    {
        $page = SitePage::query()->where('key', 'returns')->firstOrFail();
        $page->update(['content_en' => '<section><h2>Custom Returns Heading</h2></section>']);

        $this->get(route('returns'))
            ->assertOk()
            ->assertSee('Custom Returns Heading');
    }

    public function test_albanian_locale_sees_the_albanian_content(): void
    {
        $page = SitePage::query()->where('key', 'about')->firstOrFail();
        $page->update(['content_sq' => '<p>Teksti shqip i testit.</p>']);

        $this->withSession(['locale' => 'sq'])
            ->get(route('about'))
            ->assertOk()
            ->assertSee('Teksti shqip i testit.', false)
            ->assertDontSee(strip_tags($page->content_en));
    }

    public function test_albanian_locale_falls_back_to_english_when_no_translation_exists(): void
    {
        $page = SitePage::query()->where('key', 'returns')->firstOrFail();
        $page->update(['content_en' => '<p>English only fallback text.</p>', 'content_sq' => null]);

        $this->withSession(['locale' => 'sq'])
            ->get(route('returns'))
            ->assertOk()
            ->assertSee('English only fallback text.', false);
    }

    public function test_guests_and_non_admins_cannot_view_or_edit_site_pages(): void
    {
        $page = SitePage::query()->where('key', 'about')->firstOrFail();
        $customer = User::factory()->create(['role' => 'user']);

        $this->get(route('admin.site-pages.index'))->assertRedirect(route('login'));
        $this->get(route('admin.site-pages.edit', $page))->assertRedirect(route('login'));

        $this->actingAs($customer)->get(route('admin.site-pages.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.site-pages.edit', $page))->assertForbidden();
        $this->actingAs($customer)
            ->put(route('admin.site-pages.update', $page), ['content_en' => '<p>Hacked</p>'])
            ->assertForbidden();

        $this->assertStringNotContainsString('Hacked', $page->fresh()->content_en);
    }

    public function test_admin_can_view_the_index_and_edit_pages(): void
    {
        $page = SitePage::query()->where('key', 'about')->firstOrFail();

        $this->actingAs($this->makeAdmin())->get(route('admin.site-pages.index'))->assertOk();
        $this->actingAs($this->makeAdmin())->get(route('admin.site-pages.edit', $page))->assertOk();
    }

    public function test_admin_can_update_a_pages_content_and_it_shows_up_live(): void
    {
        $page = SitePage::query()->where('key', 'about')->firstOrFail();

        $this->actingAs($this->makeAdmin())
            ->put(route('admin.site-pages.update', $page), [
                'content_en' => '<p>Brand new about text.</p>',
                'content_sq' => '<p>Tekst i ri rreth nesh.</p>',
            ])
            ->assertRedirect(route('admin.site-pages.index'));

        $page->refresh();
        $this->assertSame('<p>Brand new about text.</p>', $page->content_en);
        $this->assertSame('<p>Tekst i ri rreth nesh.</p>', $page->content_sq);

        $this->get(route('about'))->assertSee('Brand new about text.', false);
    }

    public function test_updating_a_page_requires_english_content(): void
    {
        $page = SitePage::query()->where('key', 'about')->firstOrFail();

        $this->actingAs($this->makeAdmin())
            ->put(route('admin.site-pages.update', $page), ['content_en' => ''])
            ->assertSessionHasErrors('content_en');
    }
}
