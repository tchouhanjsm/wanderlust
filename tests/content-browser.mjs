import assert from 'node:assert/strict';
import {cp,mkdtemp,mkdir,readFile,writeFile,rm} from 'node:fs/promises';
import {tmpdir} from 'node:os';
import {join} from 'node:path';
import {spawn} from 'node:child_process';
import {once} from 'node:events';
import {chromium} from 'playwright';
import {createRequire} from 'node:module';
const axe=createRequire(import.meta.url).resolve('axe-core/axe.min.js');
// Private synthetic content exercises the real routing, template and image paths.
// Never add fixture assets or entries to the source tree or release archive.
const tmp=await mkdtemp(join(tmpdir(),'wl-content-qa-'));
const root='http://127.0.0.1:4177';
let server,browser;
try{
 for(const dir of ['app','views','public','bin'])await cp(dir,join(tmp,dir),{recursive:true});
 const rooms=join(tmp,'app/Content/rooms.php');
 const roomCode=await readFile(rooms,'utf8');
 assert.match(roomCode,/function roomEntries\(\)/);
 await writeFile(rooms,roomCode.replace('function roomEntries()','function originalRoomEntries()')+`
function roomEntries(): array {
 $base=['approved'=>true,'name'=>'Private QA room','description'=>'Synthetic test content only.','occupancy'=>2,'beds'=>'Fixture bed','bathroom'=>'Fixture bathroom','amenities'=>['Fixture amenity'],'check_in'=>'Fixture arrival','check_out'=>'Fixture checkout','policies'=>'Fixture policy'];
 return ['private-qa'=>$base,'private-qa-two'=>array_replace($base,['name'=>'Second QA room']),'private-draft'=>array_replace($base,['approved'=>false])];
}
`);
 const images=join(tmp,'public/assets/images/qa-only');await mkdir(images,{recursive:true});
 const jpeg=Buffer.from('/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAoHBwgHBgoICAgLCgoLDhgQDg0NDh0VFhEYIx8lJCIfIiEmKzcvJik0KSEiMEExNDk7Pj4+JS5ESUM8SDc9Pjv/2wBDAQoLCw4NDhwQEBw7KCIoOzs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozs7Ozv/wAARCABkAKADASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAf/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFgEBAQEAAAAAAAAAAAAAAAAAAAME/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAwDAQACEQMRAD8ApADKsAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA//9k=','base64');
 for(const name of ['hero','one','two'])await writeFile(join(images,name+'.jpg'),jpeg);
 const photos=join(tmp,'app/Content/photography.php');
 const photoCode=await readFile(photos,'utf8');assert.match(photoCode,/function approvedPhotography\(\)/);
 await writeFile(photos,photoCode.replace('function approvedPhotography()','function originalApprovedPhotography()')+`
function approvedPhotography(): array {
 $out=[];foreach(['home/hero'=>'hero','rooms/private-qa/hero'=>'hero','rooms/private-qa/01'=>'one','rooms/private-qa/02'=>'two','rooms/private-qa/03'=>'two'] as $slot=>$file)$out[$slot]=['alt'=>'Synthetic QA '.$file,'variants'=>[160=>'qa-only/'.$file.'.jpg']];return $out;
}
`);
 const data=join(tmp,'private-data');await mkdir(data,{mode:0o700});
 const env={...process.env,WANDERLUST_DATA_DIR:data,WANDERLUST_ENABLE_INDEXING:'0',WANDERLUST_CANONICAL_ORIGIN:'',WANDERLUST_MAIL_FROM:'',WA_ACCESS_TOKEN:'',WA_PUBLIC_CHAT_NUMBER:''};
 server=spawn('php',['-S','127.0.0.1:4177','-t','public','public/router.php'],{cwd:tmp,env,stdio:'ignore'});
 let ready=false;for(let i=0;i<40;i++){try{ready=(await fetch(root+'/')).ok;if(ready)break;}catch{}await new Promise(r=>setTimeout(r,250));}assert.ok(ready,'Private content server started');
 browser=await chromium.launch();
 for(const width of [360,390,768,1024,1440,1920]){
  const page=await browser.newPage({viewport:{width,height:900},bypassCSP:true});
  try{
   await page.goto(root+'/stay/');assert.equal(await page.locator('.room-card').count(),2);assert.equal(await page.locator('a[href="/stay/private-draft/"]').count(),0);
   await page.getByRole('link',{name:'Discover Private QA room',exact:true}).click();assert.equal(await page.locator('h1').innerText(),'Private QA room');
   assert.equal(await page.locator('[data-gallery-photo]').count(),2,'Duplicate photo URLs removed');assert.equal(await page.locator('.room-hero img').getAttribute('loading'),'eager');
   for(const img of await page.locator('img:not([data-gallery-image])').all()){await img.scrollIntoViewIfNeeded();await img.evaluate(i=>i.decode());}
   assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'Room page fits '+width);
   await page.evaluate(()=>scrollTo(0,0));await page.screenshot({path:'qa-artifacts/private-room-fixture-'+width+'.png',fullPage:true});
   if([390,1440].includes(width)){
    await page.addScriptTag({path:axe});const audit=await page.evaluate(async()=>window.axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21a','wcag21aa']}}));assert.deepEqual(audit.violations.map(v=>v.id),[],'Room fixture accessibility '+width);
    await page.locator('[data-gallery-photo]').first().click();await page.locator('[data-gallery-image]').evaluate(i=>i.decode());await page.keyboard.press('Escape');await page.locator('dialog').waitFor({state:'hidden'});
   }
   await page.getByRole('link',{name:'Add a safari',exact:true}).click();assert.equal(await page.locator('[name=mode]').inputValue(),'combined');assert.equal(await page.locator('[name=notes]').inputValue(),'Room preference: Private QA room');
   assert.equal(await page.locator('[name=name]').inputValue(),'');
   assert.equal((await page.goto(root+'/stay/private-draft/')).status(),404);
   await page.goto(root+'/');assert.equal(await page.locator('.panorama-visual img').count(),1);assert.equal(await page.locator('.panorama-art').count(),0);
   await page.locator('.panorama-visual img').evaluate(i=>i.decode());
   await page.goto(root+'/enquiry/?mode=stay&name=Untrusted&email=untrusted%40example.invalid&phone=123456789');assert.equal(await page.locator('[name=name]').inputValue(),'');assert.equal(await page.locator('[name=email]').inputValue(),'');assert.equal(await page.locator('[name=phone]').inputValue(),'');
  }finally{await page.close();}
 }
 const nojs=await browser.newPage({javaScriptEnabled:false,viewport:{width:390,height:844}});
 try{await nojs.goto(root+'/stay/private-qa/');await nojs.locator('[data-gallery-photo]').first().click();assert.equal(new URL(nojs.url()).pathname,'/assets/images/qa-only/one.jpg');}finally{await nojs.close();}
 console.log('PASS: private approved-room routes, actual JPEG decoding, gallery, draft exclusion, six viewports, accessibility and enquiry context');
}finally{
 if(browser)await browser.close();
 if(server&&server.exitCode===null){server.kill();await once(server,'exit');}
 await rm(tmp,{recursive:true,force:true});
}
