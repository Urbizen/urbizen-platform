#!/usr/bin/env node

const base = (process.argv[2] || 'https://urbizen.fr').replace(/\/$/, '');
const slugs = [
  'paris', 'marseille', 'lyon', 'toulouse', 'nice', 'nantes', 'montpellier', 'strasbourg', 'bordeaux', 'lille',
  'rennes', 'reims', 'toulon', 'grenoble', 'dijon', 'angers', 'nimes', 'clermont-ferrand', 'le-havre', 'saint-etienne',
];
const urls = [`${base}/villes/`, ...slugs.map((slug) => `${base}/villes/${slug}/`)];
const failures = [];

for (const url of urls) {
  const response = await fetch(url, { redirect: 'follow', headers: { 'user-agent': 'UrbizenReleaseCheck/1.0' } });
  const html = await response.text();
  if (response.status !== 200) failures.push(`${url} répond ${response.status}`);
  if (response.url.replace(/\/$/, '') !== url.replace(/\/$/, '')) failures.push(`${url} redirige vers ${response.url}`);
  if ((html.match(/<h1\b/gi) || []).length !== 1) failures.push(`${url} ne contient pas exactement un H1`);
  if (/noindex/i.test((html.match(/<meta[^>]+name=["']robots["'][^>]*>/i) || [''])[0])) failures.push(`${url} contient noindex`);
  const canonical = (html.match(/<link[^>]+rel=["']canonical["'][^>]+href=["']([^"']+)/i) || [])[1]
    || (html.match(/<link[^>]+href=["']([^"']+)["'][^>]+rel=["']canonical["']/i) || [])[1];
  if (!canonical || canonical.replace(/\/$/, '') !== url.replace(/\/$/, '')) failures.push(`${url} a un canonical absent ou incorrect`);
  if (!html.includes('Sources consultées') && !url.endsWith('/villes/')) failures.push(`${url} ne rend pas les sources`);
  if (!html.includes('page-ville')) {
    // Le nom du template n’est normalement pas imprimé : on contrôle plutôt sa classe racine.
    if (!html.includes('urbizen-villes')) failures.push(`${url} ne rend pas le gabarit local`);
  }
}

const hub = await (await fetch(`${base}/villes/`)).text();
for (const slug of slugs) {
  if (!hub.includes(`/villes/${slug}/`)) failures.push(`Le hub ne lie pas ${slug}`);
}

const sitemapResponse = await fetch(`${base}/page-sitemap.xml`, { redirect: 'follow' });
const sitemap = await sitemapResponse.text();
for (const url of urls) {
  if (!sitemap.includes(url)) failures.push(`${url} manque au sitemap des Pages`);
}

if (failures.length) {
  console.error(`ÉCHEC — ${failures.length} contrôle(s) en ligne :\n- ${failures.join('\n- ')}`);
  process.exit(1);
}

console.log(`OK — ${urls.length} URL locales publiques, indexables, canoniques et présentes au sitemap.`);
