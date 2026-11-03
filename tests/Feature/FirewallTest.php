<?php

namespace Tests\Feature;

use App\Models\BlockedEntry;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SecurityEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FirewallTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_searches_pass(): void
    {
        $this->get('/shop?q='.urlencode("Beauty of Joseon relief sun 50ml, rice + probiotics (it's great)"))->assertOk();
        $this->assertSame(0, SecurityEvent::count());
    }

    public function test_sql_injection_is_refused_and_the_ip_blocked(): void
    {
        $this->get('/shop?q='.urlencode("1' OR '1'='1"))->assertForbidden();

        $this->assertTrue(SecurityEvent::where('type', 'sqli')->where('action', 'blocked')->exists());
        $this->assertTrue(BlockedEntry::where('type', 'ip')->where('value', '127.0.0.1')->exists());
        $this->get('/')->assertForbidden();
    }

    public function test_script_injection_in_a_form_is_refused(): void
    {
        $this->post(route('contact.submit'), ['name' => 'x', 'message' => '<script>alert(1)</script>'])->assertForbidden();
        $this->assertTrue(SecurityEvent::where('type', 'xss')->exists());
    }

    public function test_scanners_are_blocked(): void
    {
        $this->withHeader('User-Agent', 'sqlmap/1.7')->get('/')->assertForbidden();
        $this->assertTrue(BlockedEntry::where('value', '127.0.0.1')->exists());
    }

    public function test_blocks_expire(): void
    {
        BlockedEntry::create(['type' => 'ip', 'value' => '127.0.0.1', 'reason' => 'old', 'source' => 'ai', 'expires_at' => now()->subMinute()]);
        $this->get('/')->assertOk();
    }

    public function test_admin_pages_are_not_locked_out_by_a_block(): void
    {
        BlockedEntry::block('ip', '127.0.0.1', 'test');
        $this->get(route('admin.login'))->assertOk();
    }

    public function test_checkout_refuses_fake_details(): void
    {
        $category = Category::create(['name' => 'Toner', 'slug' => 'toner', 'is_active' => true]);
        $product = Product::create(['name' => 'Toner', 'slug' => 'toner-1', 'category_id' => $category->id, 'price' => 1000, 'stock' => 5, 'is_active' => true]);
        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 1]);

        $this->post(route('checkout.place'), [
            'customer_name' => 'test', 'phone' => '01700000000', 'address' => 'x', 'area' => 'inside', 'payment_method' => 'cod',
        ])->assertSessionHasErrors('phone');

        $this->assertSame(0, Order::count());
        $this->assertTrue(SecurityEvent::where('type', 'fake_order')->exists());
    }
}
