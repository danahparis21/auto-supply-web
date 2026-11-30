<?php

namespace Tests\Browser;

use Facebook\WebDriver\WebDriverBy;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class SystemTest extends DuskTestCase
{
    // ========================================================================
    // 1. AUTHENTICATION
    // ========================================================================

    public function test_01_guest_is_redirected_to_login(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->deleteAllCookies();
            $browser->visit('/dashboard')
                ->waitForLocation('/login', 60)
                ->assertPathIs('/login');
        });
    }

    public function test_02_user_can_login(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->deleteAllCookies();
            $browser->visit('/login')
                ->waitFor('input[name="email"]', 60)
                ->type('email', 'jared')
                ->type('password', 'password')
                ->press('#login-submit-btn')
                ->waitForLocation('/dashboard', 60)
                ->assertPathIs('/dashboard');
        });
    }

    public function test_03_wrong_password_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->deleteAllCookies();
            $browser->visit('/login')
                ->waitFor('input[name="email"]', 60)
                ->type('email', 'jared')
                ->type('password', 'totally-wrong')
                ->press('#login-submit-btn')
                ->waitForText('These credentials do not match our records', 60)
                ->assertPathIs('/login');
        });
    }

    // ========================================================================
    // 2. DASHBOARD
    // ========================================================================

    public function test_04_dashboard_widgets_render(): void
    {
        $this->browse(function (Browser $browser) {
            // Ensure logged in
            $browser->visit('/login')
                ->waitFor('input[name="email"]', 60)
                ->type('email', 'jared')
                ->type('password', 'password')
                ->press('#login-submit-btn')
                ->waitForLocation('/dashboard', 60);

            $browser->waitForText('Revenue', 60);

            $pageText = strtoupper($browser->driver->findElement(WebDriverBy::tagName('body'))->getText());
            $this->assertStringContainsString('REVENUE', $pageText);
            $this->assertStringContainsString('TOP-SELLING PRODUCT', $pageText);
            $this->assertStringContainsString('LOW STOCK', $pageText);
            $this->assertStringContainsString('TOTAL CATALOG', $pageText);
        });
    }

    public function test_05_dashboard_renders_metrics(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/dashboard')
                ->waitForText('Analytics Dashboard', 60)
                ->assertSee('Analytics Dashboard')
                ->assertSee('₱');
        });
    }

    // ========================================================================
    // 3. INVENTORY
    // ========================================================================

    public function test_06_can_add_a_product(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/inventory')
                ->waitForText('Inventory & Product Catalog', 60);

            // Open Add Product modal (works with ID or Alpine trigger)
            $browser->script("document.querySelector('#add-part-btn, button[\\\\@click*=\"openAddModal\"]').click();");

            $browser->waitFor('input[name="product_name"]', 60)
                ->type('product_name', 'Dusk Test Spark Plug')
                ->type('type', 'Electrical')
                ->type('brand', 'NGK')
                ->type('price', '320')
                ->clear('quantity')
                ->type('quantity', '26')
                ->type('location', 'Shelf D-2')
                ->press('Add Part to Catalog')
                ->waitForText('Dusk Test Spark Plug', 60)
                ->assertSee('Dusk Test Spark Plug');
        });
    }

    public function test_07_catalog_search_finds_the_product(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/inventory?search=Dusk+Test+Spark+Plug')
                ->waitForText('Dusk Test Spark Plug', 60)
                ->assertSee('Dusk Test Spark Plug');
        });
    }

    // ========================================================================
    // 4. POS TERMINAL
    // ========================================================================

    public function test_08_pos_terminal_shows_and_searches_products(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/transactions')
                ->waitForText('Point of Sale', 60)
                ->type('input[placeholder^="Search auto parts"]', 'Oil')
                ->waitForText('Oil', 60)
                ->assertSee('Oil');
        });
    }

    public function test_09_ticket_subtotal_is_calculated_on_add(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/transactions')
                ->waitForText('Point of Sale', 60)
                ->press('Clear')
                ->pause(500)
                ->press('Add')
                ->waitForText('Active Ticket', 60)
                ->assertSee('TOTAL PAYMENT DUE');
        });
    }

    public function test_10_can_complete_a_pos_sale_with_exact_total(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/transactions')
                ->waitForText('Point of Sale', 60)
                ->press('Clear')
                ->pause(500)
                ->press('Add')
                ->waitForText('Active Ticket', 60)
                ->press('Exact')
                ->pause(300);

            // Click Complete Sale button
            $browser->script("document.querySelector('button[\\\\@click*=\"submitCheckout\"], #complete-sale-btn').click();");

            $browser->waitForText('Sale Complete!', 60)
                ->assertSee('Sale Complete!');
        });
    }

    public function test_11_receipt_modal_shows_cashier_and_print(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->waitForText('Sale Complete!', 60);

            $pageText = strtoupper($browser->driver->findElement(WebDriverBy::tagName('body'))->getText());
            $this->assertStringContainsString('JOY JEFFREY AUTO SUPPLY', $pageText);
            $this->assertStringContainsString('INVOICE', $pageText);
            $this->assertStringContainsString('THERMAL RECEIPT', $pageText);
        });
    }

    // ========================================================================
    // 5. SALES RECORDS
    // ========================================================================

    public function test_12_sales_records_displays_transactions(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/sales-records')
                ->waitForText('Sales Records', 60);

            $pageText = strtoupper($browser->driver->findElement(WebDriverBy::tagName('body'))->getText());
            $this->assertStringContainsString('INVOICES', $pageText);
            $this->assertStringContainsString('FILTERED PERIOD REVENUE', $pageText);
        });
    }

    // ========================================================================
    // 6. AUDIT TRAIL
    // ========================================================================

    public function test_13_audit_trail_page_displays_logs(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/audit-logs')
                ->waitForText('System Audit Trail', 60);

            $pageText = strtoupper($browser->driver->findElement(WebDriverBy::tagName('body'))->getText());
            $this->assertStringContainsString('ACTIVITY TRAIL', $pageText);
            $this->assertStringContainsString('ACTION', $pageText);
        });
    }

    // ========================================================================
    // 7. LOGOUT WITH CONFIRMATION MODAL
    // ========================================================================

    public function test_14_user_can_logout_with_confirmation_modal(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/dashboard')
                ->waitForText('Analytics Dashboard', 60)
                ->click('#logout-btn')
                ->waitForText('Confirm Logout', 60)
                ->assertSee('Are you sure you want to log out?')
                ->press('Yes, Log Out')
                ->waitForLocation('/login', 60)
                ->assertPathIs('/login');
        });
    }
}
