<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Checks that the landing page renders with the key content
 * pulled from config/site.php and config/promotions.php.
 */
class LandingPageTest extends TestCase
{
    public function test_landing_page_loads(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Advance', escape: false)
            ->assertSee('Auto Care', escape: false)
            ->assertSee(config('site.tagline'))
            ->assertSee(config('site.email'));
    }

    public function test_site_wide_whatsapp_actions_use_brian_as_the_primary_contact(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('wa.me/60109777288', escape: false);

        $this->assertSame('Brian Bong Wei', config('site.contacts.0.name'));
    }

    public function test_buttons_do_not_move_away_from_the_pointer(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-magnetic', escape: false);
    }

    public function test_landing_page_shows_services_from_config(): void
    {
        $response = $this->get('/');

        foreach (config('site.services.active') as $service) {
            $response->assertSee(e($service['name']), escape: false);
        }

        foreach (config('site.services.coming_soon') as $service) {
            $response->assertSee(e($service['name']), escape: false);
        }
    }

    public function test_future_services_can_be_hidden(): void
    {
        config()->set('site.hide_future_service', true);

        $response = $this->get('/');

        $response->assertOk()
            ->assertDontSee('Services being prepared next.');
    }

    public function test_landing_page_shows_active_promotions_from_config(): void
    {
        $response = $this->get('/');

        foreach (config('promotions.promotions') as $promo) {
            if ($promo['active']) {
                $response->assertSee($promo['title']);
            }
        }
    }
}
