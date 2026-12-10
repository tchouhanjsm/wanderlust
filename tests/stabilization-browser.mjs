import assert from 'node:assert/strict';
const date=days=>{const d=new Date();d.setUTCDate(d.getUTCDate()+days);return d.toISOString().slice(0,10)};
export async function testStabilization(browser,root){
 const page=await browser.newPage({viewport:{width:390,height:844}});
 try{
  await page.goto(root+'/stay/');await page.getByRole('link',{name:'Ask about rooms'}).click();
  const form=page.locator('#enquiry');await form.locator('[name=start]').fill(date(15));await form.locator('[name=end]').fill(date(19));await form.locator('[name=guests]').fill('3');
  await form.locator('[name=mode]').selectOption('combined');assert.equal(await form.locator('[name=start]').inputValue(),date(15));
  await form.locator('[name=experience]').selectOption('overnight-camel-safari');await form.locator('[name=safari_date]').fill(date(16));await form.locator('[name=stay_position]').selectOption('both');
  await form.locator('[name=name]').fill('QA Combined Journey');await form.locator('[name=email]').fill('qa-combined@example.invalid');
  assert.match(await form.locator('[data-request-review]').innerText(),new RegExp('Safari departure: '+date(16)));
  await page.screenshot({path:'qa-artifacts/stabilization-combined-390.png',fullPage:true});
  await form.getByRole('button',{name:'Send booking request'}).click();await page.locator('.receipt').waitFor();assert.match(await page.locator('.reference').innerText(),/WL-[A-F0-9]{16}/);
  await page.goto(root+'/');await page.locator('.commercial-hero').getByRole('link',{name:'Explore safaris'}).click();await page.locator('.study-catalogue article').first().locator('a.textlink').click();await page.getByRole('link',{name:'Enquire about this safari'}).click();
  await page.locator('[name=start]').fill(date(20));await page.locator('[name=mode]').selectOption('combined');assert.equal(await page.locator('[name=safari_date]').inputValue(),date(20));assert.equal(await page.locator('[name=start]').inputValue(),'');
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
  console.log('PASS: realistic safari and combined journeys, mode switch, expired session recovery and corrected submission');
 }catch(error){await page.screenshot({path:'qa-artifacts/stabilization-failure.png',fullPage:true});throw error;}finally{await page.close();}
}
