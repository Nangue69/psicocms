<?php

namespace App\Services;

use PDO;
use PDOException;

class InstalacionService
{
    public const CLAVE_SESION = 'instalacion';

    public function instalado(): bool
    {
        return is_file($this->rutaCandado());
    }

    public function rutaCandado(): string
    {
        return storage_path('app/instalado.lock');
    }

    public function marcarInstalado(): void
    {
        file_put_contents($this->rutaCandado(), now()->toDateTimeString().PHP_EOL);
    }

    /**
     * @return array{ok: bool, mensaje: string, existe_bd?: bool}
     */
    public function probarConexion(array $datos): array
    {
        try {
            $pdo = $this->conectarServidor($datos);
        } catch (PDOException $e) {
            return ['ok' => false, 'mensaje' => $this->traducirError($e)];
        }

        $consulta = $pdo->prepare('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?');
        $consulta->execute([$datos['db_database']]);
        $existe = (bool) $consulta->fetchColumn();

        $tablas = $existe ? $this->contarTablas($pdo, $datos['db_database']) : 0;
        $version = $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
        $nombre = $datos['db_database'];

        $mensaje = match (true) {
            ! $existe => "Conexión correcta (servidor {$version}). La base de datos «{$nombre}» se creará ahora.",
            $tablas > 0 => "Conexión correcta (servidor {$version}). La base de datos «{$nombre}» ya existe y tiene {$tablas} tabla(s). Para continuar tendrás que marcar la casilla de vaciarla.",
            default => "Conexión correcta (servidor {$version}). La base de datos «{$nombre}» ya existe, está vacía y se usará.",
        };

        return [
            'ok' => true,
            'existe_bd' => $existe,
            'tablas' => $tablas,
            'mensaje' => $mensaje,
        ];
    }

    public function tablasExistentes(array $datos): int
    {
        $pdo = $this->conectarServidor($datos);

        return $this->contarTablas($pdo, $datos['db_database']);
    }

    private function contarTablas(PDO $pdo, string $baseDatos): int
    {
        $consulta = $pdo->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ?');
        $consulta->execute([$baseDatos]);

        return (int) $consulta->fetchColumn();
    }

    public function crearBaseDatos(array $datos): void
    {
        $pdo = $this->conectarServidor($datos);
        $nombre = str_replace('`', '', $datos['db_database']);

        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$nombre}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }

    public function envEsEscribible(): bool
    {
        return is_writable(base_path('.env'));
    }

    public function escribirEnv(array $datos): void
    {
        $contenido = file_get_contents(base_path('.env'));

        $reemplazos = [
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $datos['db_host'],
            'DB_PORT' => $datos['db_port'],
            'DB_DATABASE' => $datos['db_database'],
            'DB_USERNAME' => $datos['db_username'],
            'DB_PASSWORD' => $datos['db_password'] ?? '',
        ];

        $original = $contenido;

        foreach ($reemplazos as $clave => $valor) {
            $contenido = $this->reemplazarLinea($contenido, $clave, $valor);
        }

        // Tocar el .env hace que `php artisan serve` reinicie el servidor:
        // solo se escribe si de verdad cambia algo.
        if ($contenido !== $original) {
            file_put_contents(base_path('.env'), $contenido);
        }
    }

    public function bloqueEnvManual(array $datos): string
    {
        return implode(PHP_EOL, [
            'DB_CONNECTION=mysql',
            'DB_HOST='.$datos['db_host'],
            'DB_PORT='.$datos['db_port'],
            'DB_DATABASE='.$datos['db_database'],
            'DB_USERNAME='.$datos['db_username'],
            'DB_PASSWORD='.$this->entrecomillar($datos['db_password'] ?? ''),
        ]);
    }

    public function aplicarConexionEnCaliente(array $datos): void
    {
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.host' => $datos['db_host'],
            'database.connections.mysql.port' => $datos['db_port'],
            'database.connections.mysql.database' => $datos['db_database'],
            'database.connections.mysql.username' => $datos['db_username'],
            'database.connections.mysql.password' => $datos['db_password'] ?? '',
        ]);

        app('db')->purge('mysql');
    }

    private function conectarServidor(array $datos): PDO
    {
        $dsn = sprintf('mysql:host=%s;port=%s', $datos['db_host'], $datos['db_port']);

        return new PDO($dsn, $datos['db_username'], $datos['db_password'] ?? '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    }

    private function traducirError(PDOException $e): string
    {
        $codigo = $e->getCode();
        $texto = $e->getMessage();

        if ($codigo === 1045 || str_contains($texto, 'Access denied')) {
            return 'El usuario o la contraseña no son correctos.';
        }

        if (str_contains($texto, 'Connection refused') || str_contains($texto, 'No connection could be made')) {
            return 'No hay ningún servidor MySQL escuchando en ese host y puerto. ¿Está arrancado?';
        }

        if (str_contains($texto, 'getaddrinfo') || str_contains($texto, 'Unknown host')) {
            return 'No se encuentra ese host. Revisa la dirección del servidor.';
        }

        if (str_contains($texto, 'timed out')) {
            return 'El servidor no responde. Comprueba el host, el puerto y el cortafuegos.';
        }

        return 'No se ha podido conectar: '.$texto;
    }

    private function reemplazarLinea(string $contenido, string $clave, string $valor): string
    {
        $linea = $clave.'='.$this->entrecomillar($valor);
        $patron = '/^'.preg_quote($clave, '/').'=.*$/m';

        if (preg_match($patron, $contenido)) {
            return preg_replace($patron, $linea, $contenido);
        }

        return rtrim($contenido).PHP_EOL.$linea.PHP_EOL;
    }

    private function entrecomillar(string $valor): string
    {
        return preg_match('/\s|#|"/', $valor) ? '"'.addcslashes($valor, '"\\').'"' : $valor;
    }
}
