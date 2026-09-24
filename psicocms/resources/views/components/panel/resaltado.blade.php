@props(['texto' => null, 'busca' => ''])

{{--
    Resalta las coincidencias partiendo el texto en trozos y escapando cada uno:
    nunca se inserta HTML que venga de la base de datos.

    El bucle va en PHP y pegado en una sola linea a proposito: un salto de linea entre
    trozos se vería como un espacio de más dentro de la palabra.
--}}
@php
    $texto = trim((string) $texto);
    $busca = trim((string) $busca);
    $trozos = $busca !== ''
        ? preg_split('/('.preg_quote($busca, '/').')/iu', $texto, -1, PREG_SPLIT_DELIM_CAPTURE)
        : [$texto];
@endphp

<span {{ $attributes }}><?php foreach ($trozos as $trozo): ?><?php if ($busca !== '' && mb_strtolower($trozo) === mb_strtolower($busca)): ?><mark><?php echo e($trozo); ?></mark><?php else: ?><?php echo e($trozo); ?><?php endif; ?><?php endforeach; ?></span>
