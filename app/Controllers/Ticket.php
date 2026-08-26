<?php

namespace App\Controllers;

use App\Models\TicketModel;
use App\Models\CategoryModel;
use App\Models\TicketLogModel;

class Ticket extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $ticketModel = new TicketModel();
        $categoryModel = new CategoryModel();

        $filters = [
            'keyword'     => $this->request->getGet('keyword'),
            'category_id' => $this->request->getGet('category_id'),
            'urgency'     => $this->request->getGet('urgency'),
            'status'      => $this->request->getGet('status')
        ];

        $role = $session->get('role');
        $userId = $session->get('id');

        $result = $ticketModel->getFilteredTickets($role, $userId, $filters);

        $data = [
            'tickets'    => $result['tickets'],
            'pager'      => $result['pager'],
            'categories' => $categoryModel->findAll(),
            'filters'    => $filters,
            'role'       => $role
        ];

        return view('ticket_index', $data);
    }

    public function create()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'PELAPOR') {
            return redirect()->to('/'); // Hanya pelapor yang boleh buka form ini
        }

        $categoryModel = new CategoryModel();
        $data['categories'] = $categoryModel->findAll();
        $data['name'] = $session->get('name');
        
        return view('ticket_create', $data);
    }

    public function store()
    {
        $session = session();
        $ticketModel = new TicketModel();

        $today = date('Ymd');
        $prefix = 'TKT-' . $today . '-';
        
        $lastTicket = $ticketModel->like('code', $prefix, 'after')
                                  ->orderBy('id', 'DESC')
                                  ->first();
                                  
        if ($lastTicket) {
            $lastNumber = (int) substr($lastTicket['code'], -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        $kodeTiket = $prefix . $newNumber;

        $dataToSave = [
            'code'        => $kodeTiket,
            'reporter_id' => $session->get('id'), 
            'category_id' => $this->request->getPost('category_id'),
            'title'       => $this->request->getPost('title'),
            'location'    => $this->request->getPost('location'),
            'description' => $this->request->getPost('description'),
            'urgency'     => $this->request->getPost('urgency'),
            'status'      => 'OPEN'
        ];

        $ticketModel->insert($dataToSave);
        return redirect()->to('/dashboard');
    }

    public function detail($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $ticketModel = new TicketModel();
        $ticket = $ticketModel->find($id);

        
        if (!$ticket || ($session->get('role') === 'PELAPOR' && $ticket['reporter_id'] != $session->get('id'))) {
            $session->setFlashdata('error', 'Anda tidak memiliki akses ke tiket tersebut.');
            return redirect()->to('/dashboard');
        }

        $categoryModel = new CategoryModel();
        $category = $categoryModel->find($ticket['category_id']);

        $data = [
            'ticket' => $ticket,
            'category_name' => $category ? $category['name'] : 'Tidak diketahui',
            'role' => $session->get('role')
        ];

        return view('ticket_detail', $data);
    }

    public function updateStatus()
    {
        $session = session();
        $isAjax = $this->request->isAJAX(); // Deteksi apakah ini request AJAX
        
        if (!$session->get('logged_in') || $session->get('role') !== 'TEKNISI') {
            if ($isAjax) return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak.']);
            return redirect()->to('/dashboard');
        }

        $ticketId = $this->request->getPost('ticket_id');
        $newStatus = $this->request->getPost('status');
        $note = trim($this->request->getPost('resolution_note'));

        $ticketModel = new TicketModel();
        $ticket = $ticketModel->find($ticketId);

        if ($ticket) {
            $oldStatus = $ticket['status'];
            $validFlow = false;
            
            if ($oldStatus === 'OPEN' && $newStatus === 'IN_PROGRESS') $validFlow = true;
            if ($oldStatus === 'IN_PROGRESS' && $newStatus === 'RESOLVED') $validFlow = true;

            if ($oldStatus === 'RESOLVED') {
                $msg = 'Tiket yang sudah selesai (RESOLVED) tidak dapat diubah lagi.';
                if ($isAjax) return $this->response->setJSON(['success' => false, 'message' => $msg]);
                return redirect()->to('/ticket/detail/' . $ticketId)->with('error', $msg);
            }

            if (!$validFlow) {
                $msg = 'Alur status tidak valid! (OPEN -> IN PROGRESS -> RESOLVED).';
                if ($isAjax) return $this->response->setJSON(['success' => false, 'message' => $msg]);
                return redirect()->to('/ticket/detail/' . $ticketId)->with('error', $msg);
            }

            if ($newStatus === 'RESOLVED' && strlen($note) < 10) {
                $msg = 'Catatan penyelesaian wajib diisi minimal 10 karakter.';
                if ($isAjax) return $this->response->setJSON(['success' => false, 'message' => $msg]);
                return redirect()->to('/ticket/detail/' . $ticketId)->with('error', $msg);
            }

            $logModel = new TicketLogModel();
            $logModel->insert([
                'ticket_id'  => $ticketId,
                'user_id'    => $session->get('id'),
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note'       => $note
            ]);

            $ticketModel->update($ticketId, [
                'status'          => $newStatus,
                'resolution_note' => $note
            ]);
            
            $msg = 'Status tiket berhasil diperbarui!';
            if ($isAjax) return $this->response->setJSON(['success' => true, 'message' => $msg, 'new_status' => $newStatus]);
            return redirect()->to('/ticket/detail/' . $ticketId)->with('success', $msg);
        }

        if ($isAjax) return $this->response->setJSON(['success' => false, 'message' => 'Tiket tidak ditemukan.']);
        return redirect()->to('/dashboard');
    }
}