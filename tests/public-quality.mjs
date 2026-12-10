import {chromium} from 'playwright';
import {publicRoutes} from './route-contract.mjs';
import {mkdir,writeFile} from 'node:fs/promises';
import {createRequire} from 'node:module';
import assert from 'node:assert/strict';
const require=createRequire(import.meta.url);
const axe=require.resolve('axe-core/axe.min.js');
const root='http://127.0.0.1:4173';
const browser=await chromium.launch();
await mkdir('qa-artifacts',{recursive:true});
const results=[],failures=[];
try{
 const discovery=await browser.newPage();
 const seen=new Set(),queue=['/'];
 while(queue.length){
  const path=queue.shift();if(seen.has(path))continue;seen.add(path);
  const response=await discovery.goto(root+path);assert.equal(response.status(),200,path);
  for(const href of await discovery.locator('a[href^="/"]:not([data-gallery-photo])').evaluateAll(links=>links.map(a=>new URL(a.href).pathname)))if(!seen.has(href))queue.push(href);
 }
 await discovery.close();assert.deepEqual([...seen].sort(),[...publicRoutes].sort());
 for(const width of [390,1440]){
  for(const path of [...seen,'/safaris/?find=1&time=night&preference=stars&group=family','/safaris/?find=1&time=afternoon&preference=stars','/missing-quality-page/']){
   const page=await browser.newPage({viewport:{width,height:900},reducedMotion:'reduce',bypassCSP:true});
   const errors=[];page.on('pageerror',e=>errors.push(e.message));
   const response=await page.goto(root+path,{waitUntil:'networkidle'});
   assert.equal(response.status(),path==='/missing-quality-page/'?404:200);
   for(const img of await page.locator('img:not([data-gallery-image])').all()){await img.scrollIntoViewIfNeeded();await img.evaluate(i=>i.decode());}
   await page.evaluate(()=>scrollTo(0,0));
   const metrics=await page.evaluate(()=>{
    const nav=performance.getEntriesByType('navigation')[0];
    const resources=performance.getEntriesByType('resource');
    const scripts=resources.filter(r=>new URL(r.name).pathname.endsWith('.js'));
    const styles=resources.filter(r=>new URL(r.name).pathname.endsWith('.css'));
    return {htmlBytes:nav.decodedBodySize,cssBytes:styles.reduce((n,r)=>n+r.decodedBodySize,0),jsBytes:scripts.reduce((n,r)=>n+r.decodedBodySize,0),resourceCount:resources.length,external:resources.filter(r=>new URL(r.name).origin!==location.origin).map(r=>r.name),overflow:document.documentElement.scrollWidth>innerWidth};
   });
   await page.addScriptTag({path:axe});
   const audit=await page.evaluate(async()=>window.axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21a','wcag21aa']}}));
   const violations=audit.violations.map(v=>({id:v.id,impact:v.impact,description:v.description,nodes:v.nodes.map(n=>n.target)}));
   results.push({path,width,...metrics,violations});
   if(violations.length)failures.push({path,width,violations});
   if(metrics.htmlBytes>100*1024||metrics.cssBytes>50*1024||metrics.jsBytes>15*1024||metrics.external.length||metrics.overflow||errors.length)failures.push({path,width,metrics,errors});
   await page.close();
  }
 }
 const menu=await browser.newPage({viewport:{width:390,height:844}});
 await menu.goto(root+'/');const toggle=menu.getByRole('button',{name:'Menu'});const nav=menu.locator('#primary-nav');
 await toggle.waitFor();assert.equal(await toggle.getAttribute('aria-expanded'),'false');assert.equal(await nav.isVisible(),false);
 await toggle.click();assert.equal(await nav.isVisible(),true);assert.equal(await toggle.getAttribute('aria-expanded'),'true');
 await menu.keyboard.press('Escape');assert.equal(await nav.isVisible(),false);assert.equal(await toggle.evaluate(el=>document.activeElement===el),true);
 await toggle.click();await nav.getByRole('link',{name:'Safaris',exact:true}).click();assert.match(menu.url(),/\/safaris\/$/);
 await menu.setViewportSize({width:1440,height:900});assert.equal(await nav.isVisible(),true);assert.equal(await toggle.isVisible(),false);
 await menu.close();
 const nojs=await browser.newPage({javaScriptEnabled:false,viewport:{width:320,height:844}});
 await nojs.goto(root+'/');assert.equal(await nojs.locator('#primary-nav').isVisible(),true);assert.equal(await nojs.locator('.nav-toggle').isVisible(),false);assert.equal(await nojs.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),true);await nojs.close();
 console.log('Audited '+results.length+' page/viewport combinations.');
}finally{
 await writeFile('qa-artifacts/public-quality.json',JSON.stringify({results,failures},null,2));
 await browser.close();
}
assert.deepEqual(failures,[],'Public accessibility/performance budget violations; see public-quality.json');
