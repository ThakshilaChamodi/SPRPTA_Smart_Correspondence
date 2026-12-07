document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('input[type="password"]').forEach((input)=>{
  if(input.closest('.password-wrap')) return;
  const wrap=document.createElement('div');
  wrap.className='password-wrap';
  ['mb-1','mb-2','mb-3','mb-4','mb-5'].forEach((margin)=>{
   if(input.classList.contains(margin)){wrap.classList.add(margin);input.classList.remove(margin);}
  });
  input.parentNode.insertBefore(wrap,input);
  wrap.appendChild(input);
  const toggle=document.createElement('button');
  toggle.type='button';
  toggle.className='password-toggle';
  toggle.setAttribute('aria-label','Show password');
  toggle.setAttribute('title','Show password');
  toggle.setAttribute('aria-pressed','false');
  toggle.innerHTML='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5c5.3 0 9.1 4.5 10.3 6.1a1.5 1.5 0 0 1 0 1.8C21.1 14.5 17.3 19 12 19S2.9 14.5 1.7 12.9a1.5 1.5 0 0 1 0-1.8C2.9 9.5 6.7 5 12 5Zm0 2c-3.8 0-6.8 2.9-8.2 5 1.4 2.1 4.4 5 8.2 5s6.8-2.9 8.2-5C18.8 9.9 15.8 7 12 7Zm0 2.2a2.8 2.8 0 1 1 0 5.6 2.8 2.8 0 0 1 0-5.6Zm0 2a.8.8 0 1 0 0 1.6.8.8 0 0 0 0-1.6Z"/></svg>';
  toggle.addEventListener('click',()=>{
   const isHidden=input.type==='password';
   input.type=isHidden?'text':'password';
   toggle.setAttribute('aria-label',isHidden?'Hide password':'Show password');
   toggle.setAttribute('title',isHidden?'Hide password':'Show password');
   toggle.setAttribute('aria-pressed',isHidden?'true':'false');
   toggle.classList.toggle('active',isHidden);
   input.focus();
  });
  wrap.appendChild(toggle);
 });
 const status=document.getElementById('statusChart');
 if(status && window.Chart){new Chart(status,{type:'doughnut',data:{labels:window.statusLabels||[],datasets:[{data:window.statusData||[],borderWidth:0,backgroundColor:['#1d5689','#4b9ed0','#68b9c9','#e5ad55','#57a58a']}]},options:{cutout:'68%',plugins:{legend:{display:false},tooltip:{titleFont:{size:14,weight:'bold'},bodyFont:{size:14,weight:'bold'}}},maintainAspectRatio:false}});}
 const monthly=document.getElementById('monthlyChart');
 if(monthly && window.Chart){new Chart(monthly,{type:'bar',data:{labels:window.monthLabels||[],datasets:[{label:'Letters',data:window.monthValues||[],backgroundColor:'#347fb2',borderRadius:7,maxBarThickness:34}]},options:{plugins:{legend:{display:false},tooltip:{titleFont:{size:14,weight:'bold'},bodyFont:{size:14,weight:'bold'}}},scales:{y:{beginAtZero:true,ticks:{precision:0,font:{size:13,weight:'bold'}}},x:{grid:{display:false},ticks:{font:{size:13,weight:'bold'}}}}}});}
});