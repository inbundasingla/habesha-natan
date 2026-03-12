<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class ApplicationBootstrapTest extends TestCase
{
    public function test_application_returns_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
    }

    public function test_login_page_accessible(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
    }

    public function test_scan_requires_authentication(): void
    {
        $response = $this->get(route('scan.index'));

        $response->assertRedirect(route('login'));
    }
}
