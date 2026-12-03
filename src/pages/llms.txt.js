// src/pages/llms.txt.js — /llms.txt (estándar llmstxt.org) para motores de respuesta (AEO).
// Resumen factual del producto + índice de páginas clave. Se arma en el build desde los mismos
// datos del sitio (planes, industrias, soluciones, comparativas): no se desactualiza a mano.
// Reglas: solo datos publicados en el sitio; e-commerce siempre como "próximamente".
import { PLANS } from '../utils/seo.js';
import { industrias } from '../data/industrias.js';
import { soluciones } from '../data/soluciones.js';
import { comparativas } from '../data/comparativas.js';

export function GET({ site }) {
  const u = (path) => new URL(path.replace(/^\//, ''), site).href;
  const uf = (n) => n.toLocaleString('es-CL');
  const body = `# Mobile One

> Mobile One es un sistema de punto de venta (POS) para retail con varias tiendas en Chile y Perú, desarrollado por DOT Solutions (Partner Gold de SAP Business One, Santiago de Chile). Incluye POS móvil para vender y cobrar en la sala, caja de pago que sigue vendiendo y facturando sin internet, y un panel web de control. Se integra con SAP Business One, Retail Pro y Retail Pro Prism.

## Datos clave

- Países: Chile y Perú.
- POS móvil: el vendedor consulta el stock de toda la red, arma la venta y cobra con el terminal de pago desde la sala.
- Caja de pago: venta en mostrador; instalada, sigue vendiendo y facturando sin internet y sincroniza al volver la conexión.
- Panel web: ventas en vivo, cajas y turnos, stock, usuarios y perfiles.
- Documentos electrónicos: boleta y factura electrónica en Chile (SII) y comprobante electrónico en Perú (SUNAT), con DotDTE.
- Medios de pago: Transbank, Getnet y Mercado Pago en Chile; Niubiz y Mercado Pago en Perú. Pagos mixtos.
- ERP: SAP Business One, Retail Pro y Retail Pro Prism, en ambos sentidos.
- Pasillo infinito: vender stock de otra tienda con retiro o despacho.
- Implementación: menos de una semana, sin costo.
- E-commerce: próximamente (no disponible todavía).

## Precios (Chile, por POS, al mes, + IVA)

${PLANS.map((p) => `- Plan ${p.name}: ${uf(p.price)} UF + IVA. ${p.desc}`).join('\n')}
- Plan Enterprise: sin precio publicado; se cotiza (holdings, multitienda, más de una empresa, ERP o catálogos grandes).
- En todos los planes: usuarios ilimitados, productos sin límite, implementación sin costo, caja incluida, 30 días de prueba gratis y sin permanencia.
- Se cotiza aparte: integraciones con ERP (presupuesto personalizado) y equipos.
- Perú: precios por cotización.

## Páginas principales

- [Producto](${u('/producto/')}): módulos del POS, caja de pago y panel.
- [Precios](${u('/precios/')}): planes, qué incluye cada uno y preguntas frecuentes.
- [Integraciones](${u('/integraciones/')}): ERP, medios de pago y facturación electrónica.
- [Quiénes somos](${u('/nosotros/')}): DOT Solutions, el equipo detrás de Mobile One.
- [Contacto](${u('/contacto/')}): agendar una demo.

## Soluciones

${soluciones.map((s) => `- [${s.name}](${u(`/soluciones/${s.slug}/`)}): ${s.card}`).join('\n')}

## Por industria

- [Todas las industrias](${u('/industrias/')}): retail, hospitalidad y otras industrias.
${industrias.filter((i) => i.status !== 'desarrollo').map((i) => `- [${i.name}](${u(`/industrias/${i.slug}/`)}): ${i.short}`).join('\n')}

## Integraciones

- [SAP Business One](${u('/integraciones/erp/sap-business-one/')})
- [Retail Pro](${u('/integraciones/erp/retail-pro/')})
- [Retail Pro Prism](${u('/integraciones/erp/retail-pro-prism/')})
- [Transbank](${u('/integraciones/medios-de-pago/transbank/')})
- [Getnet](${u('/integraciones/medios-de-pago/getnet/')})
- [Mercado Pago](${u('/integraciones/medios-de-pago/mercado-pago/')})
- [Niubiz](${u('/integraciones/medios-de-pago/niubiz/')})
- [Facturación electrónica](${u('/integraciones/facturacion/')})

## Comparativas

${comparativas.map((c) => `- [Mobile One como alternativa a ${c.name}](${u(`/comparativas/${c.slug}/`)})`).join('\n')}

## Optional

- [Calculadora de ventas perdidas por filas](${u('/herramientas/calculadora-ventas-perdidas/')})
- [Recursos](${u('/recursos/')})
`;
  return new Response(body, { headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
}
