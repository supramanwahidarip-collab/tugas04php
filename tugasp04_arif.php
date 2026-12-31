<?php
$daftarMatkul = ["Web Programming", "Database MySQL", "Algoritma & Struktur Data", "UI/UX Design", "Jaringan Komputer"];
$kkm   = 70;   // batas lulus, silakan ubah
$hasil = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";          // tidak pernah ditampilkan
    $matkul   = $_POST["matkul"] ?? "";
    $nilai    = filter_var($_POST["nilai"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 100]]);

    if ($username === "" || $password === "" || !in_array($matkul, $daftarMatkul, true) || $nilai === false) {
        $error = "Lengkapi semua data. Nilai harus angka bulat 0 sampai 100.";
    } else {
        $lulus = $nilai >= $kkm;
        if     ($nilai >= 85) { $pesan = "Masya Allah, istimewa! 🌟"; }
        elseif ($lulus)       { $pesan = "Alhamdulillah, pertahankan! 👍"; }
        else                  { $pesan = "Semangat, coba lagi ya! 💪"; }
        $hasil = compact("username", "matkul", "nilai", "lulus", "pesan");
    }
}
function aman($teks) { return htmlspecialchars($teks); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Penilaian Mahasantri</title>
<style>
  :root { --bg1:#14DCCB; --bg2:#86F6EA; --bg3:#FFE680; --kartu:rgba(255,255,255,.86); --teks:#05403E; --input:#fff; --garis:#9BDCD5; }
  body.gelap { --bg1:#04302F; --bg2:#0A6F6D; --bg3:#123B5A; --kartu:rgba(6,45,48,.86); --teks:#E8FFFC; --input:#07393F; --garis:#1B7F7A; }
  * { box-sizing:border-box; }
  body { margin:0; min-height:100vh; display:flex; flex-wrap:wrap; gap:26px; align-items:center; justify-content:center; padding:76px 18px 30px;
         font-family:'Segoe UI',Arial,sans-serif; color:var(--teks); overflow-x:hidden;
         background:linear-gradient(-45deg,var(--bg1),var(--bg2),var(--bg3),var(--bg1)); background-size:300% 300%; animation:gradasi 12s ease infinite; }
  @keyframes gradasi { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
  @keyframes muncul  { from{opacity:0; transform:translateY(34px) scale(.95)} to{opacity:1; transform:none} }
  @keyframes geser   { from{opacity:0; transform:translateX(-26px)} to{opacity:1; transform:none} }
  @keyframes putar   { to{transform:rotate(360deg)} }
  @keyframes jatuh   { to{transform:translateY(105vh) rotate(720deg); opacity:.2} }
  @keyframes goyang  { 25%{transform:translateX(-8px)} 75%{transform:translateX(8px)} }
  .kartu { width:100%; max-width:420px; padding:30px 28px; border-radius:28px; background:var(--kartu); backdrop-filter:blur(14px);
           box-shadow:0 24px 60px rgba(0,50,50,.3); animation:muncul .8s ease both; transition:background .4s; }
  .ikon { width:64px; height:64px; margin:0 auto 10px; border-radius:20px; display:grid; place-items:center; font-size:32px;
          background:linear-gradient(135deg,#14DCCB,#FFD43B); transition:transform .5s; }
  .kartu:hover .ikon { transform:rotate(360deg) scale(1.1); }
  h1,h2 { text-align:center; margin:0 0 6px; font-size:24px; }
  .baris { animation:geser .6s ease both; }
  label { display:block; font-weight:600; margin:13px 0 6px; }
  input,select { width:100%; padding:12px 15px; font-size:16px; border-radius:14px; border:2px solid var(--garis);
                 background:var(--input); color:var(--teks); outline:none; transition:.3s; }
  input:focus,select:focus { border-color:#14DCCB; box-shadow:0 0 0 5px rgba(20,220,203,.3); transform:translateY(-2px); }
  .proses { position:relative; overflow:hidden; width:100%; margin-top:22px; padding:14px; border:0; border-radius:14px; font-size:17px; font-weight:bold;
            cursor:pointer; color:#05403E; background:linear-gradient(90deg,#14DCCB,#FFD43B,#14DCCB); background-size:200%; transition:.4s; }
  .proses:hover { background-position:100%; transform:translateY(-3px); box-shadow:0 12px 26px rgba(20,220,203,.55); }
  .proses::after { content:""; position:absolute; top:0; left:-60%; width:40%; height:100%; transform:skewX(-20deg); background:rgba(255,255,255,.6); transition:left .6s; }
  .proses:hover::after { left:130%; }
  .error { margin-top:14px; padding:12px; border-radius:12px; background:#FFE3E3; color:#A61E1E; animation:goyang .3s 2; }
  .lingkar { --p:0; --warna:#14DCCB; width:150px; height:150px; margin:14px auto; border-radius:50%; display:grid; place-items:center;
             background:conic-gradient(var(--warna) calc(var(--p)*1%), rgba(120,160,160,.25) 0); }
  .lingkar span { width:118px; height:118px; border-radius:50%; background:var(--input); display:grid; place-items:center; font-size:40px; font-weight:bold; }
  .data { display:flex; justify-content:space-between; gap:14px; padding:11px 0; border-bottom:1px dashed var(--garis); animation:geser .6s ease both; }
  .data b { text-align:right; overflow-wrap:anywhere; }
  .status { margin-top:18px; padding:14px; border-radius:16px; text-align:center; font-size:22px; font-weight:bold; animation:muncul .6s 1.2s ease both; }
  .lulus { background:#14DCCB; color:#05403E; } .gagal { background:#FF7A7A; color:#3D0A0A; }
  .pesan { text-align:center; font-weight:600; }
  .tema { position:fixed; top:16px; right:16px; z-index:3; padding:10px 18px; border:0; border-radius:30px; cursor:pointer; font-weight:bold; background:var(--kartu); color:var(--teks); transition:.3s; }
  .tema:hover { transform:scale(1.08); }
  .confetti { position:fixed; top:-20px; width:10px; height:16px; pointer-events:none; animation:jatuh linear forwards; }
  @media (prefers-reduced-motion:reduce) { *, *::after, body { animation:none !important; transition:none !important; } .confetti { display:none; } }
</style>
</head>
<body>
  <button class="tema" type="button" id="tombolTema">🌙 Gelap</button>

  <main class="kartu">
    <div class="ikon">🎓</div>
    <h1>Form Penilaian Mahasantri</h1>
    <form method="post">
      <div class="baris" style="animation-delay:.1s">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Masukkan username" required>
      </div>
      <div class="baris" style="animation-delay:.2s">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
      </div>
      <div class="baris" style="animation-delay:.3s">
        <label for="matkul">Mata Kuliah</label>
        <select id="matkul" name="matkul" required>
          <option value="">-- Pilih Mata Kuliah --</option>
          <?php foreach ($daftarMatkul as $mk): ?>
            <option><?php echo aman($mk); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="baris" style="animation-delay:.4s">
        <label for="nilai">Nilai</label>
        <input type="number" id="nilai" name="nilai" min="0" max="100" placeholder="0 - 100" required>
      </div>
      <button class="proses" type="submit">Proses</button>
    </form>
    <?php if ($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
  </main>

  <?php if ($hasil): ?>
  <section class="kartu" id="hasil" style="animation-delay:.2s">
    <h2>Hasil Penilaian</h2>
    <div class="lingkar" id="lingkar" data-nilai="<?php echo $hasil['nilai']; ?>"
         style="--p:<?php echo $hasil['nilai']; ?>; --warna:<?php echo $hasil['lulus'] ? '#14DCCB' : '#FF7A7A'; ?>">
      <span id="angka"><?php echo $hasil['nilai']; ?></span>
    </div>
    <div class="data" style="animation-delay:.4s"><span>Username</span><b><?php echo aman($hasil['username']); ?></b></div>
    <div class="data" style="animation-delay:.6s"><span>Mata Kuliah</span><b><?php echo aman($hasil['matkul']); ?></b></div>
    <div class="data" style="animation-delay:.8s"><span>Nilai</span><b><?php echo $hasil['nilai']; ?></b></div>
    <div class="status <?php echo $hasil['lulus'] ? 'lulus' : 'gagal'; ?>">
      Status: <?php echo $hasil['lulus'] ? 'LULUS ✅' : 'TIDAK LULUS ❌'; ?>
    </div>
    <p class="pesan"><?php echo $hasil['pesan']; ?></p>
  </section>
  <?php endif; ?>

<script>
  const tombol = document.getElementById('tombolTema');
  function pasang(gelap) {
    document.body.classList.toggle('gelap', gelap);
    tombol.textContent = gelap ? '☀️ Terang' : '🌙 Gelap';
  }
  try { pasang(localStorage.getItem('tema') === 'gelap'); } catch (e) {}
  tombol.onclick = () => {
    const gelap = !document.body.classList.contains('gelap');
    pasang(gelap);
    try { localStorage.setItem('tema', gelap ? 'gelap' : 'terang'); } catch (e) {}
  };

  const lingkar = document.getElementById('lingkar');
  if (lingkar) {
    document.getElementById('hasil').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    const target = Number(lingkar.dataset.nilai);
    const mulai = performance.now();
    (function hitung(t) {                       // angka naik berhitung
      const k = Math.min(Math.max((t - mulai) / 1200, 0), 1);
      const n = Math.round(target * k);
      document.getElementById('angka').textContent = n;
      lingkar.style.setProperty('--p', n);
      if (k < 1) requestAnimationFrame(hitung);
    })(mulai);

    if (document.querySelector('.lulus')) {     // confetti kalau lulus
      const warna = ['#14DCCB', '#FFD43B', '#FF7A7A', '#FFFFFF'];
      for (let i = 0; i < 80; i++) {
        const c = document.createElement('i');
        c.className = 'confetti';
        c.style.left = Math.random() * 100 + 'vw';
        c.style.background = warna[i % 4];
        c.style.animationDuration = 2 + Math.random() * 2 + 's';
        c.style.animationDelay = Math.random() + 's';
        document.body.appendChild(c);
        c.addEventListener('animationend', () => c.remove());
      }
    }
  }
</script>
</body>
</html>
