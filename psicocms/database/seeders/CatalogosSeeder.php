<?php

namespace Database\Seeders;

use App\Models\CategoriaBlog;
use App\Models\DisponibilidadConfig;
use App\Models\Especialidad;
use App\Models\Faq;
use App\Models\PlantillaDocumento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        $this->disponibilidad();
        $this->categoriasBlog();
        $this->especialidades();
        $this->faqs();
        $this->plantillaProteccionDatos();
    }

    private function disponibilidad(): void
    {
        foreach (['online', 'presencial'] as $modalidad) {
            DisponibilidadConfig::firstOrCreate(
                ['modalidad' => $modalidad],
                [
                    'duracion_minutos' => 50,
                    'descanso_activo' => false,
                    'descanso_minutos' => 10,
                    'hora_inicio' => '09:00:00',
                    'hora_fin' => '20:00:00',
                    'requiere_reconfiguracion' => false,
                ]
            );
        }
    }

    private function categoriasBlog(): void
    {
        $categorias = [
            'Ansiedad y estrés',
            'Depresión y estado de ánimo',
            'Relaciones de pareja',
            'Autoestima y crecimiento personal',
            'Psicología infantil y adolescente',
            'Duelo y pérdidas',
            'Mindfulness y bienestar',
        ];

        foreach ($categorias as $orden => $nombre) {
            CategoriaBlog::firstOrCreate(
                ['slug' => Str::slug($nombre)],
                ['nombre' => $nombre, 'orden' => $orden]
            );
        }
    }

    private function especialidades(): void
    {
        $especialidades = [
            ['Terapia de ansiedad', 'fa-solid fa-wind'],
            ['Terapia de depresión', 'fa-solid fa-cloud-sun'],
            ['Terapia de pareja', 'fa-solid fa-heart'],
            ['Terapia familiar', 'fa-solid fa-people-roof'],
            ['Manejo del estrés', 'fa-solid fa-spa'],
            ['Autoestima', 'fa-solid fa-hand-holding-heart'],
            ['Duelo y pérdidas', 'fa-solid fa-dove'],
            ['Terapia breve', 'fa-solid fa-bolt'],
        ];

        foreach ($especialidades as $orden => [$nombre, $icono]) {
            Especialidad::firstOrCreate(
                ['nombre' => $nombre],
                ['icono' => $icono, 'orden' => $orden, 'activa' => true]
            );
        }
    }

    private function faqs(): void
    {
        $faqs = [
            [
                '¿Cuánto dura una sesión?',
                '<p>Las sesiones tienen una duración aproximada de 50 minutos. La primera sesión puede alargarse un poco más porque dedicamos tiempo a conocernos.</p>',
            ],
            [
                '¿Cómo funcionan las sesiones online?',
                '<p>Se realizan por videollamada, con la misma confidencialidad y eficacia que las presenciales. Solo necesitas conexión a internet y un espacio tranquilo.</p>',
            ],
            [
                '¿Cada cuánto tiempo son las sesiones?',
                '<p>Al principio solemos vernos una vez por semana. A medida que avanzas, espaciamos las sesiones según tus necesidades.</p>',
            ],
            [
                '¿Todo lo que cuente es confidencial?',
                '<p>Sí. Todo lo que se habla en consulta está protegido por el secreto profesional y por la normativa de protección de datos.</p>',
            ],
            [
                '¿Qué pasa si no puedo acudir a una cita?',
                '<p>Avísame con al menos 24 horas de antelación y buscamos otro hueco sin coste.</p>',
            ],
        ];

        foreach ($faqs as $orden => [$pregunta, $respuesta]) {
            Faq::firstOrCreate(
                ['pregunta' => $pregunta],
                ['respuesta' => $respuesta, 'orden' => $orden, 'activa' => true]
            );
        }
    }

    private function plantillaProteccionDatos(): void
    {
        PlantillaDocumento::firstOrCreate(
            ['tipo' => 'proteccion_datos'],
            [
                'titulo' => 'Consentimiento informado y protección de datos',
                'contenido' => <<<'HTML'
<h1>Consentimiento informado y protección de datos</h1>
<p>En cumplimiento del Reglamento (UE) 2016/679 y de la Ley Orgánica 3/2018, se informa a la persona
interesada del tratamiento de sus datos personales.</p>

<h2>Datos de la persona interesada</h2>
<p><strong>Nombre y apellidos:</strong> {{nombre}} {{apellidos}}<br>
<strong>DNI:</strong> {{dni}}<br>
<strong>Teléfono:</strong> {{telefono}}<br>
<strong>Email:</strong> {{email}}<br>
<strong>Dirección:</strong> {{direccion}}<br>
<strong>Fecha de nacimiento:</strong> {{fecha_nacimiento}}</p>

<h2>Responsable del tratamiento</h2>
<p>{{psicologa_nombre}}, colegiada nº {{psicologa_colegiado}}, con consulta en {{consulta_direccion}}.</p>

<h2>Finalidad</h2>
<p>Los datos se recogen con la finalidad de prestar el servicio de atención psicológica solicitado,
gestionar las citas y mantener la historia clínica, obligatoria por la Ley 41/2002 de autonomía del
paciente.</p>

<h2>Conservación</h2>
<p>Los datos se conservarán durante el tiempo que dure la relación asistencial y, posteriormente,
durante los plazos legalmente exigidos para la documentación clínica.</p>

<h2>Confidencialidad</h2>
<p>Toda la información está sujeta a secreto profesional. No se cederá a terceros salvo obligación
legal o riesgo grave para la integridad de la persona o de terceros.</p>

<h2>Derechos</h2>
<p>Puede ejercer sus derechos de acceso, rectificación, supresión, oposición, limitación y
portabilidad dirigiéndose al responsable del tratamiento.</p>

<h2>Consentimiento</h2>
<p>Declaro haber leído y comprendido la información anterior y presto mi consentimiento para el
tratamiento de mis datos con las finalidades descritas.</p>

<p>Fecha: {{fecha_hoy}}</p>

<p>Firma de la persona interesada:</p>
<p><br><br>_______________________________</p>
HTML,
            ]
        );
    }
}
