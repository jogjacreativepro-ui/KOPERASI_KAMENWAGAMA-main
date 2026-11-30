<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BarangReorderTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->category = Category::create([
            'name' => 'Atribut Resmi',
            'slug' => 'atribut-resmi',
            'type' => 'barang',
        ]);
    }

    private function createBarang(string $name, int $order): Product
    {
        return Product::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'type' => 'barang',
            'category_id' => $this->category->id,
            'price_label' => 'Rp150.000',
            'price' => 150000,
            'stock' => 10,
            'sort_order' => $order,
        ]);
    }

    public function test_barang_reorder_all_http_methods_do_not_return_405(): void
    {
        $b1 = $this->createBarang('Barang 1', 1);
        $b2 = $this->createBarang('Barang 2', 2);

        // POST request
        $responsePost = $this->withSession(['is_admin' => true])
            ->post(route('admin.barang.reorder'), [
                'ordered_ids' => [$b2->id, $b1->id],
            ]);
        $responsePost->assertStatus(302);
        $this->assertNotEquals(405, $responsePost->getStatusCode());

        // PUT request
        $responsePut = $this->withSession(['is_admin' => true])
            ->put(route('admin.barang.reorder'), [
                'ordered_ids' => [$b1->id, $b2->id],
            ]);
        $responsePut->assertStatus(302);
        $this->assertNotEquals(405, $responsePut->getStatusCode());

        // GET request redirects safely
        $responseGet = $this->withSession(['is_admin' => true])
            ->get(route('admin.barang.reorder'));
        $responseGet->assertRedirect(route('admin.index', ['type' => 'barang']));
        $this->assertNotEquals(405, $responseGet->getStatusCode());
    }

    public function test_reorder_barang_sequence(): void
    {
        $b1 = $this->createBarang('Kaos Loreng', 1);
        $b2 = $this->createBarang('Baret Menwa', 2);
        $b3 = $this->createBarang('Jaket Lapangan', 3);

        $response = $this->withSession(['is_admin' => true])
            ->postJson(route('admin.barang.reorder'), [
                'ordered_ids' => [$b2->id, $b3->id, $b1->id],
            ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertEquals(1, $b2->fresh()->sort_order);
        $this->assertEquals(2, $b3->fresh()->sort_order);
        $this->assertEquals(3, $b1->fresh()->sort_order);
    }

    public function test_admin_index_displays_reorder_button_for_barang(): void
    {
        $this->createBarang('Kaos Loreng', 1);

        $response = $this->withSession(['is_admin' => true])
            ->get(route('admin.index', ['type' => 'barang']));

        $response->assertStatus(200);
        $response->assertSee('Simpan Urutan');
        $response->assertSee('Nomor Urut');
    }

    public function test_home_page_displays_featured_products_following_sort_order(): void
    {
        $b1 = $this->createBarang('Barang Pertama', 1);
        $b2 = $this->createBarang('Barang Kedua', 2);
        $b3 = $this->createBarang('Barang Ketiga', 3);

        $response = $this->get(route('home'));
        $response->assertStatus(200);

        $featured = $response->viewData('featuredProducts');
        $this->assertEquals($b1->id, $featured[0]->id);
        $this->assertEquals($b2->id, $featured[1]->id);
        $this->assertEquals($b3->id, $featured[2]->id);

        // Ubah urutan: Barang Ketiga jadi nomor 1
        $this->withSession(['is_admin' => true])
            ->postJson(route('admin.barang.reorder'), [
                'ordered_ids' => [$b3->id, $b1->id, $b2->id],
            ]);

        $responseUpdated = $this->get(route('home'));
        $featuredUpdated = $responseUpdated->viewData('featuredProducts');
        $this->assertEquals($b3->id, $featuredUpdated[0]->id);
        $this->assertEquals($b1->id, $featuredUpdated[1]->id);
        $this->assertEquals($b2->id, $featuredUpdated[2]->id);
    }

    public function test_catalog_page_displays_products_following_sort_order_by_default(): void
    {
        $b1 = $this->createBarang('Barang Alpha', 1);
        $b2 = $this->createBarang('Barang Beta', 2);

        $response = $this->get(route('produk.index'));
        $response->assertStatus(200);

        $items = $response->viewData('barang');
        $this->assertEquals($b1->id, $items[0]->id);
        $this->assertEquals($b2->id, $items[1]->id);

        // Ubah urutan: Beta jadi 1
        $this->withSession(['is_admin' => true])
            ->postJson(route('admin.barang.reorder'), [
                'ordered_ids' => [$b2->id, $b1->id],
            ]);

        $responseUpdated = $this->get(route('produk.index'));
        $itemsUpdated = $responseUpdated->viewData('barang');
        $this->assertEquals($b2->id, $itemsUpdated[0]->id);
        $this->assertEquals($b1->id, $itemsUpdated[1]->id);
    }
}
