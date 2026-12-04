<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tickets_citaprevia extends Model
{
    use HasFactory;
    protected $fillable = [
        'idlogcall',
        'para',
        'nombre_cliente',
        'team_id',
        'matricula',
        'telefono',
        'observaciones_ticket',
        'estado',
        'creado',
        'cerrado',
        'kilometros'
    ];
   protected $table = "tickets_citaprevia";
   public function equipo()
   {
       return $this->belongsTo(Team::class, 'team_id');
   }
  
   public function ticketAsignadoCP()
   {
       return $this->hasOne(Citaprevia_asignados::class, 'id_ticket', 'id');
   }

    public function asignacionesCP()
    {
        return $this->hasMany(Citaprevia_asignados::class, 'id_ticket');
    }

    public function usuarioAsignadoCP()
    {
        return $this->hasOneThrough(User::class, Citaprevia_asignados::class, 'id_ticket', 'id', 'id', 'id_user');
    }
}


