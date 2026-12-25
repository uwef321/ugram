<?php

namespace Tests\Feature\Accounts;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    #[TestWith([403, 'You cannot open this'])]
    #[TestWith([404, 'Page not found'])]
    #[TestWith([419, 'This page has expired'])]
    #[TestWith([429, 'Too many requests'])]
    #[TestWith([500, 'Something went wrong'])]
    public function test_errors_have_their_own_page(int $status, string $title): void
    {
        $this->withoutVite();
        Route::get('/broken', fn () => abort($status));

        $this->get('/broken')->assertStatus($status)->assertSee($title);
    }
}
