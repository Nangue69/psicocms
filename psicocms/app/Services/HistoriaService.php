<?php

namespace App\Services;

use App\Models\HistoriaAdjunto;
use App\Models\Paciente;
use App\Models\SesionHistoria;
use App\Support\HtmlSeguro;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Historias clinicas: son datos de salud, asi que los adjuntos viven en el disco privado
 * (storage/app/privado) y solo se sirven desde un controlador autenticado.
 */
class HistoriaService
{
    public const DISCO = 'privado';

    /**
     * @param  UploadedFile[]  $adjuntos
     */
    public function guardarSesion(Paciente $paciente, array $datos, array $adjuntos = [], ?SesionHistoria $sesion = null): SesionHistoria
    {
        return DB::transaction(function () use ($paciente, $datos, $adjuntos, $sesion) {
            $sesion ??= new SesionHistoria(['paciente_id' => $paciente->id]);

            $sesion->fill([
                'paciente_id' => $paciente->id,
                'cita_id' => $datos['cita_id'] ?? null,
                'fecha' => $datos['fecha'],
                'titulo' => $datos['titulo'] ?? null,
                'contenido' => HtmlSeguro::limpiar($datos['contenido'] ?? '') ?: null,
            ])->save();

            foreach ($adjuntos as $archivo) {
                $this->guardarAdjunto($sesion, $archivo);
            }

            return $sesion;
        });
    }

    public function guardarAdjunto(SesionHistoria $sesion, UploadedFile $archivo): HistoriaAdjunto
    {
        $extension = strtolower($archivo->guessExtension() ?: $archivo->getClientOriginalExtension());
        $ruta = "historias/{$sesion->paciente_id}/".Str::uuid().'.'.$extension;

        Storage::disk(self::DISCO)->put($ruta, file_get_contents($archivo->getRealPath()));

        return $sesion->adjuntos()->create([
            'nombre_original' => mb_substr($archivo->getClientOriginalName(), 0, 190),
            'ruta' => $ruta,
            'mime' => $archivo->getMimeType() ?: 'application/octet-stream',
            'tamanio' => $archivo->getSize() ?: 0,
        ]);
    }

    public function eliminarSesion(SesionHistoria $sesion): void
    {
        DB::transaction(function () use ($sesion) {
            $sesion->adjuntos->each(fn (HistoriaAdjunto $adjunto) => $this->eliminarAdjunto($adjunto));
            $sesion->forceDelete();
        });
    }

    public function eliminarAdjunto(HistoriaAdjunto $adjunto): void
    {
        Storage::disk(self::DISCO)->delete($adjunto->ruta);
        $adjunto->delete();
    }
}
