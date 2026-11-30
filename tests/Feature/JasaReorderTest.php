<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class JasaReorderTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->category = Category::create([
            'name' => 'Layanan Digital',
            'slug' => 'layanan-digital',
            'type' => 'jasa',
        ]);
    }

    private function createJasa(string $name, int $order): Product
    {
        return Product::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'type' => 'jasa',
            'category_id' => $this->category->id,
            'price_label' => 'Rp500.000',
            'price' => 500000,
            'stock' => 0,
            'sort_order' => $order,
        ]);
    }

    public function test_jasa_reorder_all_http_methods_do_not_return_405(): void
    {
        $j1 = $this->createJasa('Jasa 1', 1);
        $j2 = $this->createJasa('Jasa 2', 2);

        // POST request
        $responsePost = $this->withSession(['is_admin' => true])
            ->post(route('admin.jasa.reorder'), [
                'ordered_ids' => [$j2->id, $j1->id],
            ]);
        $responsePost->assertStatus(302);
        $this->assertNotEquals(405, $responsePost->getStatusCode());

        // PUT request
        $responsePut = $this->withSession(['is_admin' => true])
            ->put(route('admin.jasa.reorder'), [
                'ordered_ids' => [$j1->id, $j2->id],
            ]);
        $responsePut->assertStatus(302);
        $this->assertNotEquals(405, $responsePut->getStatusCode());

        // DELETE request (e.g. from legacy nested delete form submission)
        $responseDelete = $this->withSession(['is_admin' => true])
            ->delete(route('admin.jasa.reorder'), [
                'ordered_ids' => [$j2->id, $j1->id],
            ]);
        $responseDelete->assertStatus(302);
        $this->assertNotEquals(405, $responseDelete->getStatusCode());

        // GET request redirects safely
        $responseGet = $this->withSession(['is_admin' => true])
            ->get(route('admin.jasa.reorder'));
        $responseGet->assertRedirect(route('admin.index', ['type' => 'jasa']));
        $this->assertNotEquals(405, $responseGet->getStatusCode());
    }

    public function test_reorder_service_from_2_to_1(): void
    {
        $j1 = $this->createJasa('Pelatihan Dasar Drone', 1);
        $j2 = $this->createJasa('Sewa & Operator Video Booth', 2);
        $j3 = $this->createJasa('Manajemen Media Sosial', 3);
        $j4 = $this->createJasa('Pembuatan Website Instansi/UMKM', 4);
        $j5 = $this->createJasa('Jasa Foto & Video Acara', 5);

        // Skenario 1: Mengubah nomor urut 2 menjadi 1
        $response = $this->withSession(['is_admin' => true])
            ->postJson(route('admin.jasa.reorder'), [
                'ordered_ids' => [$j2->id, $j1->id, $j3->id, $j4->id, $j5->id],
            ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertEquals(1, $j2->fresh()->sort_order);
        $this->assertEquals(2, $j1->fresh()->sort_order);
        $this->assertEquals(3, $j3->fresh()->sort_order);
        $this->assertEquals(4, $j4->fresh()->sort_order);
        $this->assertEquals(5, $j5->fresh()->sort_order);
    }

    public function test_reorder_service_from_5_to_2(): void
    {
        $j1 = $this->createJasa('Pelatihan Dasar Drone', 1);
        $j2 = $this->createJasa('Sewa & Operator Video Booth', 2);
        $j3 = $this->createJasa('Manajemen Media Sosial', 3);
        $j4 = $this->createJasa('Pembuatan Website Instansi/UMKM', 4);
        $j5 = $this->createJasa('Jasa Foto & Video Acara', 5);

        // Skenario 2: Mengubah nomor urut 5 menjadi 2
        $response = $this->withSession(['is_admin' => true])
            ->postJson(route('admin.jasa.reorder'), [
                'ordered_ids' => [$j1->id, $j5->id, $j2->id, $j3->id, $j4->id],
            ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertEquals(1, $j1->fresh()->sort_order);
        $this->assertEquals(2, $j5->fresh()->sort_order);
        $this->assertEquals(3, $j2->fresh()->sort_order);
        $this->assertEquals(4, $j3->fresh()->sort_order);
        $this->assertEquals(5, $j4->fresh()->sort_order);
    }

    public function test_reorder_service_from_1_to_5(): void
    {
        $j1 = $this->createJasa('Pelatihan Dasar Drone', 1);
        $j2 = $this->createJasa('Sewa & Operator Video Booth', 2);
        $j3 = $this->createJasa('Manajemen Media Sosial', 3);
        $j4 = $this->createJasa('Pembuatan Website Instansi/UMKM', 4);
        $j5 = $this->createJasa('Jasa Foto & Video Acara', 5);

        // Skenario 3: Memindahkan nomor urut 1 menjadi 5
        $response = $this->withSession(['is_admin' => true])
            ->postJson(route('admin.jasa.reorder'), [
                'ordered_ids' => [$j2->id, $j3->id, $j4->id, $j5->id, $j1->id],
            ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertEquals(1, $j2->fresh()->sort_order);
        $this->assertEquals(2, $j3->fresh()->sort_order);
        $this->assertEquals(3, $j4->fresh()->sort_order);
        $this->assertEquals(4, $j5->fresh()->sort_order);
        $this->assertEquals(5, $j1->fresh()->sort_order);
    }

    public function test_reorder_with_orders_dictionary_preserves_strict_contiguous_sequence(): void
    {
        $j1 = $this->createJasa('Jasa A', 1);
        $j2 = $this->createJasa('Jasa B', 2);
        $j3 = $this->createJasa('Jasa C', 3);

        // Skenario 4 & 5: Mengubah beberapa urutan & memastikan tidak ada nomor ganda/terlewat
        $response = $this->withSession(['is_admin' => true])
            ->postJson(route('admin.jasa.reorder'), [
                'orders' => [
                    $j3->id => 10,
                    $j1->id => 50,
                    $j2->id => 99,
                ],
            ]);

        $response->assertStatus(200);

        // Must be normalized to clean 1, 2, 3 with no gaps or duplicates
        $orders = Product::where('type', 'jasa')->orderBy('sort_order')->pluck('sort_order')->all();
        $this->assertEquals([1, 2, 3], $orders);
        $this->assertEquals(1, $j3->fresh()->sort_order);
        $this->assertEquals(2, $j1->fresh()->sort_order);
        $this->assertEquals(3, $j2->fresh()->sort_order);
    }

    public function test_order_persists_correctly_on_index_reload(): void
    {
        $j1 = $this->createJasa('Jasa A', 1);
        $j2 = $this->createJasa('Jasa B', 2);

        // Skenario 6: Memastikan urutan tetap benar setelah halaman dimuat ulang
        $this->withSession(['is_admin' => true])
            ->postJson(route('admin.jasa.reorder'), [
                'ordered_ids' => [$j2->id, $j1->id],
            ]);

        $indexResponse = $this->withSession(['is_admin' => true])
            ->get(route('admin.index', ['type' => 'jasa']));

        $indexResponse->assertStatus(200);
        $products = $indexResponse->viewData('products');
        $this->assertEquals($j2->id, $products->first()->id);
        $this->assertEquals($j1->id, $products->last()->id);
    }

    public function test_crud_jasa_still_functions_properly(): void
    {
        // Skenario 8: Memastikan fitur tambah, edit, dan hapus jasa tetap berfungsi
        // 1. Create Jasa
        $createResponse = $this->withSession(['is_admin' => true])
            ->post(route('admin.store'), [
                'name' => 'Jasa Baru Uji Coba',
                'type' => 'jasa',
                'category_id' => $this->category->id,
                'price_label' => 'Rp750.000',
                'price' => 750000,
                'duration_label' => '2 hari kerja',
            ]);

        $createResponse->assertRedirect();
        $this->assertDatabaseHas('products', ['name' => 'Jasa Baru Uji Coba']);
        $created = Product::where('name', 'Jasa Baru Uji Coba')->first();

        // 2. Edit Jasa
        $editResponse = $this->withSession(['is_admin' => true])
            ->get(route('admin.edit', $created));
        $editResponse->assertStatus(200);

        // 3. Update Jasa
        $updateResponse = $this->withSession(['is_admin' => true])
            ->put(route('admin.update', $created), [
                'name' => 'Jasa Baru Uji Coba Diperbarui',
                'type' => 'jasa',
                'category_id' => $this->category->id,
                'price_label' => 'Rp800.000',
                'price' => 800000,
            ]);
        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('products', ['name' => 'Jasa Baru Uji Coba Diperbarui']);

        // 4. Delete Jasa
        $deleteResponse = $this->withSession(['is_admin' => true])
            ->delete(route('admin.destroy', $created));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $created->id]);
    }
}
