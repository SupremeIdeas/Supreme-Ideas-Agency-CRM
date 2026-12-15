<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\BrandContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Route-aware header branding: the real Supreme Ideas Agency mark everywhere on this fork's dashboard,
 * except the two inherited NaaraSim surfaces Phase 1 deliberately kept reachable (numbers/messaging) and
 * the gift-card storefront, which still wear their own inherited marks. The mark lives in the header
 * chrome, never "down" in the page body.
 */
class HeaderBrandContextTest extends TestCase
{
    use RefreshDatabase;

    /** Resolve the header logo as if the given route were the current one. */
    private function logoOn(string $name): array
    {
        // Two segments, not one: a bare single segment would collide with the
        // database-backed admin dashboard route (NAARA-PROMPT-22), which is
        // registered as a wildcard {adminGateway} matching any unclaimed
        // top-level path segment.
        Route::get('/__probe/route', fn () => BrandContext::headerLogo())->name($name)->middleware('web');

        return $this->get('/__probe/route')->json();
    }

    public function test_esim_and_number_surfaces_wear_the_product_mark(): void
    {
        foreach (['catalogue', 'numbers', 'numbers.dialer', 'numbers.contacts'] as $route) {
            $logo = $this->logoOn($route);
            $this->assertSame('product', $logo['variant'], "$route should wear the product mark");
            $this->assertSame('Supreme Ideas CRM', $logo['label']);
        }
    }

    public function test_the_gift_storefront_wears_the_naara_gift_mark(): void
    {
        $logo = $this->logoOn('gift-cards');
        $this->assertSame('gift', $logo['variant']);
        $this->assertSame('Naara Gift', $logo['label']);
    }

    public function test_everywhere_else_wears_the_agency_mark(): void
    {
        foreach (['dashboard', 'wallet', 'rewards', 'support', 'account'] as $route) {
            $logo = $this->logoOn($route);
            $this->assertSame('agency', $logo['variant'], "$route should wear the Supreme Ideas Agency mark");
            $this->assertSame('Supreme Ideas CRM', $logo['label']);
        }
    }

    public function test_the_catalogue_header_shows_the_product_mark_not_the_agency_mark(): void
    {
        $user = User::factory()->create(['email_verified_at' => now(), 'is_active' => true]);

        $this->actingAs($user)->get(route('catalogue'))
            ->assertOk()
            ->assertSee('naarasim-product', false)   // header swapped to the product mark
            ->assertDontSee('naara-logo', false);  // …and the umbrella mark is gone here
    }

    public function test_the_dashboard_header_shows_the_agency_mark(): void
    {
        $user = User::factory()->create(['email_verified_at' => now(), 'is_active' => true]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('supreme-ideas', false)
            ->assertDontSee('naara-logo', false);
    }
}
