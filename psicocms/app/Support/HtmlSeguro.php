<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Limpia el HTML que llega del editor con una lista blanca de etiquetas y atributos.
 * Todo lo demas se quita: scripts, estilos, iframes, eventos on*, enlaces javascript:...
 */
class HtmlSeguro
{
    private const ETIQUETAS = [
        'p' => [], 'br' => [], 'hr' => [], 'div' => [], 'span' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [], 'sub' => [], 'sup' => [],
        'h2' => [], 'h3' => [], 'h4' => [],
        'ul' => [], 'ol' => [], 'li' => [],
        'blockquote' => [], 'pre' => [], 'code' => [],
        'a' => ['href', 'title', 'target'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'figure' => [], 'figcaption' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'],
    ];

    private const ELIMINAR_CON_CONTENIDO = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'svg', 'math', 'noscript', 'template', 'head', 'title', 'meta', 'link'];

    private const ALINEACIONES = ['left', 'right', 'center', 'justify'];

    public static function limpiar(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $documento = new DOMDocument('1.0', 'UTF-8');
        $anterior = libxml_use_internal_errors(true);
        $documento->loadHTML(
            '<?xml encoding="UTF-8"><div id="raiz-html-seguro">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($anterior);

        $raiz = $documento->getElementById('raiz-html-seguro');

        if (! $raiz) {
            return '';
        }

        self::limpiarHijos($raiz);

        $resultado = '';
        foreach (iterator_to_array($raiz->childNodes) as $hijo) {
            $resultado .= $documento->saveHTML($hijo);
        }

        return self::vacio($resultado) ? '' : trim($resultado);
    }

    /**
     * Texto sin etiquetas, para extractos o para saber si un campo esta realmente vacio.
     */
    public static function texto(?string $html): string
    {
        $texto = html_entity_decode(strip_tags(str_replace(['<br>', '</p>', '</li>'], [' ', ' ', ' '], (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $texto));
    }

    private static function vacio(string $html): bool
    {
        return self::texto($html) === '' && ! str_contains($html, '<img');
    }

    private static function limpiarHijos(DOMNode $nodo): void
    {
        foreach (iterator_to_array($nodo->childNodes) as $hijo) {
            if ($hijo->nodeType === XML_COMMENT_NODE || $hijo->nodeType === XML_PI_NODE) {
                $nodo->removeChild($hijo);
                continue;
            }

            if (! $hijo instanceof DOMElement) {
                continue;
            }

            $etiqueta = strtolower($hijo->nodeName);

            if (in_array($etiqueta, self::ELIMINAR_CON_CONTENIDO, true)) {
                $nodo->removeChild($hijo);
                continue;
            }

            self::limpiarHijos($hijo);

            if (! array_key_exists($etiqueta, self::ETIQUETAS)) {
                $etiqueta === 'h1'
                    ? self::renombrar($hijo, 'h2')
                    : self::desenvolver($hijo);
                continue;
            }

            self::limpiarAtributos($hijo, $etiqueta);
        }
    }

    private static function limpiarAtributos(DOMElement $elemento, string $etiqueta): void
    {
        $permitidos = self::ETIQUETAS[$etiqueta];
        $alineacion = self::alineacion($elemento->getAttribute('style'));

        foreach (iterator_to_array($elemento->attributes) as $atributo) {
            if (! in_array(strtolower($atributo->name), $permitidos, true)) {
                $elemento->removeAttribute($atributo->name);
            }
        }

        if ($alineacion && in_array($etiqueta, ['p', 'div', 'h2', 'h3', 'h4', 'li', 'td', 'th', 'figure'], true)) {
            $elemento->setAttribute('style', "text-align: {$alineacion};");
        }

        if ($etiqueta === 'a') {
            $href = trim($elemento->getAttribute('href'));

            if (! self::urlSegura($href, true)) {
                $elemento->removeAttribute('href');
            }

            if ($elemento->getAttribute('target') === '_blank') {
                $elemento->setAttribute('rel', 'noopener noreferrer');
            } else {
                $elemento->removeAttribute('target');
            }
        }

        if ($etiqueta === 'img' && ! self::urlSegura(trim($elemento->getAttribute('src')), false)) {
            $elemento->parentNode?->removeChild($elemento);
        }

        foreach (['width', 'height'] as $medida) {
            if ($elemento->hasAttribute($medida) && ! ctype_digit($elemento->getAttribute($medida))) {
                $elemento->removeAttribute($medida);
            }
        }
    }

    private static function urlSegura(string $url, bool $esEnlace): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return true;
        }

        if ($esEnlace && (str_starts_with($url, '#') || preg_match('/^(mailto|tel):/i', $url))) {
            return true;
        }

        return (bool) preg_match('#^https?://#i', $url);
    }

    private static function alineacion(string $estilo): ?string
    {
        if (preg_match('/text-align\s*:\s*([a-z]+)/i', $estilo, $coincidencia)) {
            $valor = strtolower($coincidencia[1]);

            return in_array($valor, self::ALINEACIONES, true) ? $valor : null;
        }

        return null;
    }

    private static function desenvolver(DOMElement $elemento): void
    {
        $padre = $elemento->parentNode;

        while ($elemento->firstChild) {
            $padre->insertBefore($elemento->firstChild, $elemento);
        }

        $padre->removeChild($elemento);
    }

    private static function renombrar(DOMElement $elemento, string $nueva): void
    {
        $sustituto = $elemento->ownerDocument->createElement($nueva);

        while ($elemento->firstChild) {
            $sustituto->appendChild($elemento->firstChild);
        }

        $elemento->parentNode->replaceChild($sustituto, $elemento);
        self::limpiarAtributos($sustituto, $nueva);
    }
}
