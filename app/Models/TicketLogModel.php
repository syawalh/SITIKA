<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketLogModel extends Model
{
    protected $table      = 'ticket_logs';
    protected $primaryKey = 'id';
    
    protected $allowedFields = ['ticket_id', 'user_id', 'old_status', 'new_status', 'note'];
}