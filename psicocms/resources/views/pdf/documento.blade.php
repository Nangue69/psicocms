<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <style>
        @page {
            margin: 28mm 18mm 24mm;
        }

        body {
            margin: 0;
            color: #1f2933;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10.5pt;
            line-height: 1.55;
        }

        header {
            position: fixed;
            top: -18mm;
            left: 0;
            right: 0;
            padding-bottom: 3mm;
            border-bottom: 0.4pt solid #cfd8e3;
            color: #5b6b7c;
            font-size: 8.5pt;
        }

        header .profesional {
            color: #1f2933;
            font-weight: bold;
        }

        footer {
            position: fixed;
            bottom: -14mm;
            left: 0;
            right: 0;
            padding-top: 2mm;
            border-top: 0.4pt solid #cfd8e3;
            color: #8a97a6;
            font-size: 8pt;
        }

        footer .pagina {
            float: right;
        }

        /* DomPDF resuelve estos contadores en los elementos fijos: no hace falta ejecutar PHP */
        footer .pagina::after {
            content: counter(page) " de " counter(pages);
        }

        h1 {
            margin: 0 0 6mm;
            color: #3a5a80;
            font-size: 16pt;
            line-height: 1.25;
        }

        h2 {
            margin: 6mm 0 2mm;
            color: #3a5a80;
            font-size: 12pt;
        }

        h3, h4 {
            margin: 4mm 0 2mm;
            font-size: 11pt;
        }

        p {
            margin: 0 0 3mm;
            text-align: justify;
        }

        ul, ol {
            margin: 0 0 3mm;
            padding-left: 6mm;
        }

        blockquote {
            margin: 0 0 3mm;
            padding: 2mm 4mm;
            border-left: 1pt solid #3a5a80;
            color: #5b6b7c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 0 3mm;
        }

        th, td {
            padding: 1.5mm 2mm;
            border: 0.4pt solid #cfd8e3;
            text-align: left;
        }

        img {
            max-width: 100%;
        }

        a {
            color: #3a5a80;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header>
        @if ($psicologa)
            <span class="profesional">{{ $psicologa }}</span>@if ($colegiado) · Colegiada nº {{ $colegiado }}@endif
        @endif
    </header>

    <footer>
        {{ $titulo }}
        <span class="pagina">Página </span>
    </footer>

    <main>
        {!! $contenido !!}
    </main>
</body>
</html>
