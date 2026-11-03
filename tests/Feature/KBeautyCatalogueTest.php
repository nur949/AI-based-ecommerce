<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Concern;
use App\Models\Product;
use App\Models\Reel;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KBeautyCatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_storefront_page_renders_with_the_seeded_catalogue(): void
    {
        $this->seed(DatabaseSeeder::class);
        $product = Product::where('is_active', true)->firstOrFail();

        foreach ([
            route('home'), route('shop'), route('offers'), route('brands'), route('concerns'), route('ingredients'),
            route('reels'), route('journal'), route('routine', ['skin' => 'oily', 'concern' => 'acne-blemishes']),
            route('collection', 'toner'), route('brand', 'anua'), route('concern', 'sensitive'), route('ingredient', 'centella'),
            route('product', $product->slug), route('journal.show', 'the-korean-skincare-routine-made-simple'),
            route('products.tab', 'offers'), route('sitemap'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_concern_and_skin_type_filters_narrow_the_list(): void
    {
        $category = Category::create(['name' => 'Toner', 'slug' => 'toner', 'is_active' => true]);
        $concern = Concern::create(['name' => 'Sensitive Skin', 'slug' => 'sensitive', 'is_active' => true]);
        $calm = Product::create(['name' => 'Calm Toner', 'slug' => 'calm-toner', 'category_id' => $category->id, 'price' => 100, 'stock' => 5, 'skin_types' => ['sensitive'], 'is_active' => true]);
        Product::create(['name' => 'Oil Toner', 'slug' => 'oil-toner', 'category_id' => $category->id, 'price' => 100, 'stock' => 5, 'skin_types' => ['oily'], 'is_active' => true]);
        $calm->concerns()->attach($concern);

        $this->getJson(route('shop', ['concern' => 'sensitive', 'ajax' => 1]))->assertJsonPath('total', 1);
        $this->getJson(route('shop', ['skin' => 'oily', 'ajax' => 1]))->assertJsonPath('total', 1);
        $this->getJson(route('concern', ['slug' => 'sensitive', 'ajax' => 1]))->assertJsonPath('total', 1)->assertSee('Calm Toner')->assertDontSee('Oil Toner');
    }

    public function test_admin_saves_brand_concerns_and_skin_types_on_a_product(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('Secret#2026'), 'is_admin' => true]);
        $category = Category::create(['name' => 'Toner', 'slug' => 'toner', 'is_active' => true]);
        $brand = Brand::create(['name' => 'Anua', 'slug' => 'anua', 'is_active' => true]);
        $concern = Concern::create(['name' => 'Sensitive Skin', 'slug' => 'sensitive', 'is_active' => true]);
        $product = Product::create(['name' => 'Calm Toner', 'slug' => 'calm-toner', 'category_id' => $category->id, 'price' => 100, 'stock' => 5, 'image' => 'uploads/x.jpg', 'is_active' => true]);

        $this->actingAs($admin)->put(route('admin.resource.update', ['products', $product->id]), [
            'name' => 'Calm Toner', 'category_id' => $category->id, 'brand_id' => $brand->id, 'price' => 100,
            'skin_types_present' => 1, 'skin_types' => ['sensitive', 'not-a-type'],
            'concerns_present' => 1, 'concerns' => [$concern->id],
        ])->assertSessionHasErrors('skin_types.1');

        $this->actingAs($admin)->put(route('admin.resource.update', ['products', $product->id]), [
            'name' => 'Calm Toner', 'category_id' => $category->id, 'brand_id' => $brand->id, 'price' => 100,
            'skin_types_present' => 1, 'skin_types' => ['sensitive'],
            'concerns_present' => 1, 'concerns' => [$concern->id],
        ])->assertSessionHasNoErrors();

        $product->refresh();
        $this->assertSame('Anua', $product->brand);
        $this->assertSame(['sensitive'], $product->skin_types);
        $this->assertSame([$concern->id], $product->concerns()->pluck('concerns.id')->all());
    }

    public function test_a_reel_play_counts_once_per_visit(): void
    {
        $reel = Reel::create(['title' => 'Demo', 'video' => 'uploads/demo.mp4', 'is_active' => true]);

        $this->post(route('reels.play', $reel))->assertNoContent();
        $this->post(route('reels.play', $reel))->assertNoContent();

        $this->assertSame(1, $reel->fresh()->views);
    }
}
