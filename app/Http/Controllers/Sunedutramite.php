<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Sunedutramite extends Controller
{
    public function index()
    {
        return view('sunedu.index');
    }

    public function generarExcel(Request $request)
    {
        $ids = explode(',', $request->input('ids', ''));
        if (empty($ids) || $ids[0] === '') {
            return back()->with('error', 'Debes seleccionar al menos un registro para generar el Excel.');
        }

        // 1. Obtener configuración institucional (mysql_documentario)
        $config = DB::connection('mysql_documentario')->table('configuracion_institucional')->first();

        // 2. ✅ Obtener registros de SUNEDU (mysql_documentario) - SIN JOIN
        $registrosSunedu = DB::connection('mysql_documentario')
            ->table('registro_grados_titulos')
            ->whereIn('id', $ids)
            ->orderBy('id', 'asc')
            ->get()
            ->keyBy('id');

        if ($registrosSunedu->isEmpty()) {
            return back()->with('error', 'No se encontraron registros.');
        }

        // 3. ✅ Obtener datos de postulantes (mysql) - Consulta separada
        $dnis = $registrosSunedu->pluck('id_alumno')->unique()->toArray();
        
        $postulantes = DB::connection('mysql')
            ->table('postulante')
            ->whereIn('idpostulante', $dnis)
            ->select('idpostulante', 'apellidos_pater_postulante', 'apellidos_mater_postulante', 'nombres_postulante', 'genero_postulante')
            ->get()
            ->keyBy('idpostulante');

        // 4. ✅ Unir datos en memoria
        $registros = $registrosSunedu->map(function($reg) use ($postulantes) {
            $postulante = $postulantes[$reg->id_alumno] ?? null;
            $reg->apellidos_pater = $postulante ? $postulante->apellidos_pater_postulante : '';
            $reg->apellidos_mater = $postulante ? $postulante->apellidos_mater_postulante : '';
            $reg->nombres = $postulante ? $postulante->nombres_postulante : '';
            $reg->sexo = $postulante ? strtoupper($postulante->genero_postulante) : 'F';
            return $reg;
        })->values();

        // 5. Crear Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Encabezados (Mapeo exacto de los 62 campos + étnicos)
        $headers = [
            'COD_UNIV', 'RAZ_SOC', 'FAC_NOM', 'ESC_POS', 'PRIM_APE', 'SEG_APE', 'NOMBRE', 'SEXO', 'DOCU_TIP', 'DOCU_NUM',
            'MATRI_FEC', 'EGRES_FEC', 'ABRE_GYT', 'CARR_PROG', 'DEN_GRAD', 'SEG_ESP', 'PROC_BACH', 'PROC_INST_ORIG', 'PROC_TITULO_PED', 'PROG_ESTU',
            'NUM_CRED', 'MOD_OBT', 'MOD_EST', 'REG_METADATO', 'TRAB_INV', 'REQ_IDM', 'PROG_ACREDIT', 'FEC_INICIO_ACREDIT', 'FEC_FIN_ACREDIT', 'FEC_INI_TRA_TIT',
            'TRAB_INVEST_ORIGINAL', 'MEC_UTI', 'DEP_VER_ORIG', 'PROC_REV_PAIS', 'PROC_REV_UNIV', 'PROC_REV_GRADO', 'CRIT_REV', 'RESO_NUM', 'RESO_FEC', 'RESO_NUM_DUP_NUE',
            'RESO_FEC_DUP_NUE', 'DIPL_FEC_ORG', 'DIPL_FEC_DUP_NUE', 'DIPL_NUM', 'DIPL_TIP_EMI', 'REG_LIBRO', 'REG_FOLIO', 'REG_REGISTRO', 'CARGO1', 'AUTORIDAD1',
            'CARGO2', 'AUTORIDAD2', 'CARGO3', 'AUTORIDAD3', 'PROC_PAIS_EXT', 'PROC_UNIV_EXT', 'PROC_GRADO_EXT', 'REG_OFICIO', 'FEC_MAT_MOD', 'FEC_INICIO_MOD',
            'FEC_FIN_MOD', 'MOD_SUSTENTACIÓN', 'VAR_ETNICA', 'DET_ETNICO', 'LENGUA_IND', 'DET_LENGUA'
        ];

        // Escribir encabezados
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // 6. Llenar datos fila por fila
        $row = 2;
        foreach ($registros as $reg) {
            $col = 'A';
            
            // Función helper para formatear fechas a DD/MM/YYYY
            $fmtDate = function($date) {
                return $date ? \Carbon\Carbon::parse($date)->format('d/m/Y') : '';
            };

            $data = [
                $config->cod_univ ?? '', // 1 - COD_UNIV
                $config->raz_soc ?? '', // 2 - RAZ_SOC
                $reg->carrera_programa ?? '', // 3 - FAC_NOM (varía por alumno)
                '', // 4 - ESC_POS
                $reg->apellidos_pater ?? '', // 5 - PRIM_APE
                $reg->apellidos_mater ?? '', // 6 - SEG_APE
                $reg->nombres ?? '', // 7 - NOMBRE
                $reg->sexo, // 8 - SEXO (M/F)
                '1', // 9 - DOCU_TIP (DNI)
                $reg->id_alumno, // 10 - DOCU_NUM
                $fmtDate($reg->fecha_matricula), // 11 - MATRI_FEC
                $fmtDate($reg->fecha_egresado), // 12 - EGRES_FEC
                'B', // 13 - ABRE_GYT (Bachiller)
                $reg->carrera_programa ?? '', // 14 - CARR_PROG
                'BACHILLER EN EDUCACIÓN', // 15 - DEN_GRAD
                '', // 16 - SEG_ESP
                $reg->procedencia_bachiller ?? '', // 17 - PROC_BACH
                $reg->procedencia_bachiller ?? '', // 18 - PROC_INST_ORIG
                '', // 19 - PROC_TITULO_PED
                $reg->tipo_programa ?? 'PROFESIONALIZACIÓN DOCENTE', // 20 - PROG_ESTU
                $reg->numero_creditos ?? '', // 21 - NUM_CRED
                '(I) TRABAJO DE INVESTIGACIÓN', // 22 - MOD_OBT
                'P', // 23 - MOD_EST
                $reg->url_repositorio ?? '', // 24 - REG_METADATO
                $reg->titulo_investigacion_sunedu ?? '', // 25 - TRAB_INV
                'Sí', // 26 - REQ_IDM
                'Sí', // 27 - PROG_ACREDIT
                $fmtDate($config->fec_inicio_acredit ?? null), // 28 - FEC_INICIO_ACREDIT
                $fmtDate($config->fec_fin_acredit ?? null), // 29 - FEC_FIN_ACREDIT
                $fmtDate($reg->fecha_inicio_tramite), // 30 - FEC_INI_TRA_TIT
                $reg->originalidad_investigacion ?? 'SÍ (TURNITIN)', // 31 - TRAB_INVEST_ORIGINAL
                $reg->mecanismo_verificacion ?? '', // 32 - MEC_UTI
                $config->dep_ver_orig ?? 'UNIDAD DE INVESTIGACIÓN', // 33 - DEP_VER_ORIG
                '', '', '', '', // 34-37 - Reválida (vacíos)
                $reg->reso_num ?? '', // 38 - RESO_NUM
                $fmtDate($reg->reso_fec), // 39 - RESO_FEC
                '', '', // 40-41 - Duplicado (vacíos)
                $fmtDate($reg->dipl_fec_org), // 42 - DIPL_FEC_ORG
                '', // 43 - DIPL_FEC_DUP_NUE
                $reg->dipl_num ?? '', // 44 - DIPL_NUM
                $reg->dipl_tip_emi ?? 'O', // 45 - DIPL_TIP_EMI
                $reg->reg_libro ?? '', // 46 - REG_LIBRO
                $reg->reg_folio ?? '', // 47 - REG_FOLIO
                $reg->reg_registro ?? '', // 48 - REG_REGISTRO
                
                // ✅ AUTORIDADES (orden corregido según Excel de prueba)
                $config->director_cargo ?? 'DIRECTOR GENERAL', // 49 - CARGO1
                $config->director_nombre ?? '', // 50 - AUTORIDAD1
                $config->jefe_academico_cargo ?? 'JEFE DE UNIDAD ACADÉMICA', // 51 - CARGO2
                $config->jefe_academico_nombre ?? '', // 52 - AUTORIDAD2
                $config->secretario_academico_cargo ?? 'SECRETARIO ACADÉMICO', // 53 - CARGO3
                $config->secretario_academico_nombre ?? '', // 54 - AUTORIDAD3
                
                '', '', '', // 55-57 - Extranjero (vacíos)
                $config->oficio_default ?? '', // 58 - REG_OFICIO
                '', '', '', // 59-61 - Modalidad (vacíos)
                $reg->modalidad_sustentacion ?? 'PRESENCIAL', // 62 - MOD_SUSTENTACIÓN
                $reg->var_etnica ?? '', // Extra - VAR_ETNICA
                $reg->det_etnico ?? '', // Extra - DET_ETNICO
                $reg->lengua_ind ?? '', // Extra - LENGUA_IND
                $reg->det_lengua ?? ''  // Extra - DET_LENGUA
            ];

            foreach ($data as $value) {
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }

        // 7. Descargar archivo
        $writer = new Xlsx($spreadsheet);
        $fileName = 'Padron_SUNEDU_' . date('Ymd_His') . '.xlsx';
        
        // Headers para forzar descarga
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
}