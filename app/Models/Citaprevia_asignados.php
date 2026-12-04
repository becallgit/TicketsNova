<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citaprevia_asignados extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_user',
        'id_ticket'
    ];
   protected $table = "citaprevia_asignados";
   public function ticketcp()
   {
       return $this->belongsTo(Ticket::class, 'id_ticket', 'id');
   }

   public function usercp()
   {
       return $this->belongsTo(User::class, 'id_user', 'id');
   }
}
