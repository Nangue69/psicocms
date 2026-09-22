<?php

namespace App\Services;

use App\Models\Ajuste;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AjustesService
{
    private const CLAVE_CACHE = 'psicocms.ajustes';

    private ?array $valores = null;

    public function todos(): array
    {
        if ($this->valores !== null) {
            return $this->valores;
        }

        if (! $this->tablaDisponible()) {
            return $this->valores = [];
        }

        $this->valores = Cache::rememberForever(
            self::CLAVE_CACHE,
            fn () => Ajuste::query()->pluck('valor', 'clave')->all()
        );

        return $this->valores;
    }

    public function obtener(string $clave, mixed $porDefecto = null): mixed
    {
        return $this->todos()[$clave] ?? $porDefecto;
    }

    public function booleano(string $clave, bool $porDefecto = false): bool
    {
        $valor = $this->obtener($clave);

        if ($valor === null) {
            return $porDefecto;
        }

        return filter_var($valor, FILTER_VALIDATE_BOOLEAN);
    }

    public function json(string $clave, array $porDefecto = []): array
    {
        $valor = $this->obtener($clave);

        if (! $valor) {
            return $porDefecto;
        }

        $decodificado = json_decode($valor, true);

        return is_array($decodificado) ? $decodificado : $porDefecto;
    }

    public function porGrupo(string $grupo): array
    {
        if (! $this->tablaDisponible()) {
            return [];
        }

        return Ajuste::query()->where('grupo', $grupo)->pluck('valor', 'clave')->all();
    }

    public function guardar(string $clave, mixed $valor, string $grupo = 'general', string $tipo = 'texto'): void
    {
        if (is_array($valor)) {
            $valor = json_encode($valor, JSON_UNESCAPED_UNICODE);
            $tipo = 'json';
        }

        if (is_bool($valor)) {
            $valor = $valor ? '1' : '0';
            $tipo = 'bool';
        }

        Ajuste::updateOrCreate(
            ['clave' => $clave],
            ['valor' => $valor, 'grupo' => $grupo, 'tipo' => $tipo]
        );

        $this->limpiarCache();
    }

    public function guardarVarios(array $pares, string $grupo = 'general'): void
    {
        foreach ($pares as $clave => $valor) {
            $this->guardar($clave, $valor, $grupo);
        }
    }

    public function limpiarCache(): void
    {
        $this->valores = null;
        Cache::forget(self::CLAVE_CACHE);
    }

    private function tablaDisponible(): bool
    {
        try {
            return Schema::hasTable('ajustes');
        } catch (\Throwable) {
            return false;
        }
    }
}
