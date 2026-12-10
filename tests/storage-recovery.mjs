import assert from 'node:assert/strict';
import {chromium} from 'playwright';
const root=process.argv[2],browser=await chromium.launch();
try{
 const page=await browser.newPage({viewport:{width:390,height:844}});
 await page.goto(root+'/enquiry/?mode=safari');const csrf=await page.locator('[name=csrf]').inputValue(),nonce=await page.locator('[name=nonce]').inputValue();
 const d=new Date();d.setUTCDate(d.getUTCDate()+14);const start=d.toISOString().slice(0,10);
 const form={csrf,nonce,mode:'safari',experience:'sunset-camel-safari',start,guests:'2',name:'QA Storage Failure',email:'storage@example.invalid'};
 const response=await page.request.post(root+'/enquiry/',{form,maxRedirects:0});
 assert.equal(response.status(),503);const body=await response.text();assert.match(body,/We could not save your request/);assert.match(body,/QA Storage Failure/);assert.match(body,new RegExp(start));assert.doesNotMatch(body,/Request received/);
 console.log('PASS: unsafe persistent storage fails closed, no false receipt, form details preserved');
}finally{await browser.close();}
