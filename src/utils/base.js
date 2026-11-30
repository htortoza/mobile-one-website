// src/utils/base.js
// Antepone import.meta.env.BASE_URL a rutas root-relative ("/foo") para que
// el sitio funcione tanto en el dominio real (base "/") como en un GitHub
// Pages project page (base "/repo/", ver GH_PAGES_BASE en astro.config.mjs).
// No toca URLs externas, mailto:, tel:, anchors (#) ni rutas ya absolutas http(s).
//
// SEO: las páginas se sirven como /ruta/ (build.format 'directory', y así están
// indexadas hoy en mobile-one.io). Un link a "/ruta" sin barra cuesta una
// redirección 308 en Cloudflare Pages y no coincide con el canonical, así que
// se agrega la barra final a toda ruta sin extensión (respetando ?query y #hash).
export function withBase(path) {
  if (!path) return path;
  if (/^(https?:)?\/\//.test(path) || /^(mailto|tel):/.test(path) || path.startsWith('#')) {
    return path;
  }
  const base = import.meta.env.BASE_URL.replace(/\/$/, '');
  const [, p, rest = ''] = path.match(/^([^?#]*)(.*)$/);
  const last = p.split('/').pop();
  const withSlash = p.endsWith('/') || last.includes('.') ? p : `${p}/`;
  return base + (withSlash.startsWith('/') ? withSlash : `/${withSlash}`) + rest;
}
