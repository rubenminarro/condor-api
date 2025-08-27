<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fzstadat;
use App\Models\Kddap;
use App\Http\Resources\DatosClientesResource;
use App\Services\Db2Service;

class ClientesController extends Controller
{   
    protected $db2Service;

    public function __construct(Db2Service $db2Service)
    {
        $this->db2Service = $db2Service;
    }
    
    public function obtenerDatosClientes(Request $request)
    {
        
        $selectNroCliente = 'SUBSTR(f00001,28,8) AS "nrocliente", SUBSTR(k00001,2,18) AS "chasis"';

        $queryNroCliente1 = Fzstadat::selectRaw($selectNroCliente)
            ->byMatricula($request->matricula);
        
        $queryNroCliente2 = (new Fzstadat)->setTable('QS36FIDI.FZSTADAT')
            ->selectRaw($selectNroCliente)
            ->byMatricula($request->matricula);

        $resultNroCliente = $queryNroCliente1->unionAll($queryNroCliente2)
            ->orderBy('nrocliente')
            ->first();
        
        if(!$resultNroCliente){
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $nroCliente = trim($this->db2Service->ebcdicToUtf8($resultNroCliente->nrocliente));
        $chasis = trim($this->db2Service->ebcdicToUtf8($resultNroCliente->chasis));

        $selectDatoCliente = 'DISTINCT TRIM(SUBSTR(K00001,1,8)) as "cliente",  SUBSTR(F00001,19,30) as "nombre", SUBSTR(F00001,199,14) as "telpri"';

        $queryDatosCliente1 = Kddap::selectRaw($selectDatoCliente)
            ->byNroCliente($nroCliente);

        $queryDatosCliente2 = (new Kddap)->setTable('QS36F.kDDAP')
            ->selectRaw($selectDatoCliente)
            ->byNroCliente($nroCliente);

        $resultDatosCliente = $queryDatosCliente1->unionAll($queryDatosCliente2)
            ->orderBy('cliente')
            ->first();

        if(!$resultDatosCliente){
            return response()->json(['message' => 'Datos del Cliente no encontrado'], 404);
        }    

        $resultDatosCliente->cliente = $nroCliente;
        $resultDatosCliente->nombre = $this->db2Service->ebcdicToUtf8($resultDatosCliente->nombre);
        $resultDatosCliente->chasis = $chasis;
        $resultDatosCliente->telpri = trim($this->db2Service->ebcdicToUtf8($resultDatosCliente->telpri));

        return new DatosClientesResource($resultDatosCliente);
    }

    
}
