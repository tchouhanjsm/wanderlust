import assert from 'node:assert/strict';
const root='http://127.0.0.1:4174';
const get=path=>fetch(root+path);
const page=await get('/safaris/');
assert.equal(page.status,200);
assert.equal(page.headers.get('x-robots-tag'),'index,follow');
const html=await page.text();
assert.match(html,/<link rel="canonical" href="https:\/\/wanderlust\.example\/safaris\/">/);
assert.match(html,/<meta name="robots" content="index,follow">/);
const robots=await get('/robots.txt');
assert.equal(robots.status,200);
assert.match(await robots.text(),/Sitemap: https:\/\/wanderlust\.example\/sitemap\.xml/);
const sitemap=await get('/sitemap.xml');
assert.equal(sitemap.status,200);
assert.match(sitemap.headers.get('content-type'),/application\/xml/);
const xml=await sitemap.text();
assert.equal((xml.match(/<loc>/g)||[]).length,20);
for(const path of ['/staff/','/enquiry/','/privacy/','/missing/']){
 assert.ok(!(xml.includes('https://wanderlust.example'+path)),path);
 const response=await get(path);
 assert.equal(response.headers.get('x-robots-tag'),'noindex,nofollow',path);
}
console.log('PASS: launch HTTP SEO controls');
