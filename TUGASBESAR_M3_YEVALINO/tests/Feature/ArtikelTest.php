<?php

namespace Tests\Feature;

use App\Models\Artikel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArtikelTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_articles_and_filter_controls(): void
    {
        Artikel::create([
            'judul' => 'WiFi Tidak Terhubung',
            'kategori' => 'Jaringan & Wi-Fi',
            'penulis' => 'Desta Vincent',
            'deskripsi' => 'Restart router dan cek konfigurasi IP.',
        ]);

        $response = $this->get(route('artikel.index'));

        $response->assertStatus(200);
        $response->assertSee('Pengelolaan Artikel Solusi');
        $response->assertSee('Tambah Artikel');
        $response->assertSee('Cari judul artikel...');
        $response->assertSee('Semua Kategori');
        $response->assertSee('WiFi Tidak Terhubung');
        $response->assertSee('Jaringan & Wi-Fi', false);
        $response->assertSee('Desta Vincent');
    }

    public function test_index_filters_by_search_and_kategori(): void
    {
        Artikel::create([
            'judul' => 'Router Bermasalah',
            'kategori' => 'Jaringan & Wi-Fi',
            'penulis' => 'Desta Vincent',
            'deskripsi' => 'Cek kabel LAN.',
        ]);

        Artikel::create([
            'judul' => 'Monitor Mati Total',
            'kategori' => 'Hardware',
            'penulis' => 'Budi',
            'deskripsi' => 'Periksa kabel daya.',
        ]);

        $bySearch = $this->get(route('artikel.index', ['search' => 'Router']));
        $bySearch->assertStatus(200);
        $bySearch->assertSee('Router Bermasalah');
        $bySearch->assertDontSee('Monitor Mati Total');

        $byKategori = $this->get(route('artikel.index', ['kategori' => 'Hardware']));
        $byKategori->assertStatus(200);
        $byKategori->assertSee('Monitor Mati Total');
        $byKategori->assertDontSee('Router Bermasalah');
    }

    public function test_create_store_edit_update_and_destroy_article(): void
    {
        $createResponse = $this->get(route('artikel.create'));
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Tambah Artikel Baru');
        $createResponse->assertSee('Kembali');

        $storeResponse = $this->post(route('artikel.store'), [
            'judul' => 'Aplikasi Crash Saat Dibuka',
            'kategori' => 'Software',
            'penulis' => 'Andi',
            'deskripsi' => 'Install ulang dependensi.',
        ]);
        $storeResponse->assertRedirect(route('artikel.index'));

        $artikel = Artikel::firstOrFail();

        $editResponse = $this->get(route('artikel.edit', $artikel));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Edit Artikel Solusi');
        $editResponse->assertSee('Aplikasi Crash Saat Dibuka');

        $updateResponse = $this->put(route('artikel.update', $artikel), [
            'judul' => 'Aplikasi Crash Teratasi',
            'kategori' => 'Software',
            'penulis' => 'Andi',
            'deskripsi' => 'Update ke versi terbaru.',
        ]);
        $updateResponse->assertRedirect(route('artikel.index'));
        $this->assertDatabaseHas('artikels', ['judul' => 'Aplikasi Crash Teratasi']);

        $deleteResponse = $this->delete(route('artikel.destroy', $artikel));
        $deleteResponse->assertRedirect(route('artikel.index'));
        $this->assertDatabaseMissing('artikels', ['id' => $artikel->id]);
    }
}
