<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageViewerTest extends TestCase
{
    public function test_home_redirects_to_the_page_viewer_form(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/page-viewer');
    }

    public function test_page_viewer_form_is_available(): void
    {
        $response = $this->get('/page-viewer');

        $response->assertOk();
        $response->assertSee('View Any Page');
    }
}
