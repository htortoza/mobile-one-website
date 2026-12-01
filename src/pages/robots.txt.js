// src/pages/robots.txt.js
// robots.txt generado en el build a partir de `site` (astro.config.mjs): permite rastrear todo el
// sitio y apunta al sitemap del dominio real. AEO: se nombran explícitamente los rastreadores de
// motores de respuesta (ChatGPT, Claude, Perplexity, Gemini, Apple) para dejar clara la autorización.
const AI_BOTS = ['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot-Extended'];

export function GET({ site }) {
  const sitemap = new URL('sitemap-index.xml', site).href;
  const body = [
    'User-agent: *', 'Allow: /', '',
    ...AI_BOTS.flatMap((b) => [`User-agent: ${b}`, 'Allow: /', '']),
    `Sitemap: ${sitemap}`, '',
  ].join('\n');
  return new Response(body, { headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
}
