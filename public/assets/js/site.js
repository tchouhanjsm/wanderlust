document.querySelectorAll('[data-journey]').forEach(form=>{
 const mode=form.elements.mode, end=form.elements.end, start=form.elements.start;
 function sync(){const stay=['stay','combined'].includes(mode.value), safari=['safari','combined'].includes(mode.value);
 for(const [selector,show] of [['[data-end]',stay],['[data-experience]',safari]]){const label=form.querySelector(selector);label.hidden=!show;label.querySelector('input,select').disabled=!show;}
 end.min=start.value||start.min;end.required=stay&&form.method.toLowerCase()==='post';
 }
 mode.addEventListener('change',sync);start.addEventListener('change',sync);sync();
});
const copy=document.querySelector('#copy');if(copy)copy.addEventListener('click',async()=>{const message=document.querySelector('#message'),status=document.querySelector('#copy-status');try{await navigator.clipboard.writeText(message.value);status.textContent='Draft copied.'}catch{message.select();status.textContent='Select and copy the message manually.'}});
