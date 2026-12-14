<?php

namespace Tests\Feature;

use App\Models\Kurir;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KurirTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_mengembalikan_pagination_dan_urutan_nama_default(): void
    {
        Kurir::create([
            'nama' => 'Zaki Pratama',
            'telepon' => '081234567890',
            'tipe_kendaraan' => 'Sepeda Motor',
            'level' => 1,
        ]);

        // Gunakan nilai enum yang valid
        Kurir::query()->delete();

        Kurir::create([
            'nama' => 'Zaki Pratama',
            'telepon' => '081234567890',
            'tipe_kendaraan' => 'Sepeda Motor',
            'level' => 1,
        ]);

        Kurir::create([
            'nama' => 'Andi Wijaya',
            'telepon' => '081234567891',
            'tipe_kendaraan' => 'Mobil',
            'level' => 2,
        ]);

        $response = $this->getJson('/api/kurir');

        $response->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.data.0.nama', 'Andi Wijaya')
            ->assertJsonPath('data.data.1.nama', 'Zaki Pratama');
    }

    public function test_index_bisa_diurutkan_berdasarkan_tanggal_didaftarkan(): void
    {
        $kurirLama = Kurir::create([
            'nama' => 'Zaki Pratama',
            'telepon' => '081234567890',
            'tipe_kendaraan' => 'Sepeda Motor',
            'level' => 1,
        ]);
        $kurirLama->created_at = now()->subDays(2);
        $kurirLama->save();

        $kurirBaru = Kurir::create([
            'nama' => 'Andi Wijaya',
            'telepon' => '081234567891',
            'tipe_kendaraan' => 'Mobil',
            'level' => 2,
        ]);
        $kurirBaru->created_at = now();
        $kurirBaru->save();

        $response = $this->getJson('/api/kurir?sort_by=tanggal_daftar&order=asc');

        $response->assertStatus(200)
            ->assertJsonPath('data.data.0.nama', 'Zaki Pratama')
            ->assertJsonPath('data.data.1.nama', 'Andi Wijaya');
    }

    public function test_index_bisa_mencari_nama_dengan_kata_kunci_terpisah(): void
    {
        Kurir::create([
            'nama' => 'Budiono Hadi Agung',
            'telepon' => '081234567892',
            'tipe_kendaraan' => 'Mobil',
            'level' => 3,
        ]);

        Kurir::create([
            'nama' => 'Siti Aminah',
            'telepon' => '081234567893',
            'tipe_kendaraan' => 'Sepeda Motor',
            'level' => 1,
        ]);

        $response = $this->getJson('/api/kurir?search=budi+agung');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.nama', 'Budiono Hadi Agung');
    }

    public function test_index_bisa_filter_berdasarkan_level(): void
    {
        Kurir::create([
            'nama' => 'Andika Pratama',
            'telepon' => '08908765432',
            'tipe_kendaraan' => 'Sepeda Motor',
            'level' => 1,
        ]);

        Kurir::create([
            'nama' => 'Cantika Putri',
            'telepon' => '08998765432',
            'tipe_kendaraan' => 'Sepeda Motor',
            'level' => 2,
        ]);

        Kurir::create([
            'nama' => 'Agus Subagio',
            'telepon' => '08978674521',
            'tipe_kendaraan' => 'Mobil',
            'level' => 3,
        ]);

        $response = $this->getJson('/api/kurir?level=2,3');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data.data');
    }

    public function test_show_mengembalikan_detail_kurir(): void
    {
        $kurir = Kurir::create([
            'nama' => 'Budi Santoso',
            'telepon' => '081299998888',
            'tipe_kendaraan' => 'Sepeda Motor',
            'level' => 4,
        ]);

        $response = $this->getJson("/api/kurir/{$kurir->id_kurir}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id_kurir', $kurir->id_kurir)
            ->assertJsonPath('data.nama', 'Budi Santoso');
    }

    public function test_store_berhasil_menyimpan_data_ke_database(): void
    {
        $payload = [
            'nama' => 'Rizky Ramadhan',
            'telepon' => '081234567899',
            'tipe_kendaraan' => 'Mobil',
            'level' => 5,
        ];

        $response = $this->postJson('/api/kurir', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('status', true);

        $this->assertDatabaseHas('kurir', [
            'nama' => 'Rizky Ramadhan',
            'telepon' => '081234567899',
            'tipe_kendaraan' => 'Mobil',
            'level' => 5,
        ]);
    }

    public function test_store_gagal_jika_validasi_tidak_terpenuhi(): void
    {
        $payload = [
            'nama' => '',
            'telepon' => '081234567899',
            'tipe_kendaraan' => 'Pesawat', // Tidak valid
            'level' => 10, // Maksimal 5
        ];

        $response = $this->postJson('/api/kurir', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nama', 'tipe_kendaraan', 'level']);
    }

    public function test_update_berhasil_mengubah_data_di_database(): void
    {
        $kurir = Kurir::create([
            'nama' => 'Nama Lama',
            'telepon' => '081200001111',
            'tipe_kendaraan' => 'Sepeda Motor',
            'level' => 1,
        ]);

        $response = $this->putJson("/api/kurir/{$kurir->id_kurir}", [
            'nama' => 'Nama Baru',
            'tipe_kendaraan' => 'Mobil',
            'level' => 4,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', true);

        $this->assertDatabaseHas('kurir', [
            'id_kurir' => $kurir->id_kurir,
            'nama' => 'Nama Baru',
            'tipe_kendaraan' => 'Mobil',
            'level' => 4,
        ]);
    }

    public function test_destroy_berhasil_menghapus_data_dari_database(): void
    {
        $kurir = Kurir::create([
            'nama' => 'Kurir Hapus',
            'telepon' => '081277776666',
            'tipe_kendaraan' => 'Sepeda Motor',
            'level' => 2,
        ]);

        $response = $this->deleteJson("/api/kurir/{$kurir->id_kurir}");

        $response->assertStatus(200)
            ->assertJsonPath('status', true);

        $this->assertDatabaseMissing('kurir', [
            'id_kurir' => $kurir->id_kurir,
        ]);
    }
}
