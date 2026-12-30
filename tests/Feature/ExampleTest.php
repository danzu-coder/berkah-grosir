<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_tamu_diarahkan_dari_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
