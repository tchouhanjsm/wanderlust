document.querySelectorAll('[data-journey]').forEach(form=>{
 const f=form.elements,mode=f.mode,end=f.end,start=f.start;let previous=mode.value;let stayStart=['stay','combined'].includes(previous)?start.value:'',departure=['safari','tour'].includes(previous)?start.value:'';
 function sync(){
  const stay=['stay','combined'].includes(mode.value),safari=['safari','combined'].includes(mode.value),combined=mode.value==='combined';
  if(previous!==mode.value){
   const wasStay=['stay','combined'].includes(previous);
   if(wasStay)stayStart=start.value;else departure=start.value;
   if(f.safari_date&&previous==='safari'&&combined)f.safari_date.value=departure;
   if(f.safari_date&&previous==='combined'&&mode.value==='safari')departure=f.safari_date.value;
   if(wasStay!==stay)start.value=stay?stayStart:departure;
  }
  previous=mode.value;
  for(const [selector,show] of [['[data-end]',stay],['[data-experience]',safari],['[data-combined]',combined]]){
   const field=form.querySelector(selector);if(!field)continue;field.hidden=!show;field.querySelectorAll('input,select').forEach(input=>input.disabled=!show);
  }
  const startLabel=form.querySelector('[data-start-label]'),endLabel=form.querySelector('[data-end-label]');
  if(startLabel)startLabel.textContent=stay?(combined?'First accommodation arrival':'Arrival date'):'Departure date';
  if(endLabel)endLabel.textContent=combined?'Final accommodation checkout':'Checkout date';
  let next=start.min;
  if(/^\d{4}-\d{2}-\d{2}$/.test(start.value)){const date=new Date(start.value+'T00:00:00Z');if(!Number.isNaN(date.getTime())){date.setUTCDate(date.getUTCDate()+1);next=date.toISOString().slice(0,10);}}
  end.min=next;end.required=stay&&form.method.toLowerCase()==='post';
 }
 mode.addEventListener('change',sync);start.addEventListener('input',sync);sync();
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
  if(f.start.value)parts.push((['stay','combined'].includes(f.mode.value)?'Stay: ':'Departure: ')+f.start.value+(['stay','combined'].includes(f.mode.value)&&f.end.value?' to '+f.end.value:''));
  if(f.mode.value==='combined'){if(f.safari_date.value)parts.push('Safari departure: '+f.safari_date.value);parts.push(f.stay_position.options[f.stay_position.selectedIndex].text);}
  if(f.guests.value)parts.push(f.guests.value+' traveller(s)');
  review.textContent=parts.join(' · ');
  const wa=document.querySelector('[data-public-whatsapp]');if(wa){const url=new URL(wa.href);url.searchParams.set('text','Namaste Wanderlust, I would like to enquire about: '+parts.join(' · ')+'. Please confirm availability, rates and terms.');wa.href=url.href;}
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
