<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AuthenticationTest extends DuskTestCase
{
    /**
     * TC-AUTH-004: Guest accesses a protected route.
     */
    public function test_guest_accesses_protected_route_is_redirected(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->deleteAllCookies();
            $browser->visit('/dashboard')
                    ->waitForLocation('/login')
                    ->assertPathIs('/login');
        });
    }

    /**
     * TC-AUTH-001: Cashier logs in using username.
     */
    public function test_cashier_logs_in_using_username(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->deleteAllCookies();
            $browser->visit('/login')
                    ->type('email', 'joycashier')
                    ->type('password', 'password')
                    ->press('#login-submit-btn')
                    ->waitForLocation('/dashboard')
                    ->assertPathIs('/dashboard')
                    ->assertSee('JOY JEFFREY');
        });
    }

    /**
     * TC-AUTH-002: User logs in using email.
     */
    public function test_user_logs_in_using_email(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->deleteAllCookies();
            $browser->visit('/login')
                    ->type('email', 'jared@autosupply.test')
                    ->type('password', 'password')
                    ->press('#login-submit-btn')
                    ->waitForLocation('/dashboard')
                    ->assertPathIs('/dashboard');
        });
    }

    /**
     * TC-AUTH-003: User enters wrong password.
     */
    public function test_user_enters_wrong_password(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->deleteAllCookies();
            $browser->visit('/login')
                    ->type('email', 'jared')
                    ->type('password', 'wrongpassword123')
                    ->press('#login-submit-btn')
                    ->waitForText('These credentials do not match our records.')
                    ->assertPathIs('/login');
        });
    }
}
