<?php

namespace App\Controllers;

use App\Models\TicketModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $this->response->setHeader('Cache-Control', 'no-store, max-age=0, no-cache, must-revalidate');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('Expires', '0');

        $session = session();
        
        if (!$session->get('logged_in')) {
            return redirect()->to('/');
        }

        $ticketModel = new TicketModel();
        
        $role = $session->get('role');
        $userId = $session->get('id');

        if ($role === 'PELAPOR') {
            $allTickets = $ticketModel->where('reporter_id', $userId)->orderBy('created_at', 'DESC')->findAll();
            $latestTickets = $ticketModel->where('reporter_id', $userId)->orderBy('created_at', 'DESC')->findAll(5);
        } else {
            $allTickets = $ticketModel->orderBy('created_at', 'DESC')->findAll();
            $latestTickets = $ticketModel->orderBy('created_at', 'DESC')->findAll(5);
        }

        $open = 0; $inProgress = 0; $resolved = 0;
        foreach ($allTickets as $ticket) {
            if ($ticket['status'] === 'OPEN') $open++;
            if ($ticket['status'] === 'IN_PROGRESS') $inProgress++;
            if ($ticket['status'] === 'RESOLVED') $resolved++;
        }

        $data = [
            'name' => $session->get('name'),
            'role' => $role,
            'total' => count($allTickets),
            'open' => $open,
            'in_progress' => $inProgress,
            'resolved' => $resolved,
            'latest_tickets' => $latestTickets
        ];

        return view('dashboard', $data);
    }
}