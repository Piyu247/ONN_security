const $ = s => document.querySelector(s);
const motion = matchMedia('(prefers-reduced-motion: reduce)');
const menu = $('.menu'), nav = $('nav');
const paths = new Set(['/', '/index.html', '/services.html', '/industries.html', '/careers.html', '/recruitment.html', '/about.html', '/contact.html', '/products.html', '/policies.html']);
function closeMenu() { document.querySelectorAll('.services-menu').forEach(d=>d.open=false); nav.classList.remove('open'); menu.setAttribute('aria-expanded', 'false'); menu.setAttribute('aria-label', 'Open navigation'); menu.textContent = '☰'; }
menu.addEventListener('click', () => { const open = nav.classList.toggle('open'); menu.setAttribute('aria-expanded', String(open)); menu.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation'); menu.textContent = open ? '×' : '☰'; });
document.addEventListener('keydown', e => { if(e.key === 'Escape' && nav.classList.contains('open')) { closeMenu(); menu.focus(); } });
let revealObserver, pageCleanup = () => {};
const roleData = [
 {name:'Security Officer', description:'Support access-point duties, visitor movement and site observation.', duties:['Follow the agreed visitor and entry procedures.','Record observations and communicate concerns.','Contribute to clear shift handovers.']},
 {name:'Security Supervisor', description:'Coordinate daily duties and support communication across the site team.', duties:['Coordinate duties and briefings.','Support records and handovers.','Raise operational concerns through agreed channels.']},
 {name:'Facility Support Associate', description:'Support housekeeping and day-to-day site requirements.', duties:['Carry out assigned housekeeping or support tasks.','Follow site instructions and use equipment responsibly.','Report maintenance or service issues.']}
];
function initialisePage() {
 pageCleanup(); revealObserver?.disconnect();
 const params = new URLSearchParams(location.search);
 document.querySelectorAll('header a').forEach(a => { const p = new URL(a.href).pathname; if(p === location.pathname || (p === '/' && location.pathname === '/index.html')) a.setAttribute('aria-current','page'); else a.removeAttribute('aria-current'); });
 document.querySelectorAll('.solution-list details').forEach(d => d.addEventListener('toggle', () => { if(d.open) document.querySelectorAll('.solution-list details').forEach(o => {if(o !== d)o.open=false;}); }));
 document.querySelectorAll('[data-enquire]').forEach(b => b.addEventListener('click', () => go(new URL('/contact.html?topic='+encodeURIComponent(b.dataset.enquire),location.origin))));
 if($('#interest')) {
  const choices=['Security personnel','Electronic security','Manpower and facility support','Personal and event security'];
  const topic=params.get('topic') || (params.has('service') ? choices[Number(params.get('service'))] : 'General enquiry');
  if(topic && Array.from($('#interest').options).some(o=>o.value===topic)) $('#interest').value=topic;
  const industries=['Corporate and commercial','Industrial and logistics','Residential communities','Retail and hospitality','Education and institutions','Events and gatherings'];
  if(params.has('industry') && industries[Number(params.get('industry'))]) $('#message').value='I would like to discuss '+industries[Number(params.get('industry'))].toLowerCase()+' requirements.';
 }
 $('#enquiry')?.addEventListener('submit',e=>{e.preventDefault();$('#form-status').textContent='Preview complete. No enquiry was sent or stored. Please use the direct contact links to reach ONN.';});
 const video=$('#hero-video');
 if(video){
  const apply=()=>{video.muted=true;video.loop=true;if(motion.matches){video.autoplay=false;video.pause();}else{video.autoplay=true;video.play().catch(()=>{});}};
  motion.addEventListener('change',apply);apply();
  pageCleanup=()=>{video.pause();motion.removeEventListener('change',apply);};
 }else pageCleanup=()=>{};
 $('#job-filter')?.addEventListener('change',e=>{let count=0;document.querySelectorAll('.job-row').forEach(j=>{j.hidden=e.target.value!=='all'&&j.dataset.team!==e.target.value;if(!j.hidden)count++;});if($('#job-count'))$('#job-count').textContent=count+' sample '+(count===1?'role':'roles');});
 if($('#application')) {
  let i=Number(params.get('role'));if(!Number.isInteger(i)||i<0||i>2)i=0;
  $('#role-heading').textContent=roleData[i].name;$('#role-description').textContent=roleData[i].description;
  roleData[i].duties.forEach(text=>{const li=document.createElement('li');li.textContent=text;$('#role-duties').append(li);});
  const cv=$('#cv');
  const step=n=>document.querySelectorAll('.progress-steps li').forEach((li,j)=>{li.classList.toggle('complete',j<n);if(j===n)li.setAttribute('aria-current','step');else li.removeAttribute('aria-current');});
  function checkFile(){const f=cv.files[0];const ok=!f||(f.size<=5*1024*1024&&/\.(pdf|doc|docx)$/i.test(f.name));cv.setCustomValidity(ok?'':'Select a PDF, DOC or DOCX file up to 5 MB.');$('#file-error').textContent=ok?'':'Select a PDF, DOC or DOCX file up to 5 MB.';return ok;}
  cv.addEventListener('change',checkFile);
  $('#application').addEventListener('submit',e=>{
   e.preventDefault();if(!checkFile())return;
   const fields=[['Role',roleData[i].name],['Name',$('#full-name').value],['Email',$('#app-email').value],['Phone',$('#phone').value],['City',$('#city').value],['Experience',$('#experience').value],['CV',cv.files[0]?.name||'Not selected']];
   $('#review-fields').replaceChildren();fields.forEach(([k,v])=>{const dt=document.createElement('dt'),dd=document.createElement('dd');dt.textContent=k;dd.textContent=v;$('#review-fields').append(dt,dd);});
   $('#application').hidden=true;$('#application-review').hidden=false;step(1);$('#confirm-application').focus();
  });
  $('#edit-application').addEventListener('click',()=>{$('#application-review').hidden=true;$('#application').hidden=false;step(0);$('#full-name').focus();});
  $('#confirm-application').addEventListener('click',()=>{$('#application-review').hidden=true;$('#application-complete').hidden=false;step(2);$('#application').reset();$('#review-fields').replaceChildren();$('#application-complete').focus();});
 }
 if('IntersectionObserver' in window && !motion.matches) {
  revealObserver=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.remove('reveal-pending');revealObserver.unobserve(e.target);}}),{threshold:0.08});
  document.querySelectorAll('.reveal').forEach(el=>{if(el.getBoundingClientRect().top>innerHeight){el.classList.add('reveal-pending');revealObserver.observe(el);}});
 }
}
// Progressively enhanced navigation. Every URL remains an independently usable HTML page.
let routeSequence=0, controller, activeAnimation, navigating=false;
const main=$('main');
const routeFeedback=document.createElement('div');
routeFeedback.className='route-feedback';
routeFeedback.setAttribute('role','status');
routeFeedback.setAttribute('aria-live','polite');
routeFeedback.innerHTML='<span class="security-grid" aria-hidden="true"></span><span class="security-scan" aria-hidden="true"></span><span class="security-mark" aria-hidden="true"><svg viewBox="0 0 80 90" fill="none"><path class="shield-outline" d="M40 5 70 17v27c0 18-14 31-30 40C24 75 10 62 10 44V17Z"/><path class="shield-check" d="m25 43 10 10 22-24"/></svg></span><span class="route-message sr-only"></span>';
document.body.append(routeFeedback);
function loadingState(state,message='') {
 document.body.classList.toggle('route-pending',state);
 if(state)routeFeedback.style.top=Math.max(0,document.querySelector('header').getBoundingClientRect().bottom)+'px';
 routeFeedback.querySelector('.route-message').textContent=message;
}

