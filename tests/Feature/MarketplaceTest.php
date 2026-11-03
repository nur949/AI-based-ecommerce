<?php

namespace Tests\Feature;

use App\Actions\PlaceOrder;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Vendor;
use App\Models\VendorOrder;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    protected Product $serum;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['wholesale_enabled' => '1', 'vendors_enabled' => '1', 'vendor_commission' => '10', 'shipping_inside_dhaka' => '60'] as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
        $category = Category::create(['name' => 'Serum', 'slug' => 'serum', 'is_active' => true]);
        $this->serum = Product::create([
            'name' => 'Centella Ampoule', 'slug' => 'centella-ampoule', 'category_id' => $category->id,
            'price' => 2000, 'wholesale_price' => 1500, 'wholesale_min' => 6, 'stock' => 100, 'is_active' => true,
        ]);
    }

    protected function wholesaleBuyer(string $status = 'approved'): Customer
    {
        $customer = Customer::create(['name' => 'Rina Akter', 'phone' => '01812398456', 'password' => 'Secret123']);
        $customer->forceFill(['wholesale_status' => $status, 'business_name' => 'Rina Beauty Parlour', 'business_address' => 'Mirpur 10, Dhaka'])->save();

        return $customer;
    }

    public function test_shop_pages_always_show_retail_prices(): void
    {
        $this->actingAs($this->wholesaleBuyer(), 'customer')
            ->get(route('product', $this->serum->slug))
            ->assertOk()->assertSee(money(2000))->assertDontSee(money(1500));
    }

    public function test_a_shopper_applies_and_cannot_buy_wholesale_until_approved(): void
    {
        Storage::fake('local');
        $this->post(route('wholesale.apply'), [
            'business_name' => 'Glow Pharmacy', 'business_address' => 'Road 2, Uttara', 'name' => 'Karim', 'phone' => '01912398457',
            'password' => 'Secret123', 'password_confirmation' => 'Secret123',
            'trade_license' => UploadedFile::fake()->create('licence.pdf', 200, 'application/pdf'),
        ])->assertRedirect(route('wholesale'));

        $customer = Customer::where('phone', '01912398457')->first();
        $this->assertSame('pending', $customer->wholesale_status);
        Storage::disk('local')->assertExists($customer->trade_license);

        $this->get(route('wholesale.dashboard'))->assertRedirect(route('wholesale'));
        $this->post(route('wholesale.cart.add'), ['product_id' => $this->serum->id, 'qty' => 10])->assertRedirect(route('wholesale'));
    }

    public function test_an_approved_buyer_orders_at_wholesale_price_from_the_minimum_quantity(): void
    {
        $buyer = $this->wholesaleBuyer();
        $this->actingAs($buyer, 'customer')->get(route('wholesale.dashboard'))->assertOk()->assertSee(money(1500));

        // Below the minimum is raised to the minimum.
        $this->post(route('wholesale.cart.add'), ['product_id' => $this->serum->id, 'qty' => 2]);
        $this->post(route('wholesale.place'), ['customer_name' => 'Rina Akter', 'address' => 'Mirpur 10, Dhaka', 'area' => 'inside', 'payment_method' => 'cod'])
            ->assertRedirect();

        $order = Order::with('items')->latest('id')->first();
        $this->assertTrue((bool) $order->is_wholesale);
        $this->assertSame(6, (int) $order->items[0]->qty);
        $this->assertEquals(1500, (float) $order->items[0]->price);
        $this->assertEquals(9000 + 60, (float) $order->total);
        $this->assertSame(94, (int) $this->serum->fresh()->stock);
    }

    public function test_vendor_orders_are_split_with_commission_and_paid_out_only_after_delivery(): void
    {
        $vendor = Vendor::create(['shop_name' => 'Seoul Glow', 'owner_name' => 'Mina', 'email' => 'mina@example.com', 'phone' => '01712398450', 'password' => 'Secret123A']);
        $vendor->forceFill(['status' => 'approved', 'commission_rate' => 15])->save();
        $this->serum->update(['vendor_id' => $vendor->id]);

        Cart::add($this->serum->fresh(), 2, null, null);
        $order = PlaceOrder::run(Request::create('/'), ['customer_name' => 'Nusrat Jahan', 'address' => 'House 12, Dhanmondi', 'area' => 'inside', 'payment_method' => 'cod'], '01712398456');

        $part = VendorOrder::where('order_id', $order->id)->first();
        $this->assertEquals(4000, (float) $part->items_total);
        $this->assertEquals(600, (float) $part->commission);
        $this->assertEquals(3400, (float) $part->earning);
        $this->assertSame(0.0, $vendor->balance());

        $order->changeStatus('delivered');
        $order->changeStatus('delivered', 'Note only');
        $this->assertSame(3400.0, $vendor->fresh()->balance(), 'Delivery credits the earning once.');

        $order->fresh()->changeStatus('returned');
        $this->assertSame(0.0, $vendor->fresh()->balance(), 'A return takes it back.');
    }

    public function test_unapproved_vendor_products_stay_out_of_the_shop(): void
    {
        $vendor = Vendor::create(['shop_name' => 'New Seller', 'owner_name' => 'Ali', 'email' => 'ali@example.com', 'phone' => '01712398451', 'password' => 'Secret123A']);
        $this->serum->update(['vendor_id' => $vendor->id]);
        $this->assertFalse(Product::active()->whereKey($this->serum->id)->exists(), 'Pending vendor hides its products.');

        $vendor->forceFill(['status' => 'approved'])->save();
        $this->assertTrue(Product::active()->whereKey($this->serum->id)->exists());

        $this->serum->update(['is_approved' => false]);
        $this->assertFalse(Product::active()->whereKey($this->serum->id)->exists(), 'Product waiting for review is hidden.');
    }

    public function test_a_vendor_cannot_edit_another_vendors_product_or_overdraw_a_payout(): void
    {
        $mine = Vendor::create(['shop_name' => 'Mine', 'owner_name' => 'A', 'email' => 'a@example.com', 'phone' => '01712398452', 'password' => 'Secret123A']);
        $other = Vendor::create(['shop_name' => 'Other', 'owner_name' => 'B', 'email' => 'b@example.com', 'phone' => '01712398453', 'password' => 'Secret123A']);
        $mine->forceFill(['status' => 'approved', 'payout_method' => 'bkash', 'payout_account' => '01712398452'])->save();
        $this->serum->update(['vendor_id' => $other->id]);

        $this->actingAs($mine, 'vendor')->get(route('vendor.products.edit', $this->serum))->assertNotFound();

        $mine->ledger()->create(['type' => 'earning', 'amount' => 800, 'note' => 'Test']);
        $this->post(route('vendor.payout'), ['amount' => 600])->assertSessionHasNoErrors();
        $this->post(route('vendor.payout'), ['amount' => 600])->assertSessionHasErrors('amount');
        $this->assertSame(1, $mine->payouts()->count());
    }

    public function test_pending_vendors_only_see_their_status_page(): void
    {
        $vendor = Vendor::create(['shop_name' => 'Waiting', 'owner_name' => 'C', 'email' => 'c@example.com', 'phone' => '01712398454', 'password' => 'Secret123A']);

        $this->actingAs($vendor, 'vendor')->get(route('vendor.dashboard'))->assertRedirect(route('vendor.status'));
        $this->get(route('vendor.status'))->assertOk()->assertSee('reviewing');
    }
}
