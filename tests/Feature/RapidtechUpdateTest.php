<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use App\Support\Usaha;
use App\Support\XlsxWriter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;
use ZipArchive;

class RapidtechUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_layout_mengikuti_tema_os_tanpa_tombol_manual(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertSee('prefers-color-scheme: light', false);
        $response->assertDontSee('data-ganti-tema', false);
        $response->assertDontSee("localStorage.getItem('rapidtech-theme')", false);
    }

    public function test_export_pelanggan_excel_butuh_login_dan_menghasilkan_xlsx_valid(): void
    {
        $this->get(route('admin.customers.export'))->assertRedirect(route('admin.login'));

        $admin = User::factory()->create();
        $customer = Customer::create([
            'nama' => 'Budi Santoso',
            'wa' => '6282199990000',
            'catatan' => 'Pelanggan tetap',
        ]);
        Invoice::create([
            'nomor' => 'RT-2612-0001',
            'customer_id' => $customer->id,
            'tanggal' => '2026-12-10',
            'perangkat' => 'ASUS ROG Strix',
            'layanan' => 'Cleaning + Repasta',
            'keluhan' => 'Cepat panas',
            'pengerjaan' => 'Cleaning kipas dan repasta',
            'teknisi' => 'Naufal',
            'total' => 150000,
            'status_bayar' => 'lunas',
            'metode_bayar' => 'QRIS',
            'garansi_sampai' => '2027-02-10',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.customers.export'));
        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $file = $response->getFile();
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($file->getPathname()) === true);
        $sheet1 = $zip->getFromName('xl/worksheets/sheet1.xml');
        $sheet2 = $zip->getFromName('xl/worksheets/sheet2.xml');
        $zip->close();

        $this->assertStringContainsString('Budi Santoso', $sheet1);
        $this->assertStringContainsString('RT-2612-0001', $sheet2);
        $this->assertStringContainsString('ASUS ROG Strix', $sheet2);
    }

    public function test_statistik_laptop_ditangani_bertambah_otomatis_saat_invoice_dibuat(): void
    {
        $awal = (int) config('rapidtech.statistik.laptop_awal');
        $this->assertSame($awal, Usaha::laptopDitangani());

        $customer = Customer::create(['nama' => 'Andi', 'wa' => '6281234567890']);
        Invoice::create([
            'nomor' => 'RT-2612-0099',
            'customer_id' => $customer->id,
            'tanggal' => Carbon::today()->toDateString(),
            'perangkat' => 'Lenovo IdeaPad',
            'layanan' => 'Install Ulang OS',
            'keluhan' => 'Windows lambat',
            'total' => 100000,
            'status_bayar' => 'lunas',
        ]);

        $this->assertSame($awal + 1, Usaha::laptopDitangani());

        $this->getJson(route('statistik'))
            ->assertOk()
            ->assertExactJson(['laptop_ditangani' => $awal + 1]);
    }

    public function test_beranda_lama_dan_baru_memuat_lokasi_rumahan_video_dan_take_away(): void
    {
        foreach (['lama', 'baru'] as $tampilan) {
            config(['app.tampilan' => $tampilan]);

            $response = $this->get('/');
            $response->assertOk();
            $response->assertSee('data-laptop-ditangani', false);
            $response->assertSee('Rumah Teknisi', false);
            $response->assertSee('foto-lokasi-modal', false);
            $response->assertSee('data-zoom-lokasi', false);
            $response->assertDontSee('segera ditambahkan', false);
            $response->assertSee('Jemput / Take Away Tim', false);
            $response->assertSee('Kirim via Kurir / Ojol', false);
            $response->assertSee('Sorotan RapidTech.mrq', false);
            $response->assertSee('video-desktop-only', false);
            $response->assertSee('https://www.instagram.com/reel/DfldUKHCHvw/embed/', false);
            $response->assertSee('https://www.instagram.com/reel/DftgwjmiGrr/embed/', false);
            $response->assertSee('https://www.instagram.com/reel/DgAoOKUizwE/embed/', false);
            $response->assertSee('https://www.instagram.com/reel/DgmVUHDCpLr/embed/', false);
        }
    }

    public function test_parser_video_instagram_mengubah_link_reel_menjadi_url_embed(): void
    {
        config([
            'rapidtech.video' => [
                [
                    'judul' => 'Cleaning Laptop Gaming',
                    'kategori' => 'Cleaning + Repasta',
                    'instagram' => 'https://www.instagram.com/reel/AbCdEf12345/?igsh=xyz',
                ],
            ],
        ]);

        $videos = Usaha::video();
        $this->assertCount(1, $videos);
        $this->assertSame('instagram', $videos[0]['tipe']);
        $this->assertSame('https://www.instagram.com/reel/AbCdEf12345/embed/', $videos[0]['src']);
    }
}
