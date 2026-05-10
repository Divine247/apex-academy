// Admin UI JS: sidebar toggle, table search/filter, modals, pagination
document.addEventListener('DOMContentLoaded', function(){
  // Sidebar toggle for small screens
  document.querySelectorAll('[data-toggle="sidebar"]').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      document.body.classList.toggle('sidebar-open');
    });
  });

  // Sidebar minimize (compact) toggle
  const miniBtn = document.getElementById('sidebar-minimize');
  if (miniBtn){
    // initialize from storage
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

  // Simple table search/filter
  function tableFilter(inputSelector, tableSelector){
    const input = document.querySelector(inputSelector);
    if (!input) return;
    input.addEventListener('input', ()=>{
      const q = input.value.toLowerCase();
      document.querySelectorAll(tableSelector+' tbody tr').forEach(row=>{
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
      });
    });
  }
  tableFilter('#usersSearch', '#usersTable');
  tableFilter('#classesSearch', '#classesTable');
  tableFilter('#subjectsSearch', '#subjectsTable');

  // Add user (demo) — handles add modal form and inserts row client-side
  const addUserForm = document.getElementById('addUserForm');
  if (addUserForm){
    addUserForm.addEventListener('submit', function(e){
      e.preventDefault();
      const name = this.querySelector('[name="name"]').value.trim();
      const email = this.querySelector('[name="email"]').value.trim();
      const role = this.querySelector('[name="role"]').value;
      if (!name || !email){ alert('Name and email required'); return; }
      const tbody = document.querySelector('#usersTable tbody');
      const tr = document.createElement('tr');
      tr.innerHTML = `<td>${name}</td><td>${email}</td><td>${role}</td><td class="table-actions"><button class="btn btn-sm btn-outline-secondary edit-user">Edit</button><button class="btn btn-sm btn-danger delete-user">Delete</button></td>`;
      tbody.prepend(tr);
      bootstrap.Modal.getInstance(document.getElementById('addUserModal')).hide();
      this.reset();
    });
  }

  // Delegate delete
  document.addEventListener('click', function(e){
    if (e.target.matches('.delete-user')){
      if (!confirm('Delete this user?')) return;
      const row = e.target.closest('tr'); row.remove();
    }
  });

  // Simple pagination placeholder (non-ajax)
  document.querySelectorAll('.datatable').forEach(table=>{
    const rows = table.querySelectorAll('tbody tr');
    const perPage = 6; let current = 1;
    if (rows.length <= perPage) return;
    const total = Math.ceil(rows.length / perPage);
    const pager = document.createElement('nav');
    pager.className = 'mt-3';
    const ul = document.createElement('ul'); ul.className='pagination';
    for (let i=1;i<=total;i++){ const li=document.createElement('li'); li.className='page-item'+(i===1?' active':''); li.innerHTML=`<a class="page-link" href="#">${i}</a>`; ul.appendChild(li); }
    pager.appendChild(ul); table.parentNode.appendChild(pager);
    function showPage(p){ rows.forEach((r,idx)=>{ r.style.display = (Math.floor(idx/perPage)+1)===p ? '' : 'none'; }); }
    showPage(1);
    ul.addEventListener('click', function(evt){ evt.preventDefault(); const a = evt.target.closest('a'); if(!a) return; const p = Number(a.textContent); ul.querySelectorAll('.page-item').forEach(li=>li.classList.remove('active')); a.parentElement.classList.add('active'); showPage(p); });
  });

  // Overlay click closes sidebar on mobile
  const overlay = document.querySelector('.sidebar-overlay');
  if (overlay){
    overlay.addEventListener('click', ()=>{ document.body.classList.remove('sidebar-open'); });
  }

  // Close sidebar when a sidebar nav link is clicked (mobile)
  document.querySelectorAll('#admin-sidebar .nav-link').forEach(a=>{
    a.addEventListener('click', ()=>{ if (window.innerWidth <= 991) document.body.classList.remove('sidebar-open'); });
  });

});
