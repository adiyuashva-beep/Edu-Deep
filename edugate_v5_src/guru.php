<?php
// public_html/guru.php
require __DIR__ . '/auth/guard.php';
require_login(['guru','bk','kesiswaan','kurikulum','admin','super','staff']);

$user = $_SESSION['user'] ?? ['username'=>'','name'=>'Guru','role'=>'guru','kelas'=>null];
$name = $user['name'] ?? 'Guru';
$role = $user['role'] ?? 'guru';
$waliKelas = $user['kelas'] ?? null; // untuk guru: field "kelas" dipakai sebagai wali kelas

?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Panel Guru - EduGate</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Outfit',sans-serif;background:#0b1220;color:#e5e7eb}
    .card{background:#0f172a;border:1px solid #1f2937;border-radius:18px}
    .btn{padding:.75rem 1rem;border-radius:14px;font-weight:900}
    .inp{background:#0b1220;border:1px solid #24324a;border-radius:12px;padding:.75rem;color:#fff;width:100%}
    .label{font-size:.75rem;text-transform:uppercase;letter-spacing:.12em;color:#94a3b8;font-weight:800}
  </style>
</head>
<body class="min-h-screen">
  <header class="max-w-6xl mx-auto px-4 py-6 flex items-center justify-between">
    <div>
      <div class="text-2xl font-black text-white tracking-tight">EduGate <span class="text-blue-400">Panel Guru</span></div>
      <div class="text-slate-400 text-sm mt-1">Login: <b class="text-white"><?= htmlspecialchars($name) ?></b> • Role: <b class="text-white"><?= htmlspecialchars($role) ?></b><?php if($waliKelas): ?> • Wali: <b class="text-white"><?= htmlspecialchars($waliKelas) ?></b><?php endif; ?></div>
    </div>
    <div class="flex gap-2">
      <a href="/" class="btn bg-slate-800 hover:bg-slate-700">Home</a>
      <a href="/logout.php" class="btn bg-red-600 hover:bg-red-500 text-white">Logout</a>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 pb-12 space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <section class="card p-6 lg:col-span-1">
        <h2 class="text-lg font-black text-white flex items-center gap-2"><i data-lucide="clock" class="w-5 h-5 text-emerald-400"></i> Presensi Guru</h2>
        <p class="text-sm text-slate-400 mt-1">Masuk & pulang dicatat ke MySQL.</p>
        <div class="mt-4">
          <div class="text-sm text-slate-300">Status hari ini:</div>
          <div id="guruStatus" class="mt-1 text-xl font-black text-white">-</div>
          <div id="guruJam" class="text-slate-400 text-sm mt-1">-</div>
        </div>
        <div class="mt-4 flex gap-2">
          <button id="btnMasuk" class="btn bg-emerald-600 hover:bg-emerald-500 text-white flex-1">Masuk</button>
          <button id="btnPulang" class="btn bg-orange-600 hover:bg-orange-500 text-white flex-1">Pulang</button>
        </div>
        <div class="mt-5">
          <a href="/kiosk_webcam.php" class="btn bg-indigo-600 hover:bg-indigo-500 text-white w-full block text-center">Buka Kiosk Webcam</a>
        </div>
      </section>

      <section class="card p-6 lg:col-span-2">
        <h2 class="text-lg font-black text-white flex items-center gap-2"><i data-lucide="notebook-pen" class="w-5 h-5 text-blue-400"></i> Jurnal Mengajar</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
          <div>
            <div class="label">Kelas</div>
            <input id="j_kelas" class="inp mt-1" placeholder="Contoh: X IPA 1" />
          </div>
          <div>
            <div class="label">Mapel</div>
            <input id="j_mapel" class="inp mt-1" placeholder="Contoh: Matematika" />
          </div>
          <div class="md:col-span-2">
            <div class="label">Materi / Kegiatan</div>
            <textarea id="j_materi" class="inp mt-1" rows="4" placeholder="Materi yang diajarkan..."></textarea>
          </div>
          <div class="md:col-span-2">
            <div class="label">Catatan (opsional)</div>
            <textarea id="j_catatan" class="inp mt-1" rows="3" placeholder="Catatan tambahan..."></textarea>
          </div>
        </div>
        <div class="mt-4 flex justify-end">
          <button id="btnSaveJurnal" class="btn bg-blue-600 hover:bg-blue-500 text-white">Simpan Jurnal</button>
        </div>
        <div class="mt-6 border-t border-slate-800 pt-4">
          <div class="flex items-center justify-between">
            <h3 class="font-black text-white">Riwayat Jurnal</h3>
            <button id="btnReloadJurnal" class="btn bg-slate-800 hover:bg-slate-700">Muat</button>
          </div>
          <div class="mt-3 overflow-x-auto border border-slate-800 rounded-xl">
            <table class="w-full text-left text-sm">
              <thead class="bg-slate-950 text-slate-400 text-xs uppercase font-black">
                <tr>
                  <th class="p-3">Tanggal</th>
                  <th class="p-3">Kelas</th>
                  <th class="p-3">Mapel</th>
                  <th class="p-3">Materi</th>
                </tr>
              </thead>
              <tbody id="tbJurnal" class="divide-y divide-slate-800">
                <tr><td colspan="4" class="p-4 text-center text-slate-500 italic">Memuat...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <section class="card p-6">
        <h2 class="text-lg font-black text-white flex items-center gap-2"><i data-lucide="clipboard-check" class="w-5 h-5 text-emerald-400"></i> Validasi 7 Kebiasaan</h2>
        <p class="text-sm text-slate-400 mt-1">Untuk wali kelas: validasi laporan 7 kebiasaan siswa.</p>
        <div class="mt-4 flex flex-col md:flex-row gap-3 md:items-end">
          <div class="flex-1">
            <div class="label">Tanggal</div>
            <input id="v_tanggal" type="date" class="inp mt-1" />
          </div>
          <div class="flex-1">
            <div class="label">Kelas</div>
            <input id="v_kelas" class="inp mt-1" placeholder="Kelas" value="<?= htmlspecialchars($waliKelas ?: '') ?>" />
          </div>
          <button id="btnLoad7" class="btn bg-slate-800 hover:bg-slate-700">Muat</button>
        </div>
        <div class="mt-4 overflow-x-auto border border-slate-800 rounded-xl">
          <table class="w-full text-sm text-left">
            <thead class="bg-slate-950 text-slate-400 text-xs uppercase font-black">
              <tr>
                <th class="p-3">Siswa</th>
                <th class="p-3">Status</th>
                <th class="p-3">Ringkas</th>
                <th class="p-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody id="tb7" class="divide-y divide-slate-800">
              <tr><td colspan="4" class="p-4 text-center text-slate-500 italic">Silakan muat data.</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="card p-6">
        <h2 class="text-lg font-black text-white flex items-center gap-2"><i data-lucide="layers" class="w-5 h-5 text-yellow-400"></i> Tugas Tambahan</h2>
        <p class="text-sm text-slate-400 mt-1">Tugas tambahan (ekstra/KSN/dll) yang diberikan admin.</p>
        <div class="mt-4 flex justify-end">
          <button id="btnLoadTugas" class="btn bg-slate-800 hover:bg-slate-700">Muat</button>
        </div>
        <div class="mt-3 overflow-x-auto border border-slate-800 rounded-xl">
          <table class="w-full text-sm text-left">
            <thead class="bg-slate-950 text-slate-400 text-xs uppercase font-black">
              <tr>
                <th class="p-3">Tugas</th>
                <th class="p-3">Tipe</th>
                <th class="p-3">Mulai</th>
                <th class="p-3 text-right">Anggota</th>
              </tr>
            </thead>
            <tbody id="tbTugas" class="divide-y divide-slate-800">
              <tr><td colspan="4" class="p-4 text-center text-slate-500 italic">Silakan muat data.</td></tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>

  </main>

<script>
  lucide.createIcons();
  const BASE_API = '/api';
  const $ = (id)=>document.getElementById(id);

  function isoToday(){
    const d = new Date();
    const pad = (n)=>String(n).padStart(2,'0');
    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
  }

  async function apiGet(path){
    const res = await fetch(`${BASE_API}/${path}`, {credentials:'include'});
    const js = await res.json();
    if(!js.ok) throw new Error(js.error || 'Error');
    return js;
  }
  async function apiPost(path, body){
    const res = await fetch(`${BASE_API}/${path}`, {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      credentials:'include',
      body: JSON.stringify(body||{})
    });
    const js = await res.json();
    if(!js.ok) throw new Error(js.error || 'Error');
    return js;
  }

  // ---------- PRESENSI GURU ----------
  async function loadGuruStatus(){
    const js = await apiGet('absensi_guru_today_status.php');
    const d = js.data || {};
    $('guruStatus').textContent = d.status || 'Belum absen';
    const jm = d.jam_masuk ? `Masuk: ${d.jam_masuk}` : 'Masuk: -';
    const jp = d.jam_pulang ? `Pulang: ${d.jam_pulang}` : 'Pulang: -';
    $('guruJam').textContent = `${jm} • ${jp}`;
  }
  async function guruAction(action){
    await apiPost('absensi_guru_action.php', {action});
    await loadGuruStatus();
    Swal.fire('OK', 'Tercatat', 'success');
  }

  // ---------- JURNAL ----------
  function esc(s){
    return String(s??'').replace(/[&<>"']/g, m=>({"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#039;"}[m]));
  }
  async function saveJurnal(){
    const kelas = $('j_kelas').value.trim();
    const mapel = $('j_mapel').value.trim();
    const materi = $('j_materi').value.trim();
    const catatan = $('j_catatan').value.trim();
    if(!kelas || !mapel || !materi) return Swal.fire('Wajib','Kelas, mapel, materi wajib','warning');
    await apiPost('jurnal_guru_save.php', {kelas, mapel, materi, catatan});
    $('j_materi').value='';
    $('j_catatan').value='';
    await loadJurnal();
    Swal.fire('Sukses','Jurnal tersimpan','success');
  }
  async function loadJurnal(){
    const js = await apiGet('jurnal_guru_list.php');
    const rows = js.data || [];
    if(rows.length===0){
      $('tbJurnal').innerHTML = `<tr><td colspan="4" class="p-4 text-center italic text-slate-500">Belum ada jurnal.</td></tr>`;
      return;
    }
    $('tbJurnal').innerHTML = rows.slice(0,200).map(r=>`
      <tr class="hover:bg-slate-800">
        <td class="p-3 text-slate-300">${esc(r.tanggal)}</td>
        <td class="p-3 text-white font-bold">${esc(r.kelas)}</td>
        <td class="p-3 text-emerald-300">${esc(r.mapel)}</td>
        <td class="p-3 text-slate-200">${esc(r.materi).slice(0,80)}${String(r.materi||'').length>80?'…':''}</td>
      </tr>
    `).join('');
  }

  // ---------- 7 HEBAT VALIDASI ----------
  function ringkas7(data){
    try{ data = (typeof data==='string') ? JSON.parse(data) : (data||{});}catch(e){ data={}; }
    const n = ['k1','k2','k3','k4','k5','k6','k7'].reduce((a,k)=>a+(data[k]?1:0),0);
    return `${n}/7`; 
  }
  async function load7(){
    const tanggal = $('v_tanggal').value || isoToday();
    const kelas = $('v_kelas').value.trim();
    if(!kelas) return Swal.fire('Info','Kelas kosong. Isi dulu (wali kelas).','warning');
    const js = await apiGet(`7hebat_list_kelas.php?tanggal=${encodeURIComponent(tanggal)}&kelas=${encodeURIComponent(kelas)}`);
    const rows = js.data || [];
    if(rows.length===0){
      $('tb7').innerHTML = `<tr><td colspan="4" class="p-4 text-center italic text-slate-500">Belum ada data.</td></tr>`;
      return;
    }
    $('tb7').innerHTML = rows.map(r=>`
      <tr class="hover:bg-slate-800">
        <td class="p-3 text-white font-bold">${esc(r.nama||r.username)}</td>
        <td class="p-3"><span class="px-2 py-1 rounded bg-slate-900 border border-slate-700 text-xs font-black">${esc(r.status||'submitted')}</span></td>
        <td class="p-3 text-slate-300">${ringkas7(r.data_json)}</td>
        <td class="p-3 text-right">
          <button class="px-3 py-1 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-black text-xs" onclick="lihat7('${esc(r.username)}','${esc(r.tanggal)}')">Detail</button>
        </td>
      </tr>
    `).join('');
  }

  window.lihat7 = async (username, tanggal) => {
    try{
      const js = await apiGet(`7hebat_detail.php?username=${encodeURIComponent(username)}&tanggal=${encodeURIComponent(tanggal)}`);
      const d = js.data;
      const data = d?.data || {};
      const lines = [
        `Bangun Pagi: ${data.k1? 'Ya':'-'} ${data.jam_bangun? '('+data.jam_bangun+')':''}`,
        `Ibadah: ${data.k2? 'Ya':'-'} ${data.jenis_ibadah? '('+data.jenis_ibadah+')':''}`,
        `Olahraga: ${data.k3? 'Ya':'-'} ${data.olahraga? '('+data.olahraga+')':''}`,
        `Makan Sehat: ${data.k4? 'Ya':'-'} ${data.menu_makan? '('+data.menu_makan+')':''}`,
        `Belajar: ${data.k5? 'Ya':'-'} ${data.mapel? '('+data.mapel+')':''}`,
        `Sosial: ${data.k6? 'Ya':'-'} ${data.sosial? '('+data.sosial+')':''}`,
        `Tidur Cepat: ${data.k7? 'Ya':'-'} ${data.jam_tidur? '('+data.jam_tidur+')':''}`,
      ];

      const html = `<div class="text-left text-sm text-slate-200 space-y-1">${lines.map(x=>`<div>• ${esc(x)}</div>`).join('')}<div class="mt-2 text-slate-400">Catatan: ${esc(d.catatan||data.catatan||'-')}</div></div>`;
      const res = await Swal.fire({
        title: `Validasi 7 Hebat`,
        html,
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: 'VALID',
        denyButtonText: 'REJECT',
        cancelButtonText: 'Tutup',
      });
      if(res.isConfirmed){
        await apiPost('7hebat_validate.php', {username, tanggal, action:'valid'});
        await load7();
        Swal.fire('OK','Tervalidasi','success');
      } else if(res.isDenied){
        const { value: note } = await Swal.fire({
          title:'Alasan reject (opsional)',
          input:'text',
          inputPlaceholder:'Contoh: fotonya belum jelas',
          showCancelButton:true
        });
        await apiPost('7hebat_validate.php', {username, tanggal, action:'reject', note: note||''});
        await load7();
        Swal.fire('OK','Direject','success');
      }
    }catch(e){
      Swal.fire('Error', e.message, 'error');
    }
  }

  // ---------- TUGAS TAMBAHAN ----------
  async function loadTugas(){
    const js = await apiGet('tugas_guru_my.php');
    const rows = js.data || [];
    if(rows.length===0){
      $('tbTugas').innerHTML = `<tr><td colspan="4" class="p-4 text-center italic text-slate-500">Belum ada tugas.</td></tr>`;
      return;
    }
    $('tbTugas').innerHTML = rows.map(r=>`
      <tr class="hover:bg-slate-800">
        <td class="p-3 text-white font-black">${esc(r.nama_tugas||'')}</td>
        <td class="p-3 text-slate-300">${esc(r.tipe||'-')}</td>
        <td class="p-3 text-slate-300">${esc(r.tanggal_mulai||'-')}</td>
        <td class="p-3 text-right">
          <button class="px-3 py-1 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-black text-xs" onclick="lihatAnggota(${Number(r.id)})">Lihat</button>
        </td>
      </tr>
    `).join('');
  }
  window.lihatAnggota = async (tugas_id) => {
    try{
      const js = await apiGet(`tugas_guru_members.php?tugas_id=${encodeURIComponent(tugas_id)}`);
      const rows = js.data || [];
      const html = rows.length ? `<div class="text-left text-sm">${rows.map(x=>`<div>• <b>${esc(x.nama||x.username)}</b> <span class='text-slate-400'>(${esc(x.kelas||'-')})</span></div>`).join('')}</div>`
        : `<div class="text-slate-500 italic">Belum ada anggota</div>`;
      Swal.fire({title:'Anggota Tugas', html});
    }catch(e){
      Swal.fire('Error', e.message, 'error');
    }
  }

  document.addEventListener('DOMContentLoaded', async ()=>{
    $('v_tanggal').value = isoToday();
    $('btnMasuk').addEventListener('click', ()=>guruAction('masuk').catch(e=>Swal.fire('Error',e.message,'error')));
    $('btnPulang').addEventListener('click', ()=>guruAction('pulang').catch(e=>Swal.fire('Error',e.message,'error')));
    $('btnSaveJurnal').addEventListener('click', ()=>saveJurnal().catch(e=>Swal.fire('Error',e.message,'error')));
    $('btnReloadJurnal').addEventListener('click', ()=>loadJurnal().catch(e=>Swal.fire('Error',e.message,'error')));
    $('btnLoad7').addEventListener('click', ()=>load7().catch(e=>Swal.fire('Error',e.message,'error')));
    $('btnLoadTugas').addEventListener('click', ()=>loadTugas().catch(e=>Swal.fire('Error',e.message,'error')));
    await loadGuruStatus().catch(()=>{});
    await loadJurnal().catch(()=>{});
    if($('v_kelas').value) await load7().catch(()=>{});
    await loadTugas().catch(()=>{});
  });
</script>
</body>
</html>
