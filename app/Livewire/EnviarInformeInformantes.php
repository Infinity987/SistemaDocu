<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EnviarInformeInformantes extends Component
{
    use WithFileUploads;

    public $proyectoId = null;
    public $showModal = false;
    public $archivo_pdf;
    public $asunto_prellenado = '';
    public $detalle_tramite_opciones = [];
    public $para_su = 1;

    public function mount($proyectoId)
    {
        $this->proyectoId = $proyectoId;
        
        // Cargar opciones de "Para su"
        $this->detalle_tramite_opciones = DB::connection('mysql_documentario')
            ->table('detalle_tramite')
            ->select('iddetalle_tramite', 'nombre_detalle_tramite')
            ->get();
            
        $defaultParaSu = $this->detalle_tramite_opciones->firstWhere('nombre_detalle_tramite', 'like', '%conocimiento%') 
                       ?? $this->detalle_tramite_opciones->first();
        $this->para_su = $defaultParaSu ? $defaultParaSu->iddetalle_tramite : 1;
    }

    public function abrirModal()
    {
        $proyecto = DB::connection('mysql_documentario')->table('proyecto_investigacion')->where('id_proyecto', $this->proyectoId)->first();
        $this->asunto_prellenado = "Informe de Lectura de Informantes - Proyecto: " . strtoupper($proyecto->titulo_investigacion);
        $this->showModal = true;
    }

       public function enviarInforme()
    {
        $this->validate([
            'archivo_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        // ⚠️ AJUSTA ESTOS IDs CON LOS DE TU BASE DE DATOS:
        $idTipoDocumento = 3; // ID de "Informe" en tu tabla tipo_documento
        $idDependenciaInvestigacion = 18; // ID de "Unidad de Investigación" (AJUSTAR)
        
        $usuario = Auth::user();
        $emisorId = session('dependencia_id');
        $fechaActual = now()->format('Y-m-d H:i:s');

        try {
            DB::connection('mysql_documentario')->beginTransaction();

            // 1. Calcular correlativo
            $ultimoNumero = DB::connection('mysql_documentario')
                ->table('documentos')
                ->where('idtipo_documento', $idTipoDocumento)
                ->where('emisor', $emisorId)
                ->max('numero_de_exp');
            $nuevoNumeroExp = $ultimoNumero ? (int)$ultimoNumero + 1 : 1;

            // 2. Crear documento en SGD
            $iddocumento = DB::connection('mysql_documentario')->table('documentos')->insertGetId([
                'numero_de_exp'     => $nuevoNumeroExp,
                'fecha_ingreso'     => $fechaActual,
                'asunto'            => $this->asunto_prellenado,
                'folio'             => 1,
                'idtipo_documento'  => $idTipoDocumento,
                'emisor'            => $emisorId,
                'id_user'           => $usuario->id,
                'iddetalle_tramite' => $this->para_su,
                'recomendacion'     => 'Informe conjunto de lectura de informantes.',
                'estado_actu'       => 1,
                'est_firma'         => 1 
            ]);

            // 3. Crear movimiento hacia la Unidad de Investigación
            DB::connection('mysql_documentario')->table('movimiento')->insert([
                'iddocumentos'            => $iddocumento,
                'iddependencias_emior'    => $emisorId,
                'iddependencias_receptor' => $idDependenciaInvestigacion,
                'id_user_receptor'        => null, 
                'fecha_de_envio'          => $fechaActual,
                'idestado'                => 1
            ]);

                                   // 4. ✅ Guardar el PDF (Método infalible: escribe directamente en public/)
            if ($this->archivo_pdf) {
                $nombreArchivoPdf = time() . '_Informe_Informantes_' . $this->proyectoId . '.pdf';
                $destino = public_path('documentos/documentos_director_pdf');
                
                // Asegurar que la carpeta exista
                if (!is_dir($destino)) {
                    mkdir($destino, 0777, true);
                }

                // Leer el contenido del archivo temporal de Livewire
                $rutaTemporal = $this->archivo_pdf->getRealPath();
                $contenido = file_get_contents($rutaTemporal);
                
                // Escribirlo directamente en public/documentos/documentos_director_pdf/
                $rutaFinal = $destino . DIRECTORY_SEPARATOR . $nombreArchivoPdf;
                $guardado = file_put_contents($rutaFinal, $contenido);

                // Verificación explícita
                if (!$guardado || !file_exists($rutaFinal)) {
                    throw new \Exception('No se pudo escribir el archivo en: ' . $rutaFinal);
                }

                DB::connection('mysql_documentario')->table('documenpdf')->insert([
                    'nombre_del_documento' => $nombreArchivoPdf,
                    'fecha_subida'         => $fechaActual,
                    'iddocumentos'         => $iddocumento,
                    'token_pdf'            => \Illuminate\Support\Str::uuid(),
                    'tipo_pdf'             => 1,
                    'usuario_id'           => $usuario->id
                ]);
            }
            // 5. ✅ VINCULAR ESTE DOCUMENTO AL PROYECTO
            DB::connection('mysql_documentario')
                ->table('proyecto_investigacion')
                ->where('id_proyecto', $this->proyectoId)
                ->update([
                    'iddocumentos_informe_informantes' => $iddocumento
                ]);

            DB::connection('mysql_documentario')->commit();

            $this->showModal = false;
            $this->archivo_pdf = null;
            
            session()->flash('success_docente', '✅ Informe de informantes enviado exitosamente a la Unidad de Investigación.');
            
            return redirect()->back();

        } catch (\Throwable $th) {
            DB::connection('mysql_documentario')->rollBack();
            session()->flash('error_global', '❌ Error al enviar el informe: ' . $th->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.enviar-informe-informantes');
    }
}