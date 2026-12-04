<?php

namespace App\Http\Controllers;

use App\Models\Tickets_citaprevia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;
use Carbon\Carbon;
use App\Mail\NotifyAbierto;
use Illuminate\Support\Facades\Mail;
class ApiCPController extends Controller
{
    public function CreateTicket(Request $request)
    {
        try {
            $idlogcall = $request->input('idlogcall');
            $team_id = $request->input('team_id');
            $nombre_cliente = $request->input('nombre_cliente');
            $matricula = $request->input('matricula');
            $telefono = $request->input('telefono');
            $observaciones = $request->input('observaciones');
            $estado = "Abierto";
            $creado = Carbon::now()->format('Y-m-d H:i:s');
            $kilometros = $request->input('kilometros');
            log::info($observaciones);
            $ticket = Tickets_citaprevia::create([
                'idlogcall' => $idlogcall,
                'team_id' => $team_id,
                'nombre_cliente' => $nombre_cliente,
                'matricula' => $matricula,
                'telefono' => $telefono,
                'observaciones' => $observaciones,
                'creado' => $creado,
                'estado' => $estado,
                'kilometros' => $kilometros
            ]);
            $ticketId = $ticket->id;
            $enlace = "https://asicticket.nova-iberia.es/CP/tickets/$ticketId";
        
            $team = $ticket->team_id;
          if($team == 9){
                try{
                     Mail::to("veronica.sanchez@becallgroup.com")->send(new NotifyAbierto($enlace));
              
                    Log::info("correo enviado a tatiana");
                }catch (Exception $e) {
                    Log::error("Error al enviar el email a tatiana " . $e->getMessage());
                }

              
            }
          
           
            Log::info("Ticket CITA PREVIA creado con ID: " . $ticketId);

            return response()->json([
                'message' => 'Ticket CITA PREVIA creado correctamente',
                'ticket_id' => $ticketId 
            ]);
        } catch (Exception $e) {
            Log::error("Error al crear ticket DE CP con la API: ". $e->getMessage());
            return response()->json([
                'message' => 'Error al crear el ticket CP'
            ], 500);
        }
    }

}

