<?php

namespace Tests\Feature;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Lang;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public function test_every_address_in_the_sitemap_opens_in_its_language(): void
    {
        $sitemap = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $this->assertCount(2 * (2 + count(config('portfolio.projects'))), $sitemap->url);

        foreach ($sitemap->url as $entry) {
            $path = parse_url((string) $entry->loc, PHP_URL_PATH) ?: '/';
            $portuguese = str_starts_with($path, '/pt');
            $response = $this->get($path)->assertOk()
                ->assertSee($portuguese ? '<html lang="pt-BR">' : '<html lang="en">', false)
                ->assertCookieMissing(config('session.cookie'));
            // A missing translation would show its key.
            $this->assertDoesNotMatchRegularExpression('/\b(site|projects)\.[a-z]/', strip_tags($response->getContent()), $path);
        }
    }

    public function test_both_languages_have_the_same_texts(): void
    {
        $projects = fn (string $locale) => array_keys(Arr::dot(Lang::get('projects', [], $locale)));
        $site = fn (string $locale) => array_keys(Arr::dot(Arr::except(Lang::get('site', [], $locale), 'about.areas')));

        $this->assertSame($projects('en'), $projects('pt_BR'));
        $this->assertSame($site('en'), $site('pt_BR'));
        $this->assertSame(array_keys(config('portfolio.projects')), array_keys(Lang::get('projects')));
    }

    public function test_images_exist_and_link_to_the_same_page_in_the_other_language(): void
    {
        foreach (config('portfolio.projects') as $slug => $project) {
            $this->assertFileExists(public_path("img/projects/{$project['image']}"));
            $this->get("/projects/$slug")->assertSee(route('pt.project', $slug))->assertSee($project['source']);
        }
    }

    public function test_unknown_pages_answer_in_the_visitors_language(): void
    {
        $this->get('/nothing')->assertNotFound()->assertSee('This page does not exist');
        $this->get('/pt/projects/nothing')->assertNotFound()->assertSee('Esta página não existe');
    }

    public function test_the_first_versions_addresses_still_work(): void
    {
        $this->get('/portfolio/projetos')->assertStatus(301)->assertRedirect('/pt');
        $this->get('/portfolio/sobre')->assertStatus(301)->assertRedirect('/pt/about');
    }

    public function test_production_sends_a_content_security_policy(): void
    {
        $this->app['env'] = 'production';

        $this->get('/')->assertHeader('Content-Security-Policy');
    }
}
