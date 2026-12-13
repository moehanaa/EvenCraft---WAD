<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TicketCategoryResource;
use App\Models\TicketCategory;
use Illuminate\Http\Request;

class TicketCategoryController extends Controller
{
    /**
     * GET /api/tickets
     * Menampilkan semua data kategori tiket (Status 200)
     */
    public function index()
    {
        return TicketCategoryResource::collection(TicketCategory::all());
    }

    /**
     * POST /api/tickets
     * Menambah kategori tiket baru (Status 201)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|max:100',
            'tipe_tier'     => 'required|in:Early Bird,Regular,VIP',
            'harga'         => 'required|numeric',
            'kuota'         => 'required|numeric',
            'event_id'      => 'nullable|max:20',
            'deskripsi'     => 'nullable|max:200',
            'periode_jual'  => 'nullable|max:100',
        ]);

        // Berikan nilai default event_id jika tidak dikirim dari Postman
        if (empty($data['event_id'])) {
            $data['event_id'] = 'EVT-001';
        }

        if (!isset($data['terjual'])) {
            $data['terjual'] = 0;
        }

        return new TicketCategoryResource(TicketCategory::create($data));
    }

    /**
     * GET /api/tickets/{ticket}
     * Menampilkan detail satu data kategori tiket (Status 200)
     */
    public function show(TicketCategory $ticket)
    {
        return new TicketCategoryResource($ticket);
    }

    /**
     * PUT /api/tickets/{ticket}
     * Mengubah data kategori tiket (Status 200)
     */
    public function update(Request $request, TicketCategory $ticket)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|max:100',
            'tipe_tier'     => 'required|in:Early Bird,Regular,VIP',
            'harga'         => 'required|numeric',
            'kuota'         => 'required|numeric',
            'event_id'      => 'nullable|max:20',
            'deskripsi'     => 'nullable|max:200',
            'periode_jual'  => 'nullable|max:100',
        ]);

        $ticket->update($data);

        return new TicketCategoryResource($ticket);
    }

    /**
     * DELETE /api/tickets/{ticket}
     * Menghapus satu kategori tiket (Status 204)
     */
    public function destroy(TicketCategory $ticket)
    {
        $ticket->delete();

        return response()->noContent();
    }
}
