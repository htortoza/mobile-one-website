<?php
/**
 * contact-emails.php — plantillas de los correos del formulario de contacto (solo funciones).
 * Las usa contact.php (separadas para poder previsualizarlas con php sin enviar correos).
 *   tpl_lead()   → correo interno con el lead nuevo (a ADMIN_TO).
 *   tpl_client() → confirmación al cliente que nos escribió.
 * HTML de correo: tablas + estilos en línea (Gmail/Outlook no leen <style> ni SVG), máx. 600px,
 * peso de fuente ≤ 600. Los valores llegan ya escapados con htmlspecialchars desde contact.php.
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; }

const MO_NAVY = '#132d46';
const MO_ACCENT = '#0000ff';
const MO_TEXT = '#1c1c1c';
const MO_MUTED = '#5a6472';
const MO_BORDER = '#e1e8f6';
const MO_TINT = '#f3f6ff';
const MO_FONT = "'Satoshi',-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif";

// Origen del lead (?origen= en /contacto) → texto legible.
function origen_label(string $o): string {
    $map = [
        'directo' => 'Contacto directo',
        'calculadora' => 'Calculadora de ventas perdidas',
        'precios-digital' => 'Precios · plan Digital',
        'precios-estandar' => 'Precios · plan Estándar',
        'precios-enterprise' => 'Precios · plan Enterprise',
    ];
    return $map[$o] ?? $o;
}

// Esqueleto común: preheader oculto, cabecera, barra de marca, cuerpo y pie.
function email_shell(string $preheader, string $head, string $body, string $foot): string {
    $f = MO_FONT;
    return <<<HTML
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><meta name="supported-color-schemes" content="light"><title>Mobile One</title></head>
<body style="margin:0;padding:0;background:#eef2fb;font-family:{$f};-webkit-text-size-adjust:100%">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent">{$preheader}&#8202;&#847;&#8202;&#847;&#8202;&#847;&#8202;&#847;&#8202;&#847;&#8202;&#847;</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2fb"><tr><td align="center" style="padding:32px 12px">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;border-collapse:separate">
{$head}
  <tr><td style="height:4px;font-size:0;line-height:0;background:#0022aa;background-image:linear-gradient(90deg,#0022aa,#4a90e2)">&nbsp;</td></tr>
  <tr><td style="background:#ffffff;padding:32px 32px 8px">{$body}</td></tr>
  <tr><td style="background:#ffffff;border-radius:0 0 16px 16px;padding:8px 32px 28px">{$foot}</td></tr>
</table>
</td></tr></table></body></html>
HTML;
}

// Botón "a prueba de Outlook" (tabla + enlace con padding).
function email_btn(string $href, string $label, bool $primary = true): string {
    $bg = $primary ? MO_ACCENT : '#ffffff';
    $fg = $primary ? '#ffffff' : MO_ACCENT;
    $f = MO_FONT;
    return "<table role=\"presentation\" cellpadding=\"0\" cellspacing=\"0\" style=\"display:inline-table;margin:0 8px 8px 0\"><tr><td style=\"border-radius:999px;background:{$bg};border:1.5px solid " . MO_ACCENT . "\"><a href=\"{$href}\" style=\"display:inline-block;padding:12px 22px;font-family:{$f};font-size:15px;font-weight:600;color:{$fg};text-decoration:none;border-radius:999px\">{$label}</a></td></tr></table>";
}

// Filas etiqueta/valor.
function email_rows(array $rows): string {
    $out = '';
    $last = count($rows) - 1;
    foreach (array_values($rows) as $i => [$k, $v]) {
        $b = $i === $last ? '0' : '1px solid ' . MO_BORDER;
        $out .= "<tr><td style=\"padding:12px 0;border-bottom:{$b};width:36%;vertical-align:top;font-size:13px;color:" . MO_MUTED . "\">{$k}</td><td style=\"padding:12px 0;border-bottom:{$b};font-size:15px;color:" . MO_TEXT . ";line-height:1.5\">{$v}</td></tr>";
    }
    return "<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"border-collapse:collapse\">{$out}</table>";
}

function email_chip(string $label): string {
    return "<span style=\"display:inline-block;margin:0 6px 6px 0;padding:6px 12px;border-radius:999px;background:" . MO_TINT . ";border:1px solid " . MO_BORDER . ";font-size:13px;color:" . MO_NAVY . "\">{$label}</span>";
}

/** Correo interno: lead nuevo. Pensado para actuar desde el celular: acciones arriba, datos después. */
function tpl_lead(array $d, string $site, string $e164): string {
    $logo = "{$site}/brand/email/mobile-one-blanco.png";
    $head = "<tr><td style=\"background:" . MO_NAVY . ";border-radius:16px 16px 0 0;padding:28px 32px\">
      <img src=\"{$logo}\" width=\"165\" height=\"32\" alt=\"Mobile One\" style=\"display:block;border:0;margin-bottom:24px\">
      <p style=\"margin:0;font-size:12px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:#8fb4ff\">Nuevo lead</p>
      <h1 style=\"margin:6px 0 4px;font-size:28px;line-height:1.15;font-weight:600;color:#ffffff\">{$d['empresa']}</h1>
      <p style=\"margin:0;font-size:15px;color:#c9d6ea\">{$d['nombre']} · {$d['fecha']}</p>
    </td></tr>";

    $subject = rawurlencode('Mobile One: tu demo para ' . html_entity_decode($d['empresa'], ENT_QUOTES, 'UTF-8'));
    $actions = email_btn("mailto:{$d['email']}?subject={$subject}", 'Responder por correo');
    if ($e164) {
        $actions .= email_btn('https://wa.me/' . ltrim($e164, '+'), 'WhatsApp', false);
        $actions .= email_btn("tel:{$e164}", 'Llamar', false);
    }

    $chips = email_chip($d['industria']) . email_chip($d['solucion']) . email_chip('Origen: ' . origen_label($d['origen']));
    $tel = $d['telefono'] !== '' ? ($e164 ? "<a href=\"tel:{$e164}\" style=\"color:" . MO_TEXT . ";text-decoration:none\">{$d['telefono']}</a>" : $d['telefono']) : '<span style="color:' . MO_MUTED . '">No indicó</span>';
    $rows = email_rows([
        ['Nombre', $d['nombre']],
        ['Correo', "<a href=\"mailto:{$d['email']}\" style=\"color:" . MO_ACCENT . ";text-decoration:none\">{$d['email']}</a>"],
        ['Teléfono', $tel],
        ['Empresa', $d['empresa']],
    ]);
    $reto = nl2br($d['reto']);

    $body = "<p style=\"margin:0 0 14px;font-size:15px;color:" . MO_MUTED . "\">Contáctalo pronto: mientras antes respondas, más fácil es agendar la demo.</p>
      <div style=\"margin-bottom:22px\">{$actions}</div>
      <div style=\"margin-bottom:18px\">{$chips}</div>
      <p style=\"margin:0 0 8px;font-size:12px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:" . MO_MUTED . "\">Su reto</p>
      <div style=\"margin:0 0 24px;padding:16px 18px;background:" . MO_TINT . ";border-left:3px solid " . MO_ACCENT . ";border-radius:0 12px 12px 0;font-size:15px;line-height:1.6;color:" . MO_TEXT . "\">{$reto}</div>
      <p style=\"margin:0 0 4px;font-size:12px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:" . MO_MUTED . "\">Datos de contacto</p>
      {$rows}";

    $foot = "<p style=\"margin:16px 0 0;padding-top:16px;border-top:1px solid " . MO_BORDER . ";font-size:13px;line-height:1.6;color:" . MO_MUTED . "\">El cliente ya recibió un correo de confirmación. Si respondes este correo, le llega directo a {$d['email']}.</p>";

    return email_shell("{$d['nombre']} · {$d['industria']} · {$d['solucion']}", $head, $body, $foot);
}

