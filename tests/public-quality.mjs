import {chromium} from 'playwright';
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
  for(const href of await discovery.locator('a[href^="/"]').evaluateAll(links=>links.map(a=>new URL(a.href).pathname)))if(!seen.has(href))queue.push(href);
 }
 await discovery.close();assert.equal(seen.size,24);
 for(const width of [390,1440]){
  for(const path of [...seen,'/missing-quality-page/']){
   const page=await browser.newPage({viewport:{width,height:900},reducedMotion:'reduce',bypassCSP:true});
   const errors=[];page.on('pageerror',e=>errors.push(e.message));
   const response=await page.goto(root+path,{waitUntil:'networkidle'});
   assert.equal(response.status(),path==='/missing-quality-page/'?404:200);
   for(const img of await page.locator('img').all()){await img.scrollIntoViewIfNeeded();await img.evaluate(i=>i.decode());}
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
 for(const [width,javaScriptEnabled] of [[390,true],[320,false]]){
  const page=await browser.newPage({javaScriptEnabled,viewport:{width,height:844}});
  await page.goto(root+'/');
  const nav=page.getByRole('navigation',{name:'Main navigation'});
  await nav.getByRole('link',{name:'Rooms',exact:true}).click();
  assert.equal(new URL(page.url()).pathname,'/stay/');
  await nav.getByRole('link',{name:'Desert safari',exact:true}).click();
  assert.equal(new URL(page.url()).pathname,'/safaris/');
  await page.waitForLoadState();
  await page.evaluate(()=>document.fonts.ready.then(()=>undefined));
  assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),true,`Safari page fits at ${width}px`);
  await page.close();
 }
 console.log('Audited '+results.length+' page/viewport combinations.');
}finally{
 await writeFile('qa-artifacts/public-quality.json',JSON.stringify({results,failures},null,2));
 await browser.close();
}
assert.deepEqual(failures,[],'Public accessibility/performance budget violations; see public-quality.json');
