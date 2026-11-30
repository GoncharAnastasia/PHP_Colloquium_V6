<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_redirects_to_product_catalog(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/products');
    }
}