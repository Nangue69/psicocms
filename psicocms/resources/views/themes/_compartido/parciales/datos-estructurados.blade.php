@php
    use Illuminate\Support\Str;

    $base = url('/');
    $imagen = $web->imagen('hero_retrato');

    $persona = array_filter([
        '@type' => 'Person',
        '@id' => $base.'#psicologa',
        'name' => $nombre,
        'jobTitle' => 'Psicóloga',
        'image' => $imagen ? url($imagen) : null,
        'url' => $base,
        'telephone' => $contacto['telefono'] ?: null,
        'email' => $contacto['email'] ?: null,
        'description' => Str::limit(trim(strip_tags((string) ($ajustes['sobre_mi'] ?? $ajustes['eslogan'] ?? ''))), 300) ?: null,
        'identifier' => ! empty($ajustes['numero_colegiado']) ? 'Nº colegiada '.$ajustes['numero_colegiado'] : null,
    ]);

    $direccion = array_filter([
        '@type' => 'PostalAddress',
        'streetAddress' => $contacto['direccion'] ?: null,
        'addressLocality' => $contacto['ciudad'] ?: null,
        'postalCode' => $contacto['codigo_postal'] ?: null,
        'addressCountry' => 'ES',
    ]);

    $consulta = array_filter([
        '@type' => 'MedicalBusiness',
        '@id' => $base.'#consulta',
        'name' => $nombre,
        'url' => $base,
        'image' => $imagen ? url($imagen) : null,
        'telephone' => $contacto['telefono'] ?: null,
        'email' => $contacto['email'] ?: null,
        'priceRange' => '€€',
        'address' => count($direccion) > 1 ? $direccion : null,
        'openingHours' => $contacto['horario'] ?: null,
        'medicalSpecialty' => 'Psychiatric',
    ]);

    $grafo = [$persona, $consulta];

    // La pagina de preguntas frecuentes se marca como tal para que Google pueda mostrarlas
    if (in_array('faq', $secciones ?? [], true) && ($faqs ?? collect())->isNotEmpty()) {
        $grafo[] = [
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq->pregunta,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => trim(strip_tags((string) $faq->respuesta)),
                ],
            ])->all(),
        ];
    }

    if (! empty($jsonLdExtra)) {
        $grafo = array_merge($grafo, $jsonLdExtra);
    }

    $datos = ['@context' => 'https://schema.org', '@graph' => $grafo];
@endphp

<script type="application/ld+json">{!! json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
