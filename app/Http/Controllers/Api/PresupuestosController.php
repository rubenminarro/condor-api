<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Exception;
use App\Http\Requests\AprobarPresupuestoRequest;
use App\Http\Requests\ReAbrirPresupuestoRequest;
use App\Models\PresCabecera;
use App\Models\PresDetalleVarios;
use App\Models\PresHistoricoEstado;
use App\Models\SecUser;
use App\Models\Sucursal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Enums\EstadoPresupuestos;
use App\Services\TotalPresupuestoService;
use App\Services\TotalPresupuestoVersionadoService;
use App\Services\OtService;
use App\Services\SucursalService;
use App\Mail\PresupuestadorMail;


class PresupuestosController extends Controller
{
    
    protected $totalPresupuestoService;
    protected $totalPresupuestoVersionadoService;
    protected $otService;
    protected $sucursalService;

    public function __construct(TotalPresupuestoService $totalPresupuestoService, TotalPresupuestoVersionadoService $totalPresupuestoVersionadoService, OtService $otService, SucursalService $sucursalService)
    {
        $this->totalPresupuestoService = $totalPresupuestoService;
        $this->totalPresupuestoVersionadoService = $totalPresupuestoVersionadoService;
        $this->otService = $otService;
        $this->sucursalService = $sucursalService;
    }

    public function aprobarPresupuesto(AprobarPresupuestoRequest $request, $presupuestoId)
    {

        try {
        
            DB::beginTransaction();

            if($request->versionado == 1 || $request->versionado  == 2){
                
                PresDetalleVarios::where('descripcion', "'MATERIALES AUXILIARES'")
                    ->where('idpresupuesto', $presupuestoId)
                    ->delete();

                $totalPresupuestoVersionado = $this->totalPresupuestoVersionadoService->calcularTotal($presupuestoId, $request->versionado);

                PresHistoricoEstado::create([
                    'idpresupuesto'    => $presupuestoId,
                    'idestado'           => EstadoPresupuestos::APROBADO,
                    'fechahora'            => now(),
                    'usuario'          =>  $request->usuario,
                    'montopresupuesto' => $totalPresupuestoVersionado,
                ]);
                
            }else{
                
                $totalPresupuesto = $this->totalPresupuestoService->calcularTotal($presupuestoId);

                PresHistoricoEstado::create([
                    'idpresupuesto'    => $presupuestoId,
                    'idestado'           => EstadoPresupuestos::APROBADO,
                    'fechahora'            => now(),
                    'usuario'          =>  $request->usuario,
                    'montopresupuesto' => $totalPresupuesto,
                ]);
                
            }
            
            PresCabecera::where('idpresupuesto', $presupuestoId)->update(['estado' => EstadoPresupuestos::APROBADO]);

            $asunto = "Presupuesto Nro. ".$request->nro_presupuesto." Aprobado !";
            
            $mensaje = "<p>NRO. OT: ".$request->nro_ot."</p>";
            $mensaje .= "<p>CLIENTE: ".base64_decode($request->cliente)."</p>";
            
            $cuerpo = ['mensaje' => $mensaje];

            $emails = SecUser::where('IdSucursal', $request->filial_id)
            ->where('active', 'Y')
            ->whereHas('groups', function ($q) {
                $q->whereIn('description', ['Torre Control', 'Consultor Repuestos']);
            })
            ->pluck('email');

            $emails = collect($emails)->implode(';');

            Mail::to($emails)->send(new PresupuestadorMail($asunto,$cuerpo));
            //Mail::to('ruben.minarro@grupocondor.com.py')->send(new PresupuestadorMail($asunto,$cuerpo));

            DB::commit();
            
            return response()->json([
                'status' => 'success',
                'data' => $asunto
            ], 200);

        } catch (Exception $e) {

            DB::rollBack();
            
            return response()->json([
                'status' => 'error',
                'message' => 'Ha ocurrido un error durante la aprobación del presupuesto.',
                'error_details' => $e->getMessage()
            ], 404);

        }

    }

    public function reabrirPresupuesto(ReAbrirPresupuestoRequest $request, $presupuestoId)
    {
        $filialReal = $this->sucursalService->sucursalId($request->filial_id);

        $cantidadOT = $this->otService->verificarOtAbierta($request->nro_ot, $request->chasis, $request->filial_id, $filialReal);

        if($cantidadOT > 0){

            try {
        
                DB::beginTransaction();

                PresCabecera::where('idpresupuesto', $presupuestoId)->update(['estado' => EstadoPresupuestos::ABIERTO, 'fechavencimiento' => null]);

                PresHistoricoEstado::create([
                    'idpresupuesto'    => $presupuestoId,
                    'idestado'           => EstadoPresupuestos::ABIERTO,
                    'fechahora'            => now(),
                    'usuario'          =>  $request->usuario,
                    'montopresupuesto' => 0,
                ]);

                return response()->json([
                    'status' => 'success',
                    'data' => 'EL proceso de la reapertura del presupuesto finalizo correctamente'
                ], 200);

                DB::commit();

            } catch (Exception $e) {

                DB::rollBack();
                
                return response()->json([
                    'status' => 'error',
                    'message' => 'Ha ocurrido un error durante la reapertura del presupuesto',
                    'error_details' => $e->getMessage()
                ], 404);

            }

        }else{
            return response()->json([
                'status' => 'ot-cerrada',
                'message' => 'No se pudo realizar la reapertura del presupuesto, la orden de trabajo debe estar abierta'
            ], 200);
        }
    }
}
