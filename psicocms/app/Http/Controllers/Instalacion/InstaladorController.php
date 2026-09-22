<?php

namespace App\Http\Controllers\Instalacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instalacion\BaseDatosRequest;
use App\Http\Requests\Instalacion\CuentaRequest;
use App\Http\Requests\Instalacion\FotoRequest;
use App\Http\Requests\Instalacion\InformacionPublicaRequest;
use App\Http\Requests\Instalacion\TemaRequest;
use App\Services\InstalacionService;
use App\Services\TemaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InstaladorController extends Controller
{
    private const TOTAL_PASOS = 5;

    public function __construct(
        private InstalacionService $instalacion,
        private TemaService $temas,
        private InstalacionAlmacen $almacen,
    ) {}

    public function mostrar(int $paso): View|RedirectResponse
    {
        if ($paso < 1 || $paso > self::TOTAL_PASOS) {
            return redirect()->route('instalacion.paso', ['paso' => 1]);
        }

        $maximoAlcanzado = $this->almacen->pasoMaximoAlcanzado();

        if ($paso > $maximoAlcanzado) {
            return redirect()->route('instalacion.paso', ['paso' => $maximoAlcanzado]);
        }

        return view("instalacion.paso{$paso}", [
            'paso' => $paso,
            'totalPasos' => self::TOTAL_PASOS,
            'datos' => $this->almacen->todo(),
            'temas' => $paso === 5 ? $this->temas->disponibles() : [],
            'servicioTemas' => $this->temas,
            'envEscribible' => $this->instalacion->envEsEscribible(),
        ]);
    }

    public function probarConexion(BaseDatosRequest $peticion): JsonResponse
    {
        return response()->json($this->instalacion->probarConexion($peticion->validated()));
    }

    public function guardarBaseDatos(BaseDatosRequest $peticion): RedirectResponse
    {
        $datos = $peticion->validated();

        $prueba = $this->instalacion->probarConexion($datos);

        if (! $prueba['ok']) {
            return back()->withInput()->withErrors(['db_host' => $prueba['mensaje']]);
        }

        if (! $this->instalacion->envEsEscribible()) {
            return back()->withInput()->withErrors([
                'db_host' => 'El archivo .env no se puede escribir. Copia a mano la configuración que te muestro debajo y vuelve a intentarlo.',
            ])->with('env_manual', $this->instalacion->bloqueEnvManual($datos));
        }

        $vaciar = $peticion->boolean('vaciar_bd');

        if (($prueba['tablas'] ?? 0) > 0 && ! $vaciar) {
            return back()->withInput()
                ->with('bd_con_tablas', $prueba['tablas'])
                ->withErrors([
                    'vaciar_bd' => "La base de datos «{$datos['db_database']}» ya tiene {$prueba['tablas']} tabla(s). "
                        .'Marca la casilla para vaciarla o escribe otro nombre de base de datos.',
                ]);
        }

        @set_time_limit(180);

        try {
            $this->instalacion->crearBaseDatos($datos);

            Artisan::call('config:clear');
            $this->instalacion->aplicarConexionEnCaliente($datos);

            Artisan::call($vaciar ? 'migrate:fresh' : 'migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);

            // Lo ultimo: escribir el .env reinicia `php artisan serve` y cortaria
            // cualquier migracion que estuviera en marcha.
            $this->instalacion->escribirEnv($datos);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'db_host' => 'No se han podido preparar las tablas: '.$e->getMessage(),
            ]);
        }

        // La contrasena de la base de datos ya vive en el .env: no la dejamos en sesion.
        $this->almacen->guardarPaso(1, array_diff_key($datos, ['db_password' => '']));

        return redirect()->route('instalacion.paso', ['paso' => 2]);
    }

    public function guardarCuenta(CuentaRequest $peticion): RedirectResponse
    {
        $datos = $peticion->validated();

        // Nunca dejamos la contrasena en claro en la sesion: el cast 'hashed'
        // del modelo detecta que ya viene cifrada y no la vuelve a cifrar.
        $datos['password'] = Hash::make($datos['password']);

        $this->almacen->guardarPaso(2, $datos);

        return redirect()->route('instalacion.paso', ['paso' => 3]);
    }

    public function guardarInformacion(InformacionPublicaRequest $peticion): RedirectResponse
    {
        $this->almacen->guardarPaso(3, $peticion->validated());

        return redirect()->route('instalacion.paso', ['paso' => 4]);
    }

    public function guardarFoto(FotoRequest $peticion): RedirectResponse
    {
        $datos = $this->almacen->paso(4);

        if ($peticion->hasFile('foto')) {
            if (! empty($datos['foto'])) {
                Storage::disk('public')->delete($datos['foto']);
            }

            $archivo = $peticion->file('foto');
            $nombre = Str::uuid().'.'.$archivo->extension();
            $datos['foto'] = $archivo->storeAs('web', $nombre, 'public');
        }

        $this->almacen->guardarPaso(4, $datos);

        return redirect()->route('instalacion.paso', ['paso' => 5]);
    }

    public function finalizar(TemaRequest $peticion, InstaladorFinalizador $finalizador): RedirectResponse
    {
        $this->almacen->guardarPaso(5, $peticion->validated());

        $psicologa = $finalizador->ejecutar($this->almacen->todo());

        $this->almacen->limpiar();
        $this->instalacion->marcarInstalado();

        Auth::login($psicologa, true);
        $peticion->session()->regenerate();

        return redirect()->route('panel.inicio')->with('exito', '¡Todo listo! Bienvenida a tu panel.');
    }

    public function volver(Request $peticion, int $paso): RedirectResponse
    {
        $destino = max(1, min($paso, self::TOTAL_PASOS));

        return redirect()->route('instalacion.paso', ['paso' => $destino]);
    }
}
