<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoleEnforcementTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_denied_admin_access(): void
    {
        $employee = $this->createEmployee();

        $response = $this->actingAs($employee)->get('/admin');

        $this->assertTrue(
            $response->isRedirect(route('scan.index')) || $response->status() === 403,
            'Employee must be denied access (redirect or 403)'
        );
        if ($response->isRedirect(route('scan.index'))) {
            $response->assertSessionHas('error', 'Admin access required.');
        }
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect();
    }
}
