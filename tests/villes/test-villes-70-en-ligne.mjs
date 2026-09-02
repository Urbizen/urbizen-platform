#!/usr/bin/env node

const base = (process.argv[2] || 'https://urbizen.fr').replace(/\/$/, '');
const lot1 = [
  'paris', 'marseille', 'lyon', 'toulouse', 'nice', 'nantes', 'montpellier', 'strasbourg', 'bordeaux', 'lille',
  'rennes', 'reims', 'toulon', 'grenoble', 'dijon', 'angers', 'nimes', 'clermont-ferrand', 'le-havre', 'saint-etienne',
];
const lot2 = [
  'villeurbanne', 'aix-en-provence', 'brest', 'tours', 'amiens', 'limoges', 'annecy', 'perpignan', 'boulogne-billancourt', 'metz',
  'besancon', 'orleans', 'rouen', 'mulhouse', 'caen', 'nancy', 'argenteuil', 'montreuil', 'roubaix', 'tourcoing',
  'nanterre', 'avignon', 'vitry-sur-seine', 'creteil', 'poitiers', 'dunkerque', 'aubervilliers', 'versailles', 'aulnay-sous-bois', 'colombes',
  'asnieres-sur-seine', 'saint-denis', 'la-rochelle', 'rueil-malmaison', 'antibes', 'calais', 'cannes', 'beziers', 'colmar', 'valence',
  'quimper', 'troyes', 'pau', 'merignac', 'ajaccio', 'lorient', 'saint-nazaire', 'chambery', 'niort', 'la-roche-sur-yon',
];
const slugs = [...lot1, ...lot2];
const urls = [`${base}/villes/`, ...slugs.map((slug) => `${base}/villes/${slug}/`)];
const failures = [];

async function inspect(url) {
  const response = await fetch(url, { redirect: 'follow', headers: { 'user-agent': 'UrbizenReleaseCheck/2.0' } });
  const html = await response.text();
  if (response.status !== 200) failures.push(`${url} répond ${response.status}`);
  if (response.url.replace(/\/$/, '') !== url.replace(/\/$/, '')) failures.push(`${url} redirige vers ${response.url}`);
  if ((html.match(/<h1\b/gi) || []).length !== 1) failures.push(`${url} ne contient pas exactement un H1`);
  if (/noindex/i.test((html.match(/<meta[^>]+name=["']robots["'][^>]*>/i) || [''])[0])) failures.push(`${url} contient noindex`);
  const canonical = (html.match(/<link[^>]+rel=["']canonical["'][^>]+href=["']([^"']+)/i) || [])[1]
    || (html.match(/<link[^>]+href=["']([^"']+)["'][^>]+rel=["']canonical["']/i) || [])[1];
  if (!canonical || canonical.replace(/\/$/, '') !== url.replace(/\/$/, '')) failures.push(`${url} a un canonical absent ou incorrect`);
  if (!url.endsWith('/villes/') && !html.includes('Sources consultées')) failures.push(`${url} ne rend pas les sources`);
  if (!html.includes('urbizen-villes')) failures.push(`${url} ne rend pas le gabarit local`);
}

for (let index = 0; index < urls.length; index += 10) {
  await Promise.all(urls.slice(index, index + 10).map(inspect));
}

const hub = await (await fetch(`${base}/villes/`, { headers: { 'user-agent': 'UrbizenReleaseCheck/2.0' } })).text();
for (const slug of slugs) {
  if (!hub.includes(`/villes/${slug}/`)) failures.push(`Le hub ne lie pas ${slug}`);
}
if ((hub.match(/class="villes-grille"/g) || []).length !== 1) failures.push('Le hub ne contient pas exactement une grille de villes');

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
