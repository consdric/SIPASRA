<?php

namespace Tests\Feature;

use Tests\TestCase;c

class ExampleTest extends TestCase
{
    /**
     * Halaman utama hanya untuk pengguna login, tamu diarahkan ke login.
     */
    public function test_guest_is_redirected_to_login_from_root(): void
    {
        $this->get('/')->assertRedirect('/login');
    }
}
