<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_widget_page_is_accessible(): void
    {
        $this->get('/widget')->assertOk();
    }
}
