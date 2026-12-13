<?php

namespace Tests\Feature;

use App\Models\TicketCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 1. GET /api/tickets - Menampilkan semua data (Status 200)
     */
    public function test_can_get_all_tickets_via_api(): void
    {
        TicketCategory::create([
            'event_id'      => 'EVT-001',
            'nama_kategori' => 'Early Bird API Pass',
            'tipe_tier'     => 'Early Bird',
            'harga'         => 99000,
            'kuota'         => 50,
            'terjual'       => 0,
        ]);

        $response = $this->getJson('/api/tickets');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id_tiket',
                        'nama_kategori',
                        'tipe_tier',
                        'harga',
                        'kuota',
                    ]
                ]
            ]);
    }

    /**
     * 2. GET /api/tickets/{id} - Menampilkan detail satu data (Status 200)
     */
    public function test_can_get_single_ticket_by_id_via_api(): void
    {
        $ticket = TicketCategory::create([
            'event_id'      => 'EVT-001',
            'nama_kategori' => 'VIP Executive Pass',
            'tipe_tier'     => 'VIP',
            'harga'         => 350000,
            'kuota'         => 20,
            'terjual'       => 0,
        ]);

        $response = $this->getJson("/api/tickets/{$ticket->id_tiket}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id_tiket'      => $ticket->id_tiket,
                    'nama_kategori' => 'VIP Executive Pass',
                    'tipe_tier'     => 'VIP',
                ]
            ]);
    }

    /**
     * 3. POST /api/tickets - Menambah data baru (Status 201)
     */
    public function test_can_create_ticket_via_api(): void
    {
        $payload = [
            'nama_kategori' => 'Cloud Engineer Pass',
            'tipe_tier'     => 'Regular',
            'harga'         => 175000,
            'kuota'         => 60,
            'deskripsi'     => 'Tiket akses sesi cloud computing',
            'periode_jual'  => '01 Des 2026 - 15 Des 2026',
        ];

        $response = $this->postJson('/api/tickets', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'nama_kategori' => 'Cloud Engineer Pass',
                    'tipe_tier'     => 'Regular',
                ]
            ]);

        $this->assertDatabaseHas('tiket_kategori', [
            'nama_kategori' => 'Cloud Engineer Pass',
            'harga'         => 175000,
        ]);
    }

    /**
     * 4. PUT /api/tickets/{id} - Mengubah data (Status 200)
     */
    public function test_can_update_ticket_via_api(): void
    {
        $ticket = TicketCategory::create([
            'event_id'      => 'EVT-001',
            'nama_kategori' => 'Old Ticket Name',
            'tipe_tier'     => 'Regular',
            'harga'         => 100000,
            'kuota'         => 40,
            'terjual'       => 0,
        ]);

        $updatePayload = [
            'nama_kategori' => 'Updated Ticket Name',
            'tipe_tier'     => 'VIP',
            'harga'         => 250000,
            'kuota'         => 45,
            'deskripsi'     => 'Deskripsi terupdate',
        ];

        $response = $this->putJson("/api/tickets/{$ticket->id_tiket}", $updatePayload);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id_tiket'      => $ticket->id_tiket,
                    'nama_kategori' => 'Updated Ticket Name',
                    'tipe_tier'     => 'VIP',
                ]
            ]);

        $this->assertDatabaseHas('tiket_kategori', [
            'id_tiket'      => $ticket->id_tiket,
            'nama_kategori' => 'Updated Ticket Name',
            'harga'         => 250000,
        ]);
    }

    /**
     * 5. DELETE /api/tickets/{id} - Menghapus data (Status 204)
     */
    public function test_can_delete_ticket_via_api(): void
    {
        $ticket = TicketCategory::create([
            'event_id'      => 'EVT-001',
            'nama_kategori' => 'Ticket To Delete',
            'tipe_tier'     => 'Regular',
            'harga'         => 50000,
            'kuota'         => 10,
            'terjual'       => 0,
        ]);

        $response = $this->deleteJson("/api/tickets/{$ticket->id_tiket}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('tiket_kategori', ['id_tiket' => $ticket->id_tiket]);
    }

    /**
     * Uji Kasus Gagal: POST tanpa kolom wajib (Status 422)
     */
    public function test_post_fails_with_validation_error_422(): void
    {
        $response = $this->postJson('/api/tickets', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nama_kategori', 'tipe_tier', 'harga', 'kuota']);
    }

    /**
     * Uji Kasus Gagal: GET id yang tidak ada (Status 404)
     */
    public function test_get_non_existent_ticket_returns_404(): void
    {
        $response = $this->getJson('/api/tickets/99999');

        $response->assertStatus(404);
    }
}
