import assert from 'node:assert/strict';
import {chromium,firefox} from 'playwright';
const date=days=>{const d=new Date();d.setUTCDate(d.getUTCDate()+days);return d.toISOString().slice(0,10)};
export async function testStabilization(browser,root){
 const page=await browser.newPage({viewport:{width:390,height:844}});
 try{
  await page.goto(root+'/stay/');await page.getByRole('link',{name:'Enquire about a stay'}).click();
  const form=page.locator('#enquiry');await form.locator('[name=start]').fill(date(15));await form.locator('[name=end]').fill(date(19));await form.locator('[name=guests]').fill('3');
  await form.locator('[name=mode]').selectOption('combined');assert.equal(await form.locator('[name=start]').inputValue(),date(15));
  await form.locator('[name=experience]').selectOption('overnight-camel-safari');await form.locator('[name=safari_date]').fill(date(16));await form.locator('[name=stay_position]').selectOption('both');
  await form.locator('[name=name]').fill('QA Combined Journey');await form.locator('[name=email]').fill('qa-combined@example.invalid');
  assert.match(await form.locator('[data-request-review]').innerText(),new RegExp('Safari departure: '+date(16)));
  await page.screenshot({path:'qa-artifacts/stabilization-combined-'+browser.browserType().name()+'-390.png',fullPage:true});
  await form.getByRole('button',{name:'Send booking request'}).click();await page.locator('.receipt').waitFor();const reference=(await page.locator('.reference').innerText()).match(/WL-[A-F0-9]{16}/)?.[0];assert.ok(reference);
  if(process.env.QA_STAFF_PASSWORD){const staff=await browser.newPage();try{await staff.goto(root+'/staff/login/');await staff.locator('[name=username]').fill('qa-staff');await staff.locator('[name=password]').fill(process.env.QA_STAFF_PASSWORD);await staff.getByRole('button',{name:'Sign in'}).click();await staff.goto(root+'/staff/booking/?ref='+reference);assert.match(await staff.locator('main').innerText(),new RegExp(date(16)));assert.match(await staff.locator('main').innerText(),/Before and after the safari/);assert.match(await staff.locator('main').innerText(),/Email: not_configured/);assert.match(await staff.locator('main').innerText(),/WhatsApp: not_configured/);}finally{await staff.close();}}
  await page.goto(root+'/');await page.locator('.commercial-hero').getByRole('link',{name:'Explore safaris'}).click();await page.locator('.study-catalogue article').first().locator('a.textlink').click();await page.getByRole('link',{name:'Enquire about this safari'}).click();
  await page.goBack();await page.getByRole('link',{name:'Add accommodation',exact:true}).click();assert.equal(await page.locator('[name=mode]').inputValue(),'combined');assert.equal(await page.locator('[name=experience]').inputValue(),'sunset-camel-safari');await page.goBack();await page.getByRole('link',{name:'Enquire about this safari'}).click();
  await page.locator('[name=start]').fill(date(20));await page.locator('[name=mode]').selectOption('combined');assert.equal(await page.locator('[name=safari_date]').inputValue(),date(20));assert.equal(await page.locator('[name=start]').inputValue(),'');
  await page.locator('[name=start]').fill(date(18));await page.locator('[name=end]').fill(date(24));await page.locator('[name=safari_date]').fill(date(21));
  await page.locator('[name=mode]').selectOption('stay');assert.equal(await page.locator('[name=start]').inputValue(),date(18));
  await page.locator('[name=mode]').selectOption('safari');assert.equal(await page.locator('[name=start]').inputValue(),date(21));await page.locator('[name=start]').fill(date(20));
  await page.locator('[name=mode]').selectOption('combined');assert.equal(await page.locator('[name=start]').inputValue(),date(18));assert.equal(await page.locator('[name=end]').inputValue(),date(24));assert.equal(await page.locator('[name=safari_date]').inputValue(),date(20));
  await page.locator('[name=mode]').selectOption('safari');assert.equal(await page.locator('[name=start]').inputValue(),date(20));
  await page.locator('[name=name]').fill('QA Safari Journey');await page.locator('[name=email]').fill('qa-safari@example.invalid');await page.getByRole('button',{name:'Send booking request'}).click();await page.locator('.receipt').waitFor();
  await page.goto(root+'/enquiry/?mode=stay');const csrf=await page.locator('[name=csrf]').inputValue(),nonce=await page.locator('[name=nonce]').inputValue();
  await page.context().clearCookies();
  const fields={csrf,nonce,mode:'stay',start:date(22),end:date(22),guests:'2',name:'QA Recovery',email:'qa-recovery@example.invalid'};
  let r=await page.request.post(root+'/enquiry/',{form:fields,maxRedirects:0});assert.equal(r.status(),403);let html=await r.text();assert.match(html,/session expired/);
  fields.csrf=html.match(/name="csrf" value="([a-f0-9]+)"/)[1];fields.nonce=html.match(/name="nonce" value="([a-f0-9]+)"/)[1];
  r=await page.request.post(root+'/enquiry/',{form:fields,maxRedirects:0});assert.equal(r.status(),422);html=await r.text();assert.match(html,/Checkout must be after arrival/);
  fields.end=date(24);r=await page.request.post(root+'/enquiry/',{form:fields,maxRedirects:0});assert.equal(r.status(),303);
  await page.goto(root+'/enquiry/?received=1');await page.locator('.receipt').waitFor();
  await page.goto(root+'/');await page.getByRole('button',{name:'Menu'}).click();await page.locator('#primary-nav').getByRole('link',{name:'Tours',exact:true}).click();
  await page.goto(root+'/tours/cultural-sightseeing/');await page.getByRole('link',{name:'Enquire about this tour'}).click();
  assert.equal(await page.locator('[name=mode]').inputValue(),'tour');assert.match(await page.locator('[name=notes]').inputValue(),/Interested in:/);
  await page.locator('[name=start]').fill(date(25));await page.locator('[name=name]').fill('QA Tour Journey');await page.locator('[name=email]').fill('qa-tour@example.invalid');await page.getByRole('button',{name:'Send booking request'}).click();await page.locator('.receipt').waitFor();
  await page.goto(root+'/');await page.getByRole('link',{name:'Discover rooms',exact:true}).first().click();await page.getByRole('link',{name:'Enquire about a stay'}).click();await page.locator('[name=start]').fill(date(26));await page.locator('[name=end]').fill(date(28));await page.locator('[name=guests]').fill('2');await page.locator('[name=name]').fill('QA Stay Journey');await page.locator('[name=email]').fill('qa-stay@example.invalid');await page.getByRole('button',{name:'Send booking request'}).click();await page.locator('.receipt').waitFor();
  await page.goto(root+'/');const finder=page.locator('.finder');await finder.locator('[name=start]').fill(date(30));await finder.locator('[name=mode]').selectOption('combined');assert.equal(await finder.locator('[name=safari_date]').inputValue(),date(30));assert.equal(await finder.locator('[name=start]').inputValue(),'');await finder.locator('[name=start]').fill(date(29));await finder.locator('[name=end]').fill(date(33));await finder.locator('[name=guests]').fill('4');await finder.locator('button').click();assert.equal(await page.locator('#enquiry [name=safari_date]').inputValue(),date(30));assert.equal(await page.locator('#enquiry [name=start]').inputValue(),date(29));assert.equal(await page.locator('#enquiry [name=end]').inputValue(),date(33));assert.equal(await page.locator('#enquiry [name=guests]').inputValue(),'4');
  console.log('PASS: realistic safari, stay, combined and tour journeys, mobile navigation, mode switch, expired session recovery and corrected submission');
 }catch(error){await page.screenshot({path:'qa-artifacts/stabilization-failure-'+browser.browserType().name()+'.png',fullPage:true});throw error;}finally{await page.close();}
}

const engine=process.argv[2]||'chromium';const root=process.argv[3]||'http://127.0.0.1:4175';
const browser=await (engine==='firefox'?firefox:chromium).launch();
try{await testStabilization(browser,root);}finally{await browser.close();}
