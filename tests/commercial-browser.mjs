import assert from 'node:assert/strict';
export async function testCommercial(browser,root){
 const page=await browser.newPage({viewport:{width:390,height:844}});
 await page.goto(root+'/safaris/');
 const form=page.locator('.decision-form');
 await form.locator('[name=time]').selectOption('night');await form.locator('[name=preference]').selectOption('stars');await form.locator('[name=group]').selectOption('family');
 await form.locator('[name=start]').fill('2099-01-02');await form.locator('[name=guests]').fill('3');
 await form.getByRole('button',{name:'Find my safari'}).click();
 assert.equal(await page.locator('.match-list article').count(),1);
 await page.screenshot({path:'qa-artifacts/commercial-recommendation-390.png',fullPage:true});
 await page.locator('.match-list').getByRole('link',{name:'View Half-day overnight camel safari'}).click();
 await page.getByRole('link',{name:'Add accommodation',exact:true}).click();
 assert.equal(await page.locator('[name=mode]').inputValue(),'combined');
 assert.equal(await page.locator('[name=experience]').inputValue(),'overnight-camel-safari');
 assert.equal(await page.locator('[name=start]').inputValue(),'2099-01-02');
 assert.equal(await page.locator('[name=guests]').inputValue(),'3');
 await page.locator('[name=end]').fill('2099-01-05');
 assert.match(await page.locator('[data-request-review]').innerText(),/2099-01-02 to 2099-01-05/);
 assert.match(await page.locator('[name=notes]').inputValue(),/Family/);
 await page.screenshot({path:'qa-artifacts/commercial-combined-390.png',fullPage:true});
 await page.goto(root+'/packages/');assert.equal(await page.locator('.finder [name=mode]').inputValue(),'combined');
 await page.goto(root+'/stay/');assert.equal(await page.locator('.room-catalogue').count(),1);
 await page.goto(root+'/safaris/?find=1&time=afternoon&preference=stars');assert.equal(await page.locator('.match-list').count(),0);
 await page.goto(root+'/safaris/?find=1&privacy=private');assert.equal(await page.locator('.match-list article').count(),1);assert.match(await page.locator('.match-list').innerText(),/Private camel safari/);
 assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),true);
 await page.close();
 const nojs=await browser.newPage({javaScriptEnabled:false,viewport:{width:390,height:844}});
 await nojs.goto(root+'/safaris/?find=1&time=two-days&preference=longer');assert.equal(await nojs.locator('.match-list article').count(),1);assert.match(await nojs.locator('.match-list').innerText(),/Two-day/);await nojs.close();
}