/** Confirmación al cliente: qué recibimos, qué pasa ahora y algo útil mientras espera. */
function tpl_client(array $d, string $site): string {
    $logo = "{$site}/brand/email/mobile-one.png";
    $head = "<tr><td style=\"background:#ffffff;border-radius:16px 16px 0 0;padding:28px 32px 24px\">
      <a href=\"{$site}/\"><img src=\"{$logo}\" width=\"165\" height=\"32\" alt=\"Mobile One\" style=\"display:block;border:0\"></a>
    </td></tr>";

    $step = function (string $n, string $t, string $txt): string {
        return "<tr><td style=\"width:40px;vertical-align:top;padding:0 0 18px\"><div style=\"width:28px;height:28px;line-height:28px;border-radius:50%;background:" . MO_ACCENT . ";color:#ffffff;text-align:center;font-size:14px;font-weight:600\">{$n}</div></td>
          <td style=\"vertical-align:top;padding:2px 0 18px\"><p style=\"margin:0 0 2px;font-size:16px;font-weight:600;color:" . MO_NAVY . "\">{$t}</p><p style=\"margin:0;font-size:15px;line-height:1.55;color:" . MO_MUTED . "\">{$txt}</p></td></tr>";
    };
    $steps = $step('1', 'Revisamos tu operación', "Leemos lo que nos contaste sobre {$d['empresa']} para llegar con ejemplos de tu rubro.")
           . $step('2', 'Te contactamos', 'Coordinamos una demo de 30 minutos con tu catálogo, en el horario que te acomode.')
           . $step('3', 'Lo pruebas', 'Si te hace sentido, usas Mobile One 30 días gratis. La implementación no tiene costo.');

    $rows = email_rows([
        ['Empresa', $d['empresa']],
        ['Industria', $d['industria']],
        ['Solución de interés', $d['solucion']],
        ['Tu reto', nl2br($d['reto'])],
    ]);

    $body = "<h1 style=\"margin:0 0 12px;font-size:28px;line-height:1.2;font-weight:600;color:" . MO_NAVY . "\">Hola {$d['nombre_pila']}, recibimos tu mensaje</h1>
      <p style=\"margin:0 0 26px;font-size:16px;line-height:1.6;color:" . MO_MUTED . "\">Gracias por escribirnos. Un especialista de Mobile One se pondrá en contacto contigo para coordinar una demo.</p>
      <p style=\"margin:0 0 14px;font-size:12px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:" . MO_MUTED . "\">Qué pasa ahora</p>
      <table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">{$steps}</table>
      <div style=\"margin:8px 0 28px;padding:24px;background:" . MO_TINT . ";border-radius:16px\">
        <p style=\"margin:0 0 6px;font-size:17px;font-weight:600;color:" . MO_NAVY . "\">Mientras tanto</p>
        <p style=\"margin:0 0 16px;font-size:15px;line-height:1.55;color:" . MO_MUTED . "\">Revisa los planes: un precio por POS, con usuarios ilimitados e implementación sin costo.</p>
        " . email_btn("{$site}/precios/", 'Ver planes y precios') . email_btn("{$site}/producto/", 'Conocer el producto', false) . "
      </div>
      <p style=\"margin:0 0 4px;font-size:12px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:" . MO_MUTED . "\">Lo que nos enviaste</p>
      {$rows}";

    $foot = "<p style=\"margin:16px 0 0;padding-top:16px;border-top:1px solid " . MO_BORDER . ";font-size:15px;line-height:1.6;color:" . MO_TEXT . "\">¿Quieres agregar algo? Responde este correo y le llega directo al equipo.</p>
      <p style=\"margin:16px 0 0;font-size:12px;line-height:1.6;color:" . MO_MUTED . "\">Mobile One by DOT Solutions · Av. del Valle Norte 928, oficina 503, Huechuraba, Santiago de Chile.<br>Recibiste este correo porque completaste el formulario de contacto en nuestro sitio. Tratamos tus datos según nuestra <a href=\"{$site}/privacidad/\" style=\"color:" . MO_MUTED . "\">Política de Privacidad</a>.</p>";

    return email_shell('Recibimos tu solicitud. Te contactaremos para coordinar una demo de 30 minutos.', $head, $body, $foot);
}
