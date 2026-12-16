'use strict';
for(const form of document.querySelectorAll('form[data-confirm]'))form.addEventListener('submit',e=>{if(!confirm(form.dataset.confirm))e.preventDefault()});
function filter(table){const t=document.getElementById(table);if(!t)return;const q=(document.querySelector(`[data-search="${table}"]`)?.value||'').trim().toLocaleLowerCase('hu');const year=document.querySelector(`[data-filter="${table}"]`)?.value||'';for(const row of t.querySelectorAll('tbody tr'))row.hidden=!(row.textContent.toLocaleLowerCase('hu').includes(q)&&(!year||row.dataset.year===year));}
for(const input of document.querySelectorAll('[data-search],[data-filter]'))input.addEventListener('input',()=>filter(input.dataset.search||input.dataset.filter));
