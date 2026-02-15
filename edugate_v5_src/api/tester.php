<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>API Tester</title>
  <style>
    body{font-family:Arial;padding:20px;background:#0b1220;color:#e5e7eb}
    input,select,button{padding:10px;margin:6px 0;width:320px}
    button{cursor:pointer}
    pre{background:#111827;padding:12px;border-radius:8px;overflow:auto}
  </style>
</head>
<body>
  <h2>API Tester (users_save / users_list)</h2>

  <div>
    <input id="nama" placeholder="Nama" value="Tes Siswa" />
    <input id="username" placeholder="Username" value="123" />
    <input id="kelas" placeholder="Kelas" value="X IPA 1" />
    <input id="password" placeholder="Password" value="123456" />
    <select id="role">
      <option value="siswa">siswa</option>
      <option value="guru">guru</option>
      <option value="admin">admin</option>
      <option value="bk">bk</option>
      <option value="kurikulum">kurikulum</option>
    </select>

    <button onclick="createUser()">CREATE</button>
    <button onclick="loadList()">LOAD LIST</button>

    <pre id="out">Output...</pre>
  </div>

<script>
async function createUser(){
  const payload = {
    mode:'create',
    nama: document.getElementById('nama').value,
    username: document.getElementById('username').value,
    role: document.getElementById('role').value,
    kelas: document.getElementById('kelas').value,
    password: document.getElementById('password').value
  };

  const r = await fetch('/api/users_save.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    credentials:'include',
    body: JSON.stringify(payload)
  });
  const j = await r.json();
  document.getElementById('out').textContent = JSON.stringify(j,null,2);
}

async function loadList(){
  const r = await fetch('/api/users_list.php', {credentials:'include'});
  const j = await r.json();
  document.getElementById('out').textContent = JSON.stringify(j,null,2);
}
</script>
</body>
</html>
