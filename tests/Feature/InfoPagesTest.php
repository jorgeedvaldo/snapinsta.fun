<?php

namespace Tests\Feature;

use App\Support\ToolPages;
use Tests\TestCase;

class InfoPagesTest extends TestCase
{
    public function test_every_info_page_renders_in_content_locales_without_the_download_form(): void
    {
        foreach (config('pages.content_locales') as $locale) {
            foreach (ToolPages::infoIds() as $id) {
                $this->get(ToolPages::url($id, $locale))
                    ->assertOk()
                    ->assertDontSee('id="form"', false)
                    ->assertDontSee('noindex', false);
            }
        }
    }

    public function test_contact_email_is_injected_from_config(): void
    {
        config(['services.contact_email' => 'help@example.com']);

        $this->get('/en/contact')->assertOk()->assertSee('help@example.com');
        $this->get('/pt/politica-de-privacidade')->assertOk()->assertSee('help@example.com')->assertDontSee(':email');
    }

    public function test_privacy_policy_discloses_adsense_cookies_in_every_content_locale(): void
    {
        foreach (config('pages.content_locales') as $locale) {
            $this->get(ToolPages::url('privacy', $locale))->assertOk()
                ->assertSee('Google AdSense')
                ->assertSee('adssettings.google.com');
        }
    }

    public function test_footer_links_to_info_pages(): void
    {
        $this->get('/en')->assertSee(url('/en/privacy-policy'), false)->assertSee(url('/en/dmca'), false);
        $this->get('/pt')->assertSee(url('/pt/termos-de-uso'), false);
    }

    public function test_info_pages_outside_content_locales_are_noindex(): void
    {
        config(['pages.content_locales' => ['en', 'pt']]);

        $this->get(ToolPages::url('about', 'uk'))->assertOk()->assertSee('Про SnapInsta.fun')->assertSee('noindex', false);
    }
}
