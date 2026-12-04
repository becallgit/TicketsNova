<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tickets_citaprevia;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Citaprevia_asignados;
use Illuminate\Support\Facades\Log;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use App\Mail\asignadoMail;
use Illuminate\Support\Facades\Mail;
class CitaPreviaController extends Controller
{
    public function ShowTickets(Request $request)
    {
        $username = Auth::user()->username;
    
        
        $query = Tickets_citaprevia::query();

    
     
        if ($request->filled('id')) {
            $query->where('id', $request->input('id'));
        }
    
    
        if ($request->filled('nombre_cliente')) {
            $query->where('nombre_cliente', 'like', '%' . $request->input('nombre_cliente') . '%');
        }
    
        if ($request->filled('matricula')) {
            $query->where('matricula', 'like', '%' . $request->input('matricula') . '%');
        }
    
        if ($request->filled('telefono')) {
            $query->where('telefono', 'like', '%' . $request->input('telefono') . '%');
        }
    
        if ($request->filled('kilometros')) {
            $query->where('kilometros', 'like', '%' . $request->input('kilometros') . '%');
        }
    
        if ($request->filled('creado')) {
            $query->whereDate('creado', '>=', $request->input('creado'));
        }
     if ($request->filled('estado')) {
            $query->where('estado', 'like', '%' . $request->input('estado') . '%');
        }
     
        $tickets = $query->paginate(10)->appends($request->all());
    
        return view('citaprevia.index', compact('username', 'tickets'));
    }

        public function mostrarTicket($id){
        $username = Auth::user()->username;
        $ticket = Tickets_citaprevia::findOrFail($id);
        return view('citaprevia.showTicket', compact('ticket','username'));
    }

     public function getUsersByTicket(Request $request)
    {
        try {
            $ticketId = $request->input('ticket_id');
    
            $ticket = Tickets_citaprevia::find($ticketId);
    
            if (!$ticket) {
                Log::info("Ticket no encontrado con ID: $ticketId");
                return response()->json(['error' => 'Ticket no encontrado'], 404);
            }
    
            $users = User::where('team_id', 9)->get();
    
            return response()->json($users);
        } catch (Exception $e) {
            Log::error('Error al obtener usuarios: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno del servidor'], 500);
        }
    }
    
    public function asignarTicket(Request $request)
    {
        try{
            $id_ticket = $request->input('ticket_id');
            $id_user = $request->input('id_user');
        
            if (empty($id_ticket) || empty($id_user)) {
                Log::error('Ticket ID o User ID vacío', ['ticket_id' => $id_ticket, 'user_id' => $id_user]);
                return redirect()->back()->withErrors('No se pudo asignar el ticket. Por favor, verifica que has seleccionado un usuario.');
            }
    
            Citaprevia_asignados::updateOrCreate(
                ['id_ticket' => $id_ticket],
                ['id_user' => $id_user]
            );
        
            $user = User::find($id_user);
            $username = $user ? $user->username : null;

            Tickets_citaprevia::where('id', $id_ticket)->update([
                'estado'=>"En Curso",
                'para' => $username
    
            ]);
    

            $user = User::find($id_user);
            $email = $user->email;

            $enlace = "https://asicticket.nova-iberia.es/CP/tickets/$id_ticket";
            Mail::to($email)->send(new asignadoMail($enlace));

     

            Log::info("El ticket con id: ". $id_ticket . "se ha asignado al usuario con id: " . $id_user);
            return redirect()->back()->with('success', 'El ticket ha sido asignado correctamente.');
        }catch(Exception $e){
            Log::error('Error al asignar el ticket con id : '. $id_ticket . ' mensaje de error ' . $e->getMessage());
        }

    }

    public function CerrarTicket($id){
        try{

        
            $ticket = Tickets_citaprevia::find($id);
            if ($ticket) {
                $ticket->estado = 'Cerrado';
                $ticket->cerrado = Carbon::now()->format('Y-m-d H:i:s');
                $ticket->save();
            }
            return redirect()->back()->with('success', 'ticket cerrado.');
        }catch(Exception $e){
            Log::error('Error al cerrar el ticket  con id: '.$id . "con mensaje" . $e->getMessage());
        }
    }

     public function MisPeticiones(Request $request)
    {
           $username = Auth::user()->username;
    
         $query= Tickets_citaprevia::where('para', $username);
    
        if ($request->filled('id')) {
            $query->where('id', $request->input('id'));
        }
    
    
        if ($request->filled('nombre_cliente')) {
            $query->where('nombre_cliente', 'like', '%' . $request->input('nombre_cliente') . '%');
        }
    
        if ($request->filled('matricula')) {
            $query->where('matricula', 'like', '%' . $request->input('matricula') . '%');
        }
    
        if ($request->filled('telefono')) {
            $query->where('telefono', 'like', '%' . $request->input('telefono') . '%');
        }
    
        if ($request->filled('kilometros')) {
            $query->where('kilometros', 'like', '%' . $request->input('kilometros') . '%');
        }
    
        if ($request->filled('creado')) {
            $query->whereDate('creado', '>=', $request->input('creado'));
        }
     if ($request->filled('estado')) {
            $query->where('estado', 'like', '%' . $request->input('estado') . '%');
        }
     
        $tickets = $query->paginate(10)->appends($request->all());

    
        return view('citaprevia.mispetis', compact('username', 'tickets'));

         
    }
}