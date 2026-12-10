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
