{{-- Base de los correos: estilos en linea, porque el correo no carga hojas externas --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('asunto', 'PsicoCMS')</title>
</head>
<body style="margin: 0; padding: 0; background: #f6f8fb; font-family: Arial, Helvetica, sans-serif; color: #1f2933;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background: #f6f8fb; padding: 24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                       style="max-width: 560px; background: #ffffff; border-radius: 12px; overflow: hidden;
                              box-shadow: 0 2px 8px rgba(31, 41, 51, 0.06);">
                    <tr>
                        <td style="background: #3a5a80; padding: 20px 28px; color: #ffffff;">
                            <p style="margin: 0; font-size: 18px; font-weight: bold;">@yield('titulo', 'PsicoCMS')</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 28px; font-size: 15px; line-height: 1.6;">
                            @yield('cuerpo')
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 18px 28px; border-top: 1px solid #e3e9f0; color: #8a97a6; font-size: 12px;">
                            Este aviso lo envía tu propio panel, PsicoCMS.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
