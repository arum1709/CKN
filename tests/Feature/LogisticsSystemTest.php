<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Shipment;
use App\Models\Item;
use App\Models\Warehouse;

class LogisticsSystemTest extends TestCase
{
    public function test_public_tracking_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('CV Cepat Kirim Nusantara');
    }

    public function test_public_tracking_query_shows_shipment(): void
    {
        $shipment = Shipment::first();
        if ($shipment) {
            $response = $this->get('/?resi=' . $shipment->tracking_number);
            $response->assertStatus(200);
            $response->assertSee($shipment->tracking_number);
            $response->assertSee($shipment->current_status);
        }
    }

    public function test_login_page_loads(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke Akun');
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard KPI');
    }

    public function test_authenticated_user_can_view_items(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get('/items');
        $response->assertStatus(200);
        $response->assertSee('Inventaris Stok Barang');
    }

    public function test_authenticated_user_can_view_shipments(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get('/shipments');
        $response->assertStatus(200);
        $response->assertSee('Daftar Surat Jalan & Resi Pengiriman');
    }
}
