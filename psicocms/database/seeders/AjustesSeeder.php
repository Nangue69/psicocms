<?php

namespace Database\Seeders;

use App\Models\Ajuste;
use Illuminate\Database\Seeder;

class AjustesSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->valoresPorDefecto() as $grupo => $claves) {
            foreach ($claves as $clave => $definicion) {
                [$valor, $tipo] = is_array($definicion) ? $definicion : [$definicion, 'texto'];

                Ajuste::firstOrCreate(
                    ['clave' => $clave],
                    ['valor' => $valor, 'grupo' => $grupo, 'tipo' => $tipo]
                );
            }
        }
    }

    private function valoresPorDefecto(): array
    {
        return [
            'identidad' => [
                'sitio_nombre' => 'PsicoCMS',
                'psicologa_nombre_publico' => '',
                'eslogan' => 'Estamos preparados para escuchar tus problemas',
                'palabra_destacada' => 'problemas',
                'numero_colegiado' => '',
                'descripcion_corta' => 'Psicología y asesoramiento',
                'sobre_mi' => ['', 'html'],
                'formacion' => ['', 'html'],
                'enfoque_terapeutico' => ['', 'html'],
                'anios_experiencia' => ['10', 'numero'],
            ],
            'contacto' => [
                'telefono_citas' => '',
                'whatsapp' => '',
                'email_citas' => '',
                'direccion' => '',
                'ciudad' => '',
                'codigo_postal' => '',
                'mapa_url' => '',
                'horario_atencion' => 'De lunes a viernes, de 9:00 a 18:00',
            ],
            'tema' => [
                'tema_activo' => 'serenidad',
                'tema_modo' => 'landing',
            ],
            'secciones' => [
                'seccion_blog' => ['1', 'bool'],
                'seccion_reservas' => ['1', 'bool'],
                'seccion_faq' => ['1', 'bool'],
                'seccion_servicios' => ['1', 'bool'],
                'seccion_especialidades' => ['1', 'bool'],
                'seccion_planes' => ['1', 'bool'],
                'seccion_testimonios' => ['0', 'bool'],
                'seccion_newsletter' => ['0', 'bool'],
                'seccion_redes' => ['1', 'bool'],
                'seccion_mapa' => ['1', 'bool'],
            ],
            'redes' => [
                'red_instagram' => '',
                'red_facebook' => '',
                'red_twitter' => '',
                'red_linkedin' => '',
                'red_tiktok' => '',
                'red_youtube' => '',
            ],
            'disponibilidad' => [
                'modo_vacaciones' => ['0', 'bool'],
                'modo_vacaciones_hasta' => '',
            ],
            'email' => [
                'smtp_activo' => ['0', 'bool'],
                'smtp_host' => 'smtp.gmail.com',
                'smtp_puerto' => ['587', 'numero'],
                'smtp_cifrado' => 'tls',
                'smtp_usuario' => '',
                'smtp_password' => '',
                'smtp_remitente_nombre' => '',
                'notificar_nueva_cita' => ['1', 'bool'],
            ],
            'seo' => [
                'seo_titulo' => '',
                'seo_descripcion' => '',
                'seo_google_verificacion' => '',
                'seo_robots' => 'indexar',
            ],
            'frases' => [
                'frase_hero_badge' => '100% resultados positivos',
                'frase_hero_boton' => 'Pide tu cita',
                'frase_sobre_mi_subtitulo' => 'Bienvenido a la consulta',
                'frase_sobre_mi_titulo' => 'Brindando terapias psicológicas de la mejor calidad',
                'frase_servicios_subtitulo' => 'Servicios que ofrezco',
                'frase_servicios_titulo' => 'Acompañamiento para las personas que necesitan ayuda',
                'frase_especialidades_subtitulo' => 'En qué puedo ayudarte',
                'frase_especialidades_titulo' => 'Mis especialidades',
                'frase_pasos_titulo' => 'Así vamos a comenzar',
                'frase_planes_subtitulo' => 'Planes y precios',
                'frase_planes_titulo' => 'Elige la modalidad que mejor se adapte a ti',
                'frase_blog_subtitulo' => 'Desde el blog',
                'frase_blog_titulo' => 'Últimas publicaciones y artículos',
                'frase_faq_subtitulo' => 'Resolvemos tus dudas',
                'frase_faq_titulo' => 'Preguntas frecuentes',
                'frase_cta_titulo' => 'Abramos juntas la historia de tu corazón, te escucharé',
                'frase_cta_boton' => 'Pedir una cita',
                'frase_footer_descripcion' => 'Psicología y asesoramiento para ayudarte a comprender lo que te pasa.',
                'frase_footer_horario' => 'Horario de consulta:',
                'frase_footer_redes' => 'Sígueme en:',
                'frase_boton_ver_mas' => 'Ver más',
                'frase_boton_pedir_cita' => 'Pedir cita',
            ],
        ];
    }
}
