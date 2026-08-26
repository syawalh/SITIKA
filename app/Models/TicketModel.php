<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketModel extends Model
{
    protected $table      = 'tickets';
    protected $primaryKey = 'id';
    
    protected $allowedFields = [
        'code', 'reporter_id', 'category_id', 'title', 
        'location', 'description', 'urgency', 'status', 'resolution_note'
    ];

    public function getFilteredTickets($role, $userId, $filters = [])
    {
        if ($role === 'PELAPOR') {
            $this->where('reporter_id', $userId);
        }

        if (!empty($filters['keyword'])) {
            $this->groupStart()
                 ->like('code', $filters['keyword'])
                 ->orLike('title', $filters['keyword'])
                 ->groupEnd();
        }

        if (!empty($filters['category_id'])) {
            $this->where('category_id', $filters['category_id']);
        }
        if (!empty($filters['urgency'])) {
            $this->where('urgency', $filters['urgency']);
        }
        if (!empty($filters['status'])) {
            $this->where('status', $filters['status']);
        }

        $this->orderBy('created_at', 'DESC');
        
        return [
            'tickets' => $this->paginate(10),
            'pager'   => $this->pager
        ];
    }
}