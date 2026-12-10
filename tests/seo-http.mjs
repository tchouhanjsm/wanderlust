import assert from 'node:assert/strict';
import {publicRoutes} from './route-contract.mjs';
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
assert.equal((xml.match(/<loc>/g)||[]).length,publicRoutes.length-3);
for(const path of ['/staff/','/enquiry/','/privacy/','/cancellation-refund-policy/','/missing/']){
 assert.ok(!(xml.includes('https://wanderlust.example'+path)),path);
 const response=await get(path);
 assert.equal(response.headers.get('x-robots-tag'),'noindex,nofollow',path);
}
console.log('PASS: launch HTTP SEO controls');

const graph=JSON.parse((await (await get('/')).text()).match(/<script type="application\/ld\+json">(.*?)<\/script>/s)[1]);
assert.ok(graph['@graph'].some(item=>item['@type']==='Organization'));
const detail=await get('/safaris/overnight-camel-safari/');
const crumbs=JSON.parse((await detail.text()).match(/<script type="application\/ld\+json">(.*?)<\/script>/s)[1]);
assert.equal(crumbs['@graph'][0].itemListElement.length,3);
const alias=await fetch(root+'/safaris?source=legacy',{redirect:'manual'});
assert.equal(alias.status,301);assert.equal(alias.headers.get('location'),'/safaris/?source=legacy');
const legacy=await fetch(root+'/index.php',{redirect:'manual'});
assert.equal(legacy.status,301);assert.equal(legacy.headers.get('location'),'/');
assert.equal((await get('/unverified-old-page.html')).status,404);
console.log('PASS: structured data and safe public redirects');
