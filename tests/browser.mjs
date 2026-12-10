import {chromium} from 'playwright';
import {mkdir} from 'node:fs/promises';import assert from 'node:assert/strict';
const root='http://127.0.0.1:4173', browser=await chromium.launch();
await mkdir('qa-artifacts',{recursive:true});
try{
 for(const width of [360,390,768,1024,1440,1920]){
 const page=await browser.newPage({viewport:{width,height:width<650?844:1000},deviceScaleFactor:1});const errors=[];page.on('pageerror',e=>errors.push(e.message));
 for(const [name,path] of [['home','/'],['safaris','/safaris/'],['detail','/safaris/overnight-camel-safari/'],['stay','/stay/'],['tours','/tours/'],['enquiry','/enquiry/?mode=combined']]){
 const r=await page.goto(root+path);assert.equal(r.status(),200);assert.equal(await page.locator('h1').count(),1);assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),name+' overflow '+width);await page.screenshot({path:'qa-artifacts/'+name+'-'+width+'.png',fullPage:true});if(name==='home')await page.screenshot({path:'qa-artifacts/home-'+width+'.jpg',type:'jpeg',quality:90,fullPage:true});
 }
 await page.locator('[name=start]').fill('2099-01-01');await page.locator('[name=end]').fill('2099-01-03');await page.locator('[name=name]').fill('QA Traveller');await page.locator('[name=email]').fill('qa@example.invalid');await page.getByRole('button',{name:'Send booking request'}).click();await page.locator('.receipt').waitFor();assert.match(await page.locator('.reference').innerText(),/WL-[A-F0-9]{16}/);await page.reload();assert.ok(await page.locator('.receipt').isVisible());assert.deepEqual(errors,[]);await page.close();
 }
 const page=await browser.newPage({javaScriptEnabled:false});await page.goto(root+'/enquiry/?mode=stay');await page.locator('[name=start]').fill('2099-01-01');await page.locator('[name=end]').fill('2099-01-02');await page.locator('[name=name]').fill('QA Traveller');await page.locator('[name=email]').fill('qa@example.invalid');await page.getByRole('button',{name:'Send booking request'}).click();await page.locator('.receipt').waitFor();assert.equal((await page.goto(root+'/not-a-page/')).status(),404);assert.equal((await page.goto(root+'/app/catalogue.php')).status(),404);await page.close();
 const ctx=await browser.newContext();const get=await ctx.request.get(root+'/enquiry/');const html=await get.text();const csrf=html.match(/name="csrf" value="([a-f0-9]+)"/)[1],nonce=html.match(/name="nonce" value="([a-f0-9]+)"/)[1];const bad=await ctx.request.post(root+'/enquiry/',{form:{csrf,nonce,mode:'stay',start:'2099-01-01',end:'2099-01-01',guests:'2',name:'QA',email:'qa@example.invalid'}});assert.equal(bad.status(),422);assert.match(await bad.text(),/Checkout must be after arrival/);await ctx.close();
 const finder=await browser.newPage();await finder.goto(root+'/');await finder.locator('.finder [name=mode]').selectOption('stay');await finder.locator('.finder [name=start]').fill('2099-01-01');await finder.locator('.finder [name=end]').fill('2099-01-02');await finder.locator('.finder button').click();assert.equal(await finder.locator('#enquiry [name=mode]').inputValue(),'stay');assert.equal(await finder.locator('#enquiry [name=start]').inputValue(),'2099-01-01');await finder.close();
 for(const theme of ['expedition','atlas','nomad']){
  for(const width of [390,768,1440]){
   const page=await browser.newPage({viewport:{width,height:width===390?844:1000},deviceScaleFactor:1});
   const errors=[];page.on('pageerror',e=>errors.push(e.message));
   const response=await page.goto(root+'/?theme='+theme);assert.equal(response.status(),200);
   assert.ok(await page.locator('body').evaluate((el,t)=>el.classList.contains('theme-'+t),theme));
   assert.equal(await page.locator('h1').count(),1);
   assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),theme+' overflow '+width);
   assert.equal(await page.locator('.study-catalogue article').count(),5);
   await page.screenshot({path:'qa-artifacts/'+theme+'-'+width+'.jpg',type:'jpeg',quality:92,fullPage:true});
   await page.screenshot({path:'qa-artifacts/'+theme+'-'+width+'-hero.jpg',type:'jpeg',quality:92});
   await page.locator('.finder [name=mode]').selectOption('stay');
   await page.locator('.finder [name=start]').fill('2099-01-01');
   await page.locator('.finder [name=end]').fill('2099-01-02');
   await page.locator('.finder button').click();
   assert.equal(await page.locator('#enquiry [name=mode]').inputValue(),'stay');
   assert.equal(await page.locator('#enquiry [name=start]').inputValue(),'2099-01-01');
   assert.deepEqual(errors,[]);await page.close();
  }
 }
 const compare=await browser.newPage();await compare.goto(root+'/?theme=unknown');
 assert.ok(await compare.locator('body.theme-shizuka').count());
 await compare.getByRole('navigation',{name:'Compare themes'}).getByRole('link',{name:'The Desert Atlas'}).click();
 assert.ok(await compare.locator('body.theme-atlas').count());await compare.close();
}finally{await browser.close()}
