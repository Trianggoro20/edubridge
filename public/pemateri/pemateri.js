// Simple static behaviors for pemateri pages
document.addEventListener('DOMContentLoaded', () => {
  // Mock counts and recent items (replace with API calls when integrated)
  const cntMateri = document.getElementById('cntMateri');
  const cntTugas  = document.getElementById('cntTugas');
  const cntKuis   = document.getElementById('cntKuis');
  const cntSiswa  = document.getElementById('cntSiswa');

  if (cntMateri) cntMateri.textContent = 8;
  if (cntTugas) cntTugas.textContent = 5;
  if (cntKuis) cntKuis.textContent = 3;
  if (cntSiswa) cntSiswa.textContent = 124;

  const recentList = document.getElementById('recentList');
  if (recentList) {
    ['Pengantar HTML','Pemrograman PHP - Bagian 1','Latihan JavaScript'].forEach(title => {
      const li = document.createElement('li');
      li.textContent = title;
      recentList.appendChild(li);
    });
  }

  // Materi table mock
  const tbody = document.querySelector('#materiTable tbody');
  if (tbody) {
    for (let i=1;i<=6;i++){
      const tr = document.createElement('tr');
      tr.innerHTML = `<td>Materi contoh ${i}</td><td>Deskripsi singkat materi ${i}</td><td><a href="#">Edit</a> • <a href="#">Hapus</a></td>`;
      tbody.appendChild(tr);
    }
  }

  // Simple handlers for create buttons
  document.getElementById('btnNew')?.addEventListener('click', ()=> alert('Form buat materi (integrasikan API backend)'));
  document.getElementById('btnNewTugas')?.addEventListener('click', ()=> alert('Form buat tugas (integrasikan API backend)'));
  document.getElementById('btnNewKuis')?.addEventListener('click', ()=> alert('Form buat kuis (integrasikan API backend)'));

  document.getElementById('saveProfile')?.addEventListener('click', ()=> alert('Simpan profil (integrasikan API backend)'));

  // Logout: redirect back to login page (adjust route as needed)
  document.getElementById('logoutBtn')?.addEventListener('click', (e)=>{
    // If it's an anchor to ../login.html, default is fine. This prevents accidental POST.
  });
});
