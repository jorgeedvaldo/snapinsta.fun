<?php

namespace Tests\Feature;

use App\Support\Guides;
use Tests\TestCase;

class GuidesTest extends TestCase
{
    public function test_index_links_every_guide(): void
    {
        foreach (Guides::locales() as $locale) {
            $response = $this->get(Guides::indexUrl($locale))->assertOk()->assertSee(trans('guides.h1', [], $locale));

            foreach (Guides::ids() as $id) {
                $response->assertSee(Guides::url($id, $locale), false);
            }
        }
    }

    public function test_every_guide_renders_its_own_language_with_article_markup(): void
    {
        foreach (Guides::locales() as $locale) {
            foreach (Guides::ids() as $id) {
                $this->get(Guides::url($id, $locale))
                    ->assertOk()
                    ->assertSee(trans("guides.items.$id.lead", [], $locale))
                    ->assertSee('"@type":"Article"', false)
                    ->assertDontSee('noindex', false);
            }
        }
    }

    public function test_guides_have_the_same_structure_in_every_language(): void
    {
        $shape = fn (array $guide): array => array_map(
            fn (array $section): array => array_map(fn ($block): string => is_string($block) ? 'text' : (string) array_key_first($block), $section[1]),
            $guide['sections'],
        );

        foreach (Guides::ids() as $id) {
            $this->assertSame(
                $shape(trans("guides.items.$id", [], 'en')),
                $shape(trans("guides.items.$id", [], 'pt')),
                "Guide $id differs between languages",
            );
        }
    }

    public function test_tools_are_embedded_in_their_guides_only(): void
    {
        $this->get(Guides::url('sizes', 'en'))->assertSee('id="resizer"', false)->assertSee('assets/guides.js', false);
        $this->get(Guides::url('captions', 'en'))->assertSee('id="counter"', false)->assertSee('assets/guides.js', false);
        $this->get(Guides::url('backup', 'en'))->assertDontSee('assets/guides.js', false);
    }

    public function test_section_or_slug_from_another_language_is_404(): void
    {
        $this->get('/en/guias')->assertNotFound();
        $this->get('/pt/guides/instagram-image-sizes')->assertNotFound();
        $this->get('/en/guides/tamanhos-de-imagem-instagram')->assertNotFound();
        $this->get('/de/guides')->assertNotFound();
    }

    public function test_languages_without_guides_do_not_link_to_them(): void
    {
        $this->get('/en')->assertSee(Guides::indexUrl('en'), false);
        $this->get('/de')->assertOk()->assertDontSee('/guides', false);
    }
}
