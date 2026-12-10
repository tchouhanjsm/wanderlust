document.querySelectorAll('[data-journey]').forEach(form=>{
 const mode=form.elements.mode, end=form.elements.end, start=form.elements.start;
 function sync(){const stay=['stay','combined'].includes(mode.value), safari=['safari','combined'].includes(mode.value);
 for(const [selector,show] of [['[data-end]',stay],['[data-experience]',safari]]){const label=form.querySelector(selector);label.hidden=!show;label.querySelector('input,select').disabled=!show;}
 end.min=start.value||start.min;end.required=stay&&form.method.toLowerCase()==='post';
 }
 mode.addEventListener('change',sync);start.addEventListener('change',sync);sync();
});

/* Progressive mobile menu: without JS the complete navigation remains visible. */
const navToggle=document.querySelector('.nav-toggle'),nav=document.querySelector('#primary-nav');
if(navToggle&&nav){
 const mobile=matchMedia('(max-width: 650px)');
 function setOpen(open){nav.hidden=!open;navToggle.setAttribute('aria-expanded',String(open));navToggle.querySelector('span').textContent=open?'−':'+';}
 function sync(){navToggle.hidden=!mobile.matches;setOpen(!mobile.matches);}
 navToggle.addEventListener('click',()=>setOpen(nav.hidden));
 document.addEventListener('keydown',event=>{if(event.key==='Escape'&&mobile.matches&&!nav.hidden){setOpen(false);navToggle.focus();}});
 nav.addEventListener('click',event=>{if(mobile.matches&&event.target.closest('a'))setOpen(false);});
 mobile.addEventListener('change',()=>{const wasInside=nav.contains(document.activeElement);sync();if(mobile.matches&&wasInside)navToggle.focus();});
 sync();
}

/* Review and submit state are enhancements; backend validation/nonce remain authoritative. */
const requestForm=document.querySelector('#enquiry');
if(requestForm){
 const review=requestForm.querySelector('[data-request-review]'),submit=requestForm.querySelector('[data-submit-request]'),status=requestForm.querySelector('[data-submit-status]');
 function reviewRequest(){
  const f=requestForm.elements,parts=[f.mode.options[f.mode.selectedIndex]?.text||'Journey'];
  if(['safari','combined'].includes(f.mode.value))parts.push(f.experience.options[f.experience.selectedIndex]?.text||'Help me choose');
  if(f.start.value)parts.push(f.start.value+(['stay','combined'].includes(f.mode.value)&&f.end.value?' to '+f.end.value:''));
  if(f.guests.value)parts.push(f.guests.value+' traveller(s)');
  review.textContent=parts.join(' · ');
 }
 requestForm.addEventListener('input',reviewRequest);requestForm.addEventListener('change',reviewRequest);reviewRequest();
 const error=requestForm.querySelector('[data-error-summary]');if(error)error.focus();
 requestForm.addEventListener('submit',event=>{if(submit.disabled){event.preventDefault();return;}submit.disabled=true;status.hidden=false;});
 window.addEventListener('pageshow',()=>{submit.disabled=false;status.hidden=true;});
}

/* Native dialog enhancement; direct image links still work without JavaScript. */
document.querySelectorAll('[data-photo-gallery]').forEach(gallery=>{
 const dialog=gallery.querySelector('[data-gallery-dialog]');
 if(!dialog||typeof dialog.showModal!=='function')return;
 const links=[...gallery.querySelectorAll('[data-gallery-photo]')],image=dialog.querySelector('[data-gallery-image]'),status=dialog.querySelector('[data-gallery-status]'),prev=dialog.querySelector('[data-gallery-prev]'),next=dialog.querySelector('[data-gallery-next]');
 let index=0,trigger=null;
 function show(i){
  index=(i+links.length)%links.length;
  image.alt=links[index].querySelector('img').alt;image.src=links[index].href;
  status.textContent=(index+1)+' / '+links.length;
 }
 prev.hidden=next.hidden=links.length<2;
 links.forEach((link,i)=>link.addEventListener('click',event=>{
  if(event.button!==0||event.metaKey||event.ctrlKey||event.shiftKey||event.altKey)return;
  event.preventDefault();trigger=link;show(i);dialog.showModal();
 }));
 dialog.querySelector('[data-gallery-close]').addEventListener('click',()=>dialog.close());
 prev.addEventListener('click',()=>show(index-1));next.addEventListener('click',()=>show(index+1));
 dialog.addEventListener('keydown',event=>{
  if(links.length<2)return;
  if(event.key==='ArrowLeft'||event.key==='ArrowRight'){event.preventDefault();show(index+(event.key==='ArrowRight'?1:-1));}
 });
 dialog.addEventListener('close',()=>{image.removeAttribute('src');trigger?.focus();});
});
