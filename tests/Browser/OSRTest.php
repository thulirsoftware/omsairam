<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class OSRTest extends DuskTestCase
{
    /**
     * A Dusk test example.
     *
     * @return void
     */
    public function testExample()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
            ->clickLink('About Us')
            ->script('window.scrollTo(0,document.body.scrollHeight)');
             $browser->clickLink('Know Your Silver')
            ->script('window.scrollTo(0,document.body.scrollHeight)');
             $browser->clickLink('OSR Saving Scheme')
            ->script('window.scrollTo(0,document.body.scrollHeight)');
             $browser->clickLink('Contact Us')
           ->script('window.scrollTo(0,document.body.scrollHeight)')
            ->clickLink('Products')
            ->pause(1000)
            ->clickLink('Pooja Set')
            ->script('window.scrollTo(0, 500);');
            $browser->clickLink('Vaatil')
            ->script('window.scrollTo(0, 600);');
            $browser->press('Add to Cart')
            ->pause(500)
            ->visit('/check-out')
            ->pause(1000)
            ->type('email', 'ram@mailinator.com')
            ->type('password', '12345678')
            ->script('window.scrollTo(0, 700);');
            $browser->clickLink('Sign in')
            ->pause(2000);
        });
    }
}
