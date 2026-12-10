import {contact,products} from './content.mjs';
export function validate(input,today){
 const errors={};
 if(!['safari','stay','combined'].includes(input.mode)) errors.mode='Choose a journey type.';
 const validDate=s=>typeof s==='string'&&/^\d{4}-\d{2}-\d{2}$/.test(s)&&Number.isFinite(Date.parse(s+'T00:00:00Z'))&&new Date(s+'T00:00:00Z').toISOString().slice(0,10)===s;
 if(!validDate(input.start)||input.start<today) errors.start='Choose today or a future date.';
 if(input.mode!=='safari'&&(!validDate(input.end)||input.end<=input.start)) errors.end='Choose a checkout date after arrival.';
 if(!/^\d+$/.test(String(input.guests))||Number(input.guests)<1||Number(input.guests)>30) errors.guests='Enter 1 to 30 guests.';
 if(input.mode!=='stay'&&!['flexible','private',...products.map(p=>p.slug)].includes(input.experience)) errors.experience='Choose an experience.';
 return errors;
}
export function compose(input){
 const product=products.find(p=>p.slug===input.experience);
 const subject='Wanderlust '+input.mode+' enquiry';
 const message=['Namaste Wanderlust,','','I would like to enquire about '+input.mode+'.','Arrival / departure date: '+input.start,...(input.mode==='safari'?[]:['Checkout: '+input.end]),'Guests: '+input.guests,...(input.mode==='stay'?[]:['Experience: '+(product?.title??(input.experience==='private'?'Private safari':'Flexible'))]),'','Please confirm availability, rates and booking terms.','Thank you.'].join('\n');
 return {message,href:'mailto:'+contact+'?subject='+encodeURIComponent(subject)+'&body='+encodeURIComponent(message)};
}
if(typeof document!=='undefined'){
 const form=document.querySelector('#enquiry');
 if(form){
  const mode=form.elements.mode, start=form.elements.start,end=form.elements.end,experience=form.elements.experience;
  const params=new URLSearchParams(location.search);
  if(['safari','stay','combined'].includes(params.get('mode')))mode.value=params.get('mode');
  if([...experience.options].some(o=>o.value===params.get('experience')))experience.value=params.get('experience');
  const today=()=>{const d=new Date();return [d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-')};
  const result=document.querySelector('#draft'),status=document.querySelector('#status');
  function sync(){const stay=mode.value!=='safari',safari=mode.value!=='stay';end.closest('label').hidden=!stay;end.disabled=!stay;end.required=stay;experience.closest('label').hidden=!safari;experience.disabled=!safari;start.min=today();end.min=start.value||today();result.hidden=true;status.textContent='';}
  mode.addEventListener('change',sync);start.addEventListener('change',sync);form.addEventListener('input',()=>{result.hidden=true;status.textContent=''});sync();
  form.addEventListener('submit',e=>{e.preventDefault();const data=Object.fromEntries(new FormData(form));const errors=validate(data,today());if(Object.keys(errors).length){status.textContent=Object.values(errors).join(' ');return;}const draft=compose(data);document.querySelector('#message').value=draft.message;document.querySelector('#mail').href=draft.href;result.hidden=false;status.textContent='Your enquiry draft is ready. It has not been sent.';document.querySelector('#mail').focus();});
  document.querySelector('#copy').addEventListener('click',async()=>{try{await navigator.clipboard.writeText(document.querySelector('#message').value);status.textContent='Draft copied.';}catch{document.querySelector('#message').select();status.textContent='Select and copy the draft manually.';}});
 }
}