if('scrollRestoration' in history)history.scrollRestoration='manual';
history.replaceState({...history.state,onn:true,scroll:scrollY},'');
let scrollTimer;
window.addEventListener('scroll',()=>{clearTimeout(scrollTimer);scrollTimer=setTimeout(()=>{if(!navigating)history.replaceState({...history.state,onn:true,scroll:scrollY},'');},100);},{passive:true});
function animatePage(frames,duration) { if(motion.matches || !main.animate)return Promise.resolve(); activeAnimation=main.animate(frames,{duration,easing:'cubic-bezier(.22,.61,.36,1)',fill:'both'});return activeAnimation.finished.catch(()=>{}); }
async function go(url,{pop=false,state=null}={}) {
 const sequence=++routeSequence;controller?.abort();activeAnimation?.cancel();controller=new AbortController();
 const requestController=controller;
 if(!pop)history.replaceState({...history.state,onn:true,scroll:scrollY},'');
 navigating=true;main.setAttribute('aria-busy','true');document.body.classList.add('route-loading');
 closeMenu(); loadingState(true,'Loading page');
 const loadingTimer=setTimeout(()=>{if(sequence===routeSequence)loadingState(true,'Loading page');},180);
 const slowTimer=setTimeout(()=>{if(sequence===routeSequence)loadingState(true,'Loading page');},3000);
 // Fetch during the exit; the security scan remains active while the response is pending.
 const exit=animatePage([{opacity:1,transform:'translateY(0)'},{opacity:.12,transform:'translateY(-10px)'}],190);
 const timeout=setTimeout(()=>requestController.abort(),8000);
 try {
  const response=await fetch(url.href,{signal:requestController.signal,headers:{Accept:'text/html'}});
  if(!response.ok)throw new Error('Navigation unavailable');
  const doc=new DOMParser().parseFromString(await response.text(),'text/html'), next=doc.querySelector('main');
  if(!next)throw new Error('Missing page');
  if(sequence!==routeSequence)return;
  closeMenu();
  await exit;
  clearTimeout(loadingTimer);clearTimeout(slowTimer);loadingState(false);
  if(sequence!==routeSequence)return;
  pageCleanup();
  if(!pop)history.pushState({onn:true,scroll:0},'',url.href);
  main.replaceChildren(...Array.from(next.childNodes));document.title=doc.title;
  $('meta[name="description"]').content=doc.querySelector('meta[name="description"]').content;
  initialisePage();
  const title=main.querySelector('h1');title?.setAttribute('tabindex','-1');title?.focus({preventScroll:true});
  const target=url.hash?document.getElementById(decodeURIComponent(url.hash.slice(1))):null;
  window.scrollTo({top:pop?(state?.scroll||0):target?target.getBoundingClientRect().top+scrollY-110:0,behavior:'instant'});
  activeAnimation?.cancel();
  await animatePage([{opacity:0,transform:'translateY(18px)'},{opacity:1,transform:'translateY(0)'}],280);
  if(sequence===routeSequence)activeAnimation?.cancel();
 } catch(error) {
  if(sequence===routeSequence)location.assign(url.href);
 } finally {
  clearTimeout(timeout);clearTimeout(loadingTimer);clearTimeout(slowTimer);
  if(sequence===routeSequence){loadingState(false);navigating=false;main.removeAttribute('aria-busy');document.body.classList.remove('route-loading');}
 }
}
document.addEventListener('click',e=>{
 const a=e.target.closest('a[href]');
 if(!a||e.defaultPrevented||e.button!==0||e.metaKey||e.ctrlKey||e.altKey||e.shiftKey||a.target||a.hasAttribute('download'))return;
 const url=new URL(a.href,location.href);
 if(url.origin!==location.origin||!paths.has(url.pathname))return;
 if(url.pathname==='/industries.html'){url.pathname='/services.html';url.hash='environments';}
 if(url.pathname===location.pathname&&url.search===location.search&&url.hash)closeMenu();
 if(url.pathname===location.pathname&&url.search===location.search&&url.hash)return;
 e.preventDefault();
 if(url.href===location.href){closeMenu();return;}
 go(url);
});
window.addEventListener('popstate',e=>{if(paths.has(location.pathname))go(new URL(location.href),{pop:true,state:e.state});});
window.addEventListener('pageshow',()=>{activeAnimation?.cancel();loadingState(false);main.removeAttribute('aria-busy');document.body.classList.remove('route-loading');});
initialisePage();

document.addEventListener('click',e=>{if(!e.target.closest('.services-menu'))document.querySelectorAll('.services-menu').forEach(d=>d.open=false);});
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.services-menu').forEach(d=>d.open=false);});

// Category buttons expose one focused service panel at a time.
document.querySelectorAll('[data-service-panel]').forEach(button=>button.addEventListener('click',()=>{
 document.querySelectorAll('[data-service-panel]').forEach(b=>b.setAttribute('aria-expanded',String(b===button)));
 document.querySelectorAll('.mega-panel').forEach(p=>p.hidden=p.id!=='mega-'+button.dataset.servicePanel);
}));
