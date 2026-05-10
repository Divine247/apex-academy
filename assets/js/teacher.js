// Teacher UI JS: sidebar toggle, search/filter, modals, toasts, simple helpers
document.addEventListener('DOMContentLoaded', function(){
  // Sidebar toggle for small screens
  document.querySelectorAll('[data-toggle="sidebar"]').forEach(btn=>{
    btn.addEventListener('click', ()=>{ document.body.classList.toggle('sidebar-open'); });
  });

  // Sidebar minimize (uses same button id as admin)
  const miniBtn = document.getElementById('sidebar-minimize');
  if (miniBtn){
    if (localStorage.getItem('sidebar-mini') === '1') document.body.classList.add('sidebar-mini');
    function updateMiniBtn(){
      const isMini = document.body.classList.contains('sidebar-mini');
      miniBtn.title = isMini ? 'Expand sidebar' : 'Collapse sidebar';
      miniBtn.innerHTML = isMini ? '<i class="fa fa-angle-double-right"></i>' : '<i class="fa fa-angle-double-left"></i>';
    }
    updateMiniBtn();
    miniBtn.addEventListener('click', ()=>{
      document.body.classList.toggle('sidebar-mini');
      const isMini = document.body.classList.contains('sidebar-mini');
      localStorage.setItem('sidebar-mini', isMini ? '1' : '0');
      updateMiniBtn();
    });
  }

  // Simple table search/filter utility: add data-search-target attribute with selector
  document.querySelectorAll('[data-search-target]').forEach(input=>{
    const selector = input.getAttribute('data-search-target');
    input.addEventListener('input', ()=>{
      const q = input.value.toLowerCase();
      document.querySelectorAll(selector).forEach(row=>{
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  });

  // Toast helper
  function showToast(message, type='info'){
    const wrapper = document.getElementById('toastContainer');
    if (!wrapper) return;
    const toastEl = document.createElement('div');
    toastEl.className = 'toast align-items-center text-bg-'+(type==='error'?'danger':(type==='success'?'success':'secondary'))+' border-0';
    toastEl.setAttribute('role','alert'); toastEl.setAttribute('aria-live','assertive'); toastEl.setAttribute('aria-atomic','true');
    toastEl.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>`;
    wrapper.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, {delay:4000});
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', ()=>{ toastEl.remove(); });
  }
  // Expose for inline scripts
  window.teacherUI = { showToast };

  // Enable client-side simple form validation for forms with data-validate
  document.querySelectorAll('form[data-validate]').forEach(form=>{
    form.addEventListener('submit', function(e){
      const required = this.querySelectorAll('[required]');
      for (let el of required){ if (!el.value.trim()){ el.classList.add('is-invalid'); el.focus(); e.preventDefault(); return; } }
    });
    form.querySelectorAll('[required]').forEach(el=>{ el.addEventListener('input', ()=>el.classList.remove('is-invalid')); });
  });

  // Simple date-based highlight for overdue rows: add data-due attribute with ISO date
  document.querySelectorAll('[data-due]').forEach(row=>{
    try{
      const due = new Date(row.getAttribute('data-due'));
      if (isNaN(due)) return;
      const now = new Date();
      if (due < now){ row.classList.add('table-danger'); }
    }catch(e){}
  });
});
