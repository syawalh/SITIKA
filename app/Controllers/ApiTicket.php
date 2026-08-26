<?php

namespace App\Controllers;

use App\Models\TicketModel;
use CodeIgniter\API\ResponseTrait;

class ApiTicket extends BaseController
{
    use ResponseTrait;

    private function checkAuth()
    {
        $apiKey = $this->request->getHeaderLine('X-API-KEY');
        if ($apiKey !== 'SITIKA-API-2026') {
            return false;
        }
        return true;
    }

    public function index()
    {
        if (!$this->checkAuth()) return $this->failUnauthorized('API Key tidak valid atau tidak ditemukan.');

        $model = new TicketModel();
        $tickets = $model->orderBy('created_at', 'DESC')->findAll();
        
        return $this->respond([
            'status' => 200,
            'message' => 'Berhasil mengambil data tiket',
            'data' => $tickets
        ], 200);
    }

    public function show($id = null)
    {
        if (!$this->checkAuth()) return $this->failUnauthorized('API Key tidak valid atau tidak ditemukan.');

        $model = new TicketModel();
        $ticket = $model->find($id);

        if ($ticket) {
            return $this->respond([
                'status' => 200,
                'message' => 'Detail tiket ditemukan',
                'data' => $ticket
            ], 200);
        }

        return $this->failNotFound('Tiket dengan ID tersebut tidak ditemukan.');
    }

    public function create()
    {
        if (!$this->checkAuth()) return $this->failUnauthorized('API Key tidak valid atau tidak ditemukan.');

        $model = new TicketModel();
        
        // Generate kode tiket
        $today = date('Ymd');
        $prefix = 'TKT-' . $today . '-';
        $lastTicket = $model->like('code', $prefix, 'after')->orderBy('id', 'DESC')->first();
        $newNumber = $lastTicket ? str_pad((int) substr($lastTicket['code'], -4) + 1, 4, '0', STR_PAD_LEFT) : '0001';
        $kodeTiket = $prefix . $newNumber;

        $data = [
            'code'        => $kodeTiket,
            'reporter_id' => $this->request->getVar('reporter_id'),
            'category_id' => $this->request->getVar('category_id'),
            'title'       => $this->request->getVar('title'),
            'location'    => $this->request->getVar('location'),
            'description' => $this->request->getVar('description'),
            'urgency'     => $this->request->getVar('urgency'),
            'status'      => 'OPEN'
        ];

        if ($model->insert($data)) {
            return $this->respondCreated([
                'status' => 201,
                'message' => 'Tiket berhasil dibuat',
                'ticket_code' => $kodeTiket
            ], 'Tiket Created');
        }

        return $this->fail('Gagal membuat tiket, periksa kembali input Anda.', 400);
    }

    public function updateStatus($id = null)
    {
        if (!$this->checkAuth()) return $this->failUnauthorized('API Key tidak valid atau tidak ditemukan.');

        $model = new TicketModel();
        $ticket = $model->find($id);

        if (!$ticket) {
            return $this->failNotFound('Tiket tidak ditemukan.');
        }

        // Karena PATCH di PHP/CI4 terkadang datanya harus diambil via raw input
        $input = $this->request->getRawInput();
        $newStatus = $input['status'] ?? null;
        $note = $input['resolution_note'] ?? null;

        if (!$newStatus) {
            return $this->fail('Kolom status wajib diisi.', 400);
        }

        $model->update($id, [
            'status' => $newStatus,
            'resolution_note' => $note
        ]);

        return $this->respond([
            'status' => 200,
            'message' => 'Status tiket berhasil diupdate melalui API'
        ], 200);
    }
}