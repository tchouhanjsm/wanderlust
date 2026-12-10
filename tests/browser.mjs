import {chromium} from 'playwright';
import {mkdir} from 'node:fs/promises';import assert from 'node:assert/strict';
const root='http://127.0.0.1:4173', browser=await chromium.launch();
await mkdir('qa-artifacts',{recursive:true});
try{
 for(const width of [360,390,768,1024,1440,1920]){
 const page=await browser.newPage({viewport:{width,height:width<650?844:1000},deviceScaleFactor:1});const errors=[];page.on('pageerror',e=>errors.push(e.message));
 for(const [name,path] of [['home','/'],['safaris','/safaris/'],['detail','/safaris/overnight-camel-safari/'],['stay','/stay/'],['tours','/tours/'],['packages','/packages/'],['contact','/contact/'],['about','/about/'],['guide','/guide/'],['guide-plan','/guide/jaisalmer-two-or-three-days/'],['guide-care','/guide/travelling-thoughtfully/'],['getting-here','/getting-here/'],['enquiry','/enquiry/?mode=combined']]){
 const r=await page.goto(root+path);assert.equal(r.status(),200);assert.ok(await page.locator('body.theme-golden-city').count());assert.equal(await page.locator('h1').count(),1);assert.equal(await page.locator('meta[name=robots]').getAttribute('content'),'noindex,nofollow');assert.equal(r.headers()['x-robots-tag'],'noindex,nofollow');if(name==='home'){assert.equal(await page.locator('.home-paths h2').count(),2);assert.equal(await page.locator('.home-hero img').getAttribute('fetchpriority'),'high');}else{assert.equal(await page.locator('nav[aria-label=Breadcrumb]').count(),1);}assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),name+' overflow '+width);await page.screenshot({path:'qa-artifacts/'+name+'-'+width+'.png',fullPage:true});if([390,768,1440].includes(width)){await page.screenshot({path:'qa-artifacts/golden-city-'+name+'-'+width+'.jpg',type:'jpeg',quality:90,fullPage:true});if(name==='home')await page.screenshot({path:'qa-artifacts/golden-city-hero-'+width+'.jpg',type:'jpeg',quality:92});}
 }
 await page.locator('[name=start]').fill('2099-01-01');await page.locator('[name=end]').fill('2099-01-03');await page.locator('[name=name]').fill('QA Traveller');await page.locator('[name=email]').fill('qa@example.invalid');await page.getByRole('button',{name:'Send booking request'}).click();await page.locator('.receipt').waitFor();assert.match(await page.locator('.reference').innerText(),/WL-[A-F0-9]{16}/);await page.reload();assert.ok(await page.locator('.receipt').isVisible());assert.deepEqual(errors,[]);await page.close();
 }
 const page=await browser.newPage({javaScriptEnabled:false});
 for(const journey of [
   {mode:'stay',homeLink:'Explore rooms',path:'/stay/',heading:'Wanderlust Guest House',enquiry:'Enquire about a room'},
   {mode:'safari',homeLink:'Explore safaris',path:'/safaris/',heading:'Wanderlust Desert Safari',enquiry:'Enquire about a safari'},
 ]){
   await page.goto(root+'/');
   await page.getByRole('link',{name:journey.homeLink,exact:true}).click();
   assert.equal(new URL(page.url()).pathname,journey.path);
   await page.getByRole('heading',{name:journey.heading,level:1}).waitFor();
   await page.getByRole('link',{name:journey.enquiry,exact:true}).click();
   assert.equal(await page.locator('[name=mode]').inputValue(),journey.mode);
   await page.locator('[name=start]').fill('2099-01-01');
   if(journey.mode==='stay')await page.locator('[name=end]').fill('2099-01-02');
   await page.locator('[name=name]').fill('QA Traveller');
   await page.locator('[name=email]').fill('qa@example.invalid');
   await page.getByRole('button',{name:'Send booking request'}).click();
   assert.match(await page.locator('.reference').innerText(),/WL-[A-F0-9]{16}/);
 }
 assert.equal((await page.goto(root+'/not-a-page/')).status(),404);
 assert.equal((await page.goto(root+'/app/catalogue.php')).status(),404);
 await page.close();
 const ctx=await browser.newContext();const get=await ctx.request.get(root+'/enquiry/');const html=await get.text();const csrf=html.match(/name="csrf" value="([a-f0-9]+)"/)[1],nonce=html.match(/name="nonce" value="([a-f0-9]+)"/)[1];const bad=await ctx.request.post(root+'/enquiry/',{form:{csrf,nonce,mode:'stay',start:'2099-01-01',end:'2099-01-01',guests:'2',name:'QA',email:'qa@example.invalid'}});assert.equal(bad.status(),422);assert.match(await bad.text(),/Checkout must be after arrival/);await ctx.close();
 const finder=await browser.newPage();await finder.goto(root+'/');await finder.locator('.finder [name=mode]').selectOption('stay');await finder.locator('.finder [name=start]').fill('2099-01-01');await finder.locator('.finder [name=end]').fill('2099-01-02');await finder.locator('.finder button').click();assert.equal(await finder.locator('#enquiry [name=mode]').inputValue(),'stay');assert.equal(await finder.locator('#enquiry [name=start]').inputValue(),'2099-01-01');await finder.close();
 const compare=await browser.newPage();for(const theme of ['nomad','shizuka','atlas','expedition','unknown']){await compare.goto(root+'/?theme='+theme);assert.ok(await compare.locator('body.theme-golden-city').count());assert.equal(await compare.locator('.theme-switcher').count(),0);}await compare.close();
 const routes=await browser.newPage();await routes.goto(root+'/safaris/');assert.equal(await routes.locator('.comparison tbody tr').count(),5);const urls=await routes.locator('.study-catalogue article a').evaluateAll(els=>els.map(a=>a.href));assert.equal(urls.length,5);for(const url of urls){assert.equal((await routes.goto(url)).status(),200);assert.ok(await routes.locator('body.theme-golden-city').count());assert.equal(await routes.locator('h1').count(),1);assert.equal(await routes.locator('.journey-facts dl > div').count(),5);assert.ok(await routes.locator('.journey-timeline li').count()>=3);assert.equal(await routes.locator('.journey-answer').count(),1);assert.equal(await routes.locator('.related-journey a').count(),1);assert.ok((await routes.locator('h1').innerText()).toLowerCase().includes('safari'));await routes.getByRole('link',{name:'Enquire about this safari'}).click();assert.ok((await routes.locator('[name=experience]').inputValue())!=='flexible');}await routes.close();
 const audit=await browser.newPage({viewport:{width:390,height:844}});const seen=new Set(),titles=new Set(),queue=['/'];const unexpected=[];audit.on('pageerror',e=>unexpected.push(e.message));audit.on('response',r=>{if(r.status()>=400&&r.url().startsWith(root))unexpected.push(r.status()+' '+r.url())});while(queue.length){const path=queue.shift();if(seen.has(path))continue;seen.add(path);const response=await audit.goto(root+path);assert.equal(response.status(),200,path);assert.equal(await audit.locator('h1').count(),1,path);const title=await audit.title();assert.ok(title&&!titles.has(title),'Unique page title '+path);titles.add(title);assert.ok(await audit.locator('meta[name=description]').getAttribute('content'));assert.equal(await audit.locator('meta[property="og:title"]').getAttribute('content'),title);for(const img of await audit.locator('img').all()){await img.scrollIntoViewIfNeeded();await img.evaluate(i=>i.decode());assert.ok(await img.getAttribute('alt'),path+' missing alt');}assert.equal(await audit.locator('main').count(),1,path+' main landmark');assert.equal(await audit.locator('a[href]').evaluateAll(links=>links.filter(a=>!(a.innerText||a.getAttribute('aria-label')||a.querySelector('img[alt]'))).length),0,path+' unnamed links');assert.ok(await audit.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),path+' overflow');for(const href of await audit.locator('a[href^="/"]').evaluateAll(els=>els.map(a=>new URL(a.href).pathname)))if(!seen.has(href))queue.push(href);}assert.equal(seen.size,24,'All 24 routes discoverable through site links');assert.deepEqual(unexpected,[],'No errors or broken subresources in public crawl');const robots=await audit.request.get(root+'/robots.txt');assert.equal(robots.status(),200);assert.match(await robots.text(),/Disallow: \//);assert.equal((await audit.request.get(root+'/sitemap.xml')).status(),404);assert.equal((await audit.request.get(root+'/assets/brand-mark.svg')).status(),200);for(const path of ['/app/bootstrap.php','/views/pages/home.php','/storage/bookings.sqlite'])assert.equal((await audit.goto(root+path)).status(),404);await audit.close();
 const publicUX=await browser.newPage({javaScriptEnabled:false,viewport:{width:390,height:844}});
 await publicUX.goto(root+'/');await publicUX.keyboard.press('Tab');assert.equal(await publicUX.locator(':focus').innerText(),'Skip to content');await publicUX.keyboard.press('Enter');assert.equal(await publicUX.locator(':focus').getAttribute('id'),'main');
 for(const slug of ['cultural-sightseeing','desert-villages','transfers']){await publicUX.goto(root+'/tours/'+slug+'/');const title=await publicUX.locator('h1').innerText();await publicUX.getByRole('link',{name:'Enquire about this tour'}).click();assert.equal(await publicUX.locator('[name=mode]').inputValue(),'tour');assert.equal(await publicUX.locator('[name=notes]').inputValue(),'Interested in: '+title);}
 for(const slug of ['jaisalmer-two-or-three-days','travelling-thoughtfully']){await publicUX.goto(root+'/guide/'+slug+'/');const links=await publicUX.locator('.guide-contents a').all();assert.equal(links.length,3);for(const link of links){const hash=await link.getAttribute('href');assert.equal(await publicUX.locator(hash).count(),1);}}
 await publicUX.close();
 const security=await browser.newContext();const form=await security.request.get(root+'/enquiry/');const body=await form.text();const tok=body.match(/name="nonce" value="([a-f0-9]+)"/)[1],ct=body.match(/name="csrf" value="([a-f0-9]+)"/)[1];
 const fields={csrf:ct,nonce:tok,mode:'safari',experience:'flexible',start:'2099-01-10',guests:'2',name:'QA Security',email:'security@example.invalid'};
 assert.equal((await security.request.post(root+'/enquiry/',{form:{...fields,nonce:'a'.repeat(32)}})).status(),403);
 assert.equal((await security.request.post(root+'/enquiry/',{form:{...fields,csrf:'invalid'}})).status(),403);
 const other=await browser.newContext();assert.equal((await other.request.post(root+'/enquiry/',{form:fields})).status(),403);await other.close();
 const saved=await security.request.post(root+'/enquiry/',{form:fields,maxRedirects:0});assert.equal(saved.status(),303);
 const retry=await security.request.post(root+'/enquiry/',{form:fields,maxRedirects:0});assert.equal(retry.status(),303);
 assert.equal((await security.request.post(root+'/enquiry/',{form:{...fields,name:'Changed guest'}})).status(),409);
 assert.equal((await security.request.post(root+'/enquiry/',{form:{...fields,notes:'x'.repeat(17000)}})).status(),413);
 assert.equal(form.headers()['x-frame-options'],'DENY');assert.ok(form.headers()['cache-control'].includes('no-store'));await security.close();
 if(process.env.QA_STAFF_PASSWORD){
 const staff=await browser.newPage({viewport:{width:1440,height:900}});
 await staff.goto(root+'/staff/');assert.match(staff.url(),/\/staff\/login\//);
 assert.equal(await staff.getByRole('heading',{name:'Staff sign in'}).count(),1);
 const denied=await staff.request.post(root+'/staff/login/',{form:{username:'qa-staff',password:process.env.QA_STAFF_PASSWORD}});assert.equal(denied.status(),403);
 await staff.locator('[name=username]').fill('qa-staff');await staff.locator('[name=password]').fill('wrong');await staff.getByRole('button',{name:'Sign in'}).click();assert.equal(await staff.getByRole('alert').count(),1);
 await staff.locator('[name=username]').fill('qa-staff');await staff.locator('[name=password]').fill(process.env.QA_STAFF_PASSWORD);await staff.getByRole('button',{name:'Sign in'}).click();await staff.getByRole('heading',{name:'Booking requests'}).waitFor();
 assert.equal((await staff.request.get(root+'/staff/')).headers()['cache-control'].includes('no-store'),true);
 assert.equal((await staff.request.get(root+'/staff/logout/')).status(),405);
 await staff.locator('[name=q]').fill('QA Traveller');await staff.getByRole('button',{name:'Filter'}).click();assert.equal(new URL(staff.url()).search,'');await staff.getByRole('link',{name:'Reset'}).click();
 await staff.screenshot({path:'qa-artifacts/staff-dashboard-1440.jpg',type:'jpeg',quality:90,fullPage:true});
 await staff.goto(root+'/staff/new/');await staff.locator('[name=name]').fill('QA Manual Guest');await staff.locator('[name=phone]').fill('+919999999999');await staff.locator('[name=mode]').selectOption('stay');await staff.locator('[name=start]').fill('2099-01-02');await staff.locator('[name=end]').fill('2099-01-04');await staff.getByRole('button',{name:'Save request'}).click();await staff.getByRole('heading',{name:'QA Manual Guest'}).waitFor();const bookingUrl=staff.url();
 await staff.locator('[name=status]').selectOption('confirmed');await staff.getByRole('button',{name:'Save changes'}).click();await staff.getByRole('alert').waitFor();
 await staff.locator('[name=status]').selectOption('confirmed');await staff.locator('[name=checked]').check();await staff.locator('[name=note]').fill('QA agreed');await staff.getByRole('button',{name:'Save changes'}).click();await staff.getByRole('status').waitFor();assert.equal(await staff.locator('.status').innerText(),'Confirmed');
 await staff.screenshot({path:'qa-artifacts/staff-booking-1440.jpg',type:'jpeg',quality:90,fullPage:true});
 await staff.goto(root+'/staff/calendar/?month=2099-01');assert.equal(await staff.locator('[aria-label="2099-01-02"] .confirmed').count(),1);assert.equal(await staff.locator('[aria-label="2099-01-03"] .confirmed').count(),1);assert.equal(await staff.locator('[aria-label="2099-01-04"] .confirmed').count(),0);
 await staff.screenshot({path:'qa-artifacts/staff-calendar-1440.jpg',type:'jpeg',quality:90,fullPage:true});
 await staff.setViewportSize({width:390,height:844});assert.ok(await staff.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));await staff.screenshot({path:'qa-artifacts/staff-calendar-390.jpg',type:'jpeg',quality:90,fullPage:true});
 await staff.goto(bookingUrl);await staff.locator('[name=status]').selectOption('cancelled');await staff.getByRole('button',{name:'Save changes'}).click();await staff.getByRole('status').waitFor();assert.equal(await staff.locator('.status').innerText(),'Cancelled');
 await staff.getByRole('button',{name:'Sign out'}).click();await staff.goto(bookingUrl);assert.match(staff.url(),/\/staff\/login\//);await staff.close();
 }
}finally{await browser.close()}
