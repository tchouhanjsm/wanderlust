import assert from 'node:assert/strict';
import {execFileSync} from 'node:child_process';
const markup=execFileSync('php',['-r',`require "app/bootstrap.php";$photos=[];foreach(["One","Two"] as $i=>$label){$url="/__qa-image-".$i.".svg";$photos[]=["alt"=>"Test ".$label,"src"=>$url,"width"=>480,"height"=>320,"variants"=>[480=>["url"=>$url,"height"=>320]]];}renderPhotoGallery($photos,"Private QA gallery");`],{encoding:'utf8'});
const html='<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Private gallery test</title>'+['base','marketing','booking','responsive','editorial'].map(n=>'<link rel="stylesheet" href="/assets/css/'+n+'.css">').join('')+'<script src="/assets/js/site.js" defer></script></head><body><main><h1>Private gallery test</h1>'+markup+'</main></body></html>';
async function fixture(page,root){
 await page.route(root+'/__qa-gallery__',route=>route.fulfill({contentType:'text/html',body:html}));
 await page.route(root+'/__qa-image-*.svg',route=>route.fulfill({contentType:'image/svg+xml',body:'<svg xmlns="http://www.w3.org/2000/svg" width="480" height="320"><rect width="480" height="320" fill="#e5d9c5"/></svg>'}));
 await page.goto(root+'/__qa-gallery__');
}
export async function testGallery(browser,root){
 const page=await browser.newPage({viewport:{width:390,height:844}});
 await fixture(page,root);const links=page.locator('[data-gallery-photo]'),dialog=page.getByRole('dialog');
 await links.first().click();assert.equal(await dialog.isVisible(),true);
 assert.equal(await dialog.locator('img').getAttribute('alt'),'Test One');assert.equal(await dialog.locator('[data-gallery-status]').innerText(),'1 / 2');
 await dialog.getByRole('button',{name:'Next'}).click();assert.equal(await dialog.locator('img').getAttribute('alt'),'Test Two');
 await page.keyboard.press('ArrowLeft');assert.equal(await dialog.locator('img').getAttribute('alt'),'Test One');
 await page.keyboard.press('Escape');await dialog.waitFor({state:'hidden'});assert.equal(await links.first().evaluate(el=>el===document.activeElement),true);
 await links.last().click();await dialog.getByRole('button',{name:'Close'}).click();await dialog.waitFor({state:'hidden'});await page.close();
 const nojs=await browser.newPage({javaScriptEnabled:false});await fixture(nojs,root);
 await nojs.locator('[data-gallery-photo]').first().click();assert.equal(nojs.url(),root+'/__qa-image-0.svg');await nojs.close();
 console.log('PASS: gallery dialog, keyboard, focus restoration and direct-image fallback');
}
