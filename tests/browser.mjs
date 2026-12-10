import {chromium} from 'playwright';
import {mkdir} from 'node:fs/promises';import assert from 'node:assert/strict';
const root='http://127.0.0.1:4173', browser=await chromium.launch();
await mkdir('qa-artifacts',{recursive:true});
try{
 for(const width of [360,390,768,1024,1440,1920]){
 const page=await browser.newPage({viewport:{width,height:width<650?844:1000},deviceScaleFactor:1});const errors=[];page.on('pageerror',e=>errors.push(e.message));
 for(const [name,path] of [['home','/'],['safaris','/safaris/'],['detail','/safaris/overnight-camel-safari/'],['stay','/stay/'],['tours','/tours/'],['enquiry','/enquiry/?mode=combined']]){
 const r=await page.goto(root+path);assert.equal(r.status(),200);assert.equal(await page.locator('h1').count(),1);assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),name+' overflow '+width);await page.screenshot({path:'qa-artifacts/'+name+'-'+width+'.png',fullPage:true});
 }
 await page.locator('[name=start]').fill('2099-01-01');await page.locator('[name=end]').fill('2099-01-03');await page.getByRole('button',{name:'Prepare enquiry'}).click();await page.locator('#draft').waitFor();assert.match(await page.getByRole('link',{name:'Open email app'}).getAttribute('href'),/^mailto:/);assert.deepEqual(errors,[]);await page.close();
 }
 const page=await browser.newPage({javaScriptEnabled:false});await page.goto(root+'/enquiry/?mode=stay');await page.locator('[name=start]').fill('2099-01-01');await page.locator('[name=end]').fill('2099-01-02');await page.getByRole('button',{name:'Prepare enquiry'}).click();await page.locator('#draft').waitFor();assert.equal((await page.goto(root+'/not-a-page/')).status(),404);assert.equal((await page.goto(root+'/app/catalogue.php')).status(),404);await page.close();
 const ctx=await browser.newContext();const bad=await ctx.request.post(root+'/enquiry/',{form:{mode:'stay',start:'2099-01-01',end:'2099-01-01',guests:'2'}});assert.equal(bad.status(),422);assert.match(await bad.text(),/Checkout must be after arrival/);await ctx.close();
 const finder=await browser.newPage();await finder.goto(root+'/');await finder.locator('.finder [name=mode]').selectOption('stay');await finder.locator('.finder [name=start]').fill('2099-01-01');await finder.locator('.finder [name=end]').fill('2099-01-02');await finder.locator('.finder button').click();assert.equal(await finder.locator('#enquiry [name=mode]').inputValue(),'stay');assert.equal(await finder.locator('#enquiry [name=start]').inputValue(),'2099-01-01');await finder.close();
}finally{await browser.close()}
