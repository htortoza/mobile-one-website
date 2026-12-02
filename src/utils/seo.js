// src/utils/seo.js — helpers de datos estructurados (JSON-LD).
// Reglas: solo datos verificables (nada de ratings, precios ni reseñas inventadas: Google
// penaliza el marcado engañoso). Los precios de PLANS son los publicados en /precios. Las URLs van con barra final = canonical real del sitio.
const SITE = 'https://mobile-one.io';
const url = (href = '/') => SITE + (href.endsWith('/') ? href : `${href}/`).replace(/\/+$/, '/');

// Entidades con @id estable: cada página las referencia en vez de repetirlas, y Google
// consolida "Mobile One" como una sola entidad (marca + software).
export const ORG_ID = `${SITE}/#organization`;
export const APP_ID = `${SITE}/#software`;

export const orgSchema = {
  '@type': 'Organization',
  '@id': ORG_ID,
  name: 'Mobile One',
  url: `${SITE}/`,
  logo: { '@type': 'ImageObject', url: `${SITE}/brand/mobile-one-logo-512.png`, width: 512, height: 512 },
  email: 'contacto@dotsolutions.io',
  areaServed: [{ '@type': 'Country', name: 'Chile' }, { '@type': 'Country', name: 'Perú' }],
  parentOrganization: { '@type': 'Organization', name: 'DOT Solutions', url: 'https://dotsolutions.io' },
};

// Planes publicados en /precios (Chile, por POS, al mes, + IVA). CLF = Unidad de Fomento (ISO 4217).
// Fuente única: /precios y este esquema leen de aquí. Enterprise no tiene precio publicado.
// Fecha de la última revisión de precios: se muestra en /precios y va en dateModified.
export const PRICES_UPDATED = '2026-12-01';
export const PLANS = [
  { name: 'Digital', price: 1.3, desc: 'Caja de pago, panel web, boleta y factura electrónica, cobro integrado, promociones y recepción de mercadería.' },
  { name: 'Estándar', price: 1.9, desc: 'Todo lo de Digital más POS móvil para vender y cobrar en la sala. E-commerce próximamente.' },
];
const offers = PLANS.map((p) => ({
  '@type': 'Offer',
  name: `Plan ${p.name}`,
  description: p.desc,
  url: `${SITE}/precios/`,
  areaServed: { '@type': 'Country', name: 'Chile' },
  priceSpecification: {
    '@type': 'UnitPriceSpecification',
    price: p.price,
    priceCurrency: 'CLF',
    valueAddedTaxIncluded: false,
    unitText: 'POS al mes',
    referenceQuantity: { '@type': 'QuantitativeValue', value: 1, unitCode: 'MON' },
  },
}));

export const softwareSchema = {
  '@type': 'SoftwareApplication',
  '@id': APP_ID,
  name: 'Mobile One',
  url: `${SITE}/producto/`,
  applicationCategory: 'BusinessApplication',
  applicationSubCategory: 'Punto de venta (POS) para retail',
  operatingSystem: 'Android, Web',
  inLanguage: 'es',
  description:
    'Plataforma de punto de venta para retail con varias tiendas: POS móvil para vender y cobrar en la sala, caja fija con pantalla táctil que vende y factura sin internet, panel web de control e integración con SAP Business One, Retail Pro y terminales de pago.',
  featureList: [
    'POS móvil para vender y cobrar en la sala',
    'Caja fija con pantalla táctil',
    'Caja de pago que vende y factura sin internet',
    'Stock de toda la red de tiendas',
    'Integración con SAP Business One, Retail Pro y Retail Pro Prism',
    'Cobro con Transbank, Getnet, Mercado Pago y Niubiz',
    'Boleta y factura electrónica (Chile) y comprobante electrónico (Perú)',
    'Promociones, cupones y giftcards',
    'Recepción de mercadería e inventario',
    'Reportes y panel de control web',
  ],
  areaServed: [{ '@type': 'Country', name: 'Chile' }, { '@type': 'Country', name: 'Perú' }],
  publisher: { '@id': ORG_ID },
  image: `${SITE}/images/og/producto.jpg`,
  offers,
};

export const websiteSchema = {
  '@type': 'WebSite',
  '@id': `${SITE}/#website`,
  name: 'Mobile One',
  url: `${SITE}/`,
  inLanguage: 'es',
  publisher: { '@id': ORG_ID },
};

export function faqSchema(items) {
  return { '@type': 'FAQPage', mainEntity: items.map((f) => ({ '@type': 'Question', name: f.q, acceptedAnswer: { '@type': 'Answer', text: f.a } })) };
}
export function breadcrumbSchema(trail) {
  return { '@type': 'BreadcrumbList', itemListElement: trail.map((t, i) => ({ '@type': 'ListItem', position: i + 1, name: t.label, item: url(t.href) })) };
}
// Une varios nodos en un único @graph.
export function graph(...nodes) { return { '@context': 'https://schema.org', '@graph': nodes.filter(Boolean) }; }
