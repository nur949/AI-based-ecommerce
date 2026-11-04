<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImport;
use App\Models\User;
use App\Services\ProductCsvImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ProductImportTest extends TestCase
{
    use RefreshDatabase;

    protected function png(): string
    {
        $im = imagecreatetruecolor(40, 40);
        imagefill($im, 0, 0, imagecolorallocate($im, 240, 180, 200));
        ob_start();
        imagepng($im);

        return (string) ob_get_clean();
    }

    public function test_a_csv_creates_products_with_images_then_updates_them_by_sku(): void
    {
        Http::fake(['93.184.215.14/*' => Http::response($this->png(), 200, ['Content-Type' => 'image/png'])]);
        $admin = User::create(['name' => 'Admin', 'email' => 'a@example.com', 'password' => 'Secret123!', 'is_admin' => true]);

        $csv = "name,sku,brand,category,price,sale_price,stock,size,image_url,skin_types\n"
            ."Rice Toner,RT-150,I'm From,Toner,2650,2390,12,150ml,http://93.184.215.14/rice.png,\"dry,sensitive\"\n"
            ."Snail Essence,SN-100,COSRX,Serum,2350,,8,100ml,http://93.184.215.14/snail.png,\n";
        $this->actingAs($admin)->post(route('admin.products.import.store'), ['file' => UploadedFile::fake()->createWithContent('products.csv', $csv)])
            ->assertRedirect();

        $import = ProductImport::first();
        $this->actingAs($admin)->postJson(route('admin.products.import.run', $import))->assertOk()->assertJsonPath('done', true)->assertJsonPath('created', 2);

        $toner = Product::where('sku', 'RT-150')->first();
        $this->assertEquals(2390, (float) $toner->sale_price);
        $this->assertSame(['dry', 'sensitive'], $toner->skin_types);
        $this->assertStringEndsWith('.webp', $toner->image);
        $this->assertFileExists(public_path($toner->image));
        $this->assertTrue(Brand::where('name', "I'm From")->exists());
        $this->assertTrue(Category::where('name', 'Toner')->exists());

        // A second file with the same SKU updates price and stock instead of adding a copy.
        $update = "name,sku,price,stock\nRice Toner,RT-150,2700,30\n";
        $this->actingAs($admin)->post(route('admin.products.import.store'), ['file' => UploadedFile::fake()->createWithContent('update.csv', $update)]);
        $this->actingAs($admin)->postJson(route('admin.products.import.run', ProductImport::latest('id')->first()))->assertJsonPath('updated', 1);
        $this->assertSame(1, Product::where('sku', 'RT-150')->count());
        $this->assertSame(30, (int) $toner->fresh()->stock);

        @unlink(public_path($toner->image));
        @unlink(public_path(Product::where('sku', 'SN-100')->value('image')));
    }

    public function test_image_links_to_private_addresses_are_refused(): void
    {
        $this->expectExceptionMessage('not a public address');
        (new ProductCsvImporter)->downloadImage('http://127.0.0.1/secret.png');
    }
}
