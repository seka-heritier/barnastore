<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RedirectSchemeTest extends TestCase
{
    public function test_generated_urls_use_https_scheme(): void
    {
        $this->assertSame('https://localhost/login', URL::to('/login'));
    }
}
