<?php
session_start();
date_default_timezone_set('Asia/Makassar');

const DB_MARKER = "\n__ABSENSI_DB_START__\n";

/* ================= DATABASE SATU FILE ================= */

function db_read(): array {
    $raw = @file_get_contents(__FILE__);
    $parts = explode(DB_MARKER, $raw, 2);
    if (!isset($parts[1])) return db_seed();
    $json = trim($parts[1]);
    $db = json_decode($json, true);
    return (is_array($db) && !empty($db['users'])) ? $db : db_seed();
}

function db_seed(): array {
    $today = date('Y-m-d');
    $people = [
        ['id'=>1,'code'=>'AB001','name'=>'Avia','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'avia@absensidigital.local','phone'=>'081234567901','token'=>'AD-AB001','avatar_color'=>'#2563eb','active'=>1],
        ['id'=>2,'code'=>'AB002','name'=>'Syifa','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'syifa@absensidigital.local','phone'=>'081234567902','token'=>'AD-AB002','avatar_color'=>'#059669','active'=>1],
        ['id'=>3,'code'=>'AB003','name'=>'Nona','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'nona@absensidigital.local','phone'=>'081234567903','token'=>'AD-AB003','avatar_color'=>'#7c3aed','active'=>1],
        ['id'=>4,'code'=>'AB004','name'=>'Zahra','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'zahra@absensidigital.local','phone'=>'081234567904','token'=>'AD-AB004','avatar_color'=>'#e11d48','active'=>1],
        ['id'=>5,'code'=>'AB005','name'=>'Ifah','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'ifah@absensidigital.local','phone'=>'081234567905','token'=>'AD-AB005','avatar_color'=>'#ea580c','active'=>1],
        ['id'=>6,'code'=>'AB006','name'=>'Azizah','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'azizah@absensidigital.local','phone'=>'081234567906','token'=>'AD-AB006','avatar_color'=>'#0891b2','active'=>1],
        ['id'=>7,'code'=>'AB007','name'=>'Salsa','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'salsa@absensidigital.local','phone'=>'081234567907','token'=>'AD-AB007','avatar_color'=>'#65a30d','active'=>1],
        ['id'=>8,'code'=>'AB008','name'=>'Zaskia','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'zaskia@absensidigital.local','phone'=>'081234567908','token'=>'AD-AB008','avatar_color'=>'#c026d3','active'=>1],
        ['id'=>9,'code'=>'AB009','name'=>'Sweet','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'sweet@absensidigital.local','phone'=>'081234567909','token'=>'AD-AB009','avatar_color'=>'#f59e0b','active'=>1],
        ['id'=>10,'code'=>'AB010','name'=>'Ayu','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'ayu@absensidigital.local','phone'=>'081234567910','token'=>'AD-AB010','avatar_color'=>'#14b8a6','active'=>1],
        ['id'=>11,'code'=>'AB011','name'=>'Nida','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'nida@absensidigital.local','phone'=>'081234567911','token'=>'AD-AB011','avatar_color'=>'#6366f1','active'=>1],
        ['id'=>12,'code'=>'AB012','name'=>'Fatin','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'fatin@absensidigital.local','phone'=>'081234567912','token'=>'AD-AB012','avatar_color'=>'#db2777','active'=>1],
        ['id'=>13,'code'=>'AB013','name'=>'Humai','type'=>'Siswa','group'=>'Grup Absensi','position'=>'Anggota','email'=>'humai@absensidigital.local','phone'=>'081234567913','token'=>'AD-AB013','avatar_color'=>'#84cc16','active'=>1],
    ];
    $att=[]; $id=1;
    $statuses=['Hadir','Hadir','Terlambat','Hadir','Izin','Hadir','Hadir','Hadir'];
    foreach ($people as $p) {
        $st = $statuses[($id-1) % count($statuses)];
        $att[]=['id'=>$id,'person_id'=>$p['id'],'date'=>$today,
            'check_in'=>$st==='Izin'?'':date('H:i', strtotime('07:'.(30+$id).' ')),
            'check_out'=>$st==='Izin'?'':date('H:i', strtotime('15:'.(45+$id).' ')),
            'status'=>$st,'method'=>'Dashboard','note'=>$st==='Izin'?'Keperluan keluarga':'','lat'=>'','lng'=>'','device'=>'Demo'];
        $id++;
    }
    return [
        'settings'=>[
            'app_name'=>'Absensi Digital','school_name'=>'SMK Cendekia Nusantara','timezone'=>'Asia/Makassar',
            'work_start'=>'07:30','work_end'=>'15:30','late_tolerance'=>10,
            'office_lat'=>'','office_lng'=>'','office_radius'=>150,
            'accent'=>'blue','theme'=>'light',
        ],
        'users'=>[
            ['id'=>1,'username'=>'admin','password'=>password_hash('admin123', PASSWORD_DEFAULT),'name'=>'Zevaa','role'=>'Admin','person_id'=>1,'active'=>1],
            ['id'=>2,'username'=>'operator','password'=>password_hash('operator123', PASSWORD_DEFAULT),'name'=>'Zyra','role'=>'Operator','person_id'=>2,'active'=>1],
        ],
        'people'=>$people,
        'attendance'=>$att,
        'schedules'=>[
            ['id'=>1,'name'=>'Jam Sekolah Reguler','group'=>'XII RPL 1','day'=>'Senin-Jumat','start'=>'07:30','end'=>'14:30'],
            ['id'=>2,'name'=>'Jam Sekolah Reguler','group'=>'XI RPL 2','day'=>'Senin-Jumat','start'=>'07:30','end'=>'14:30'],
            ['id'=>3,'name'=>'Jam Kerja Kantor','group'=>'IT & Sistem','day'=>'Senin-Jumat','start'=>'08:00','end'=>'16:00'],
            ['id'=>4,'name'=>'Guru & Staff','group'=>'Kesiswaan','day'=>'Senin-Jumat','start'=>'07:15','end'=>'15:30'],
        ],
        'leaves'=>[
            ['id'=>1,'person_id'=>6,'date'=>$today,'type'=>'Izin','reason'=>'Keperluan keluarga','status'=>'Menunggu','created_at'=>date('Y-m-d H:i')],
        ],
        'announcements'=>[
            ['id'=>1,'title'=>'Selamat datang di Absensi Digital ★','body'=>'Sekarang kamu bisa absen sendiri lewat menu Absen Mandiri — cukup pilih nama, ketik token, atau scan QR di kartu pelajar/pegawai.','date'=>$today,'priority'=>'Normal'],
            ['id'=>2,'title'=>'Pengingat jam masuk ◷','body'=>'Pastikan melakukan check-in sebelum batas keterlambatan agar status kehadiran tetap rapi.','date'=>$today,'priority'=>'Penting'],
        ],
        'logs'=>[]
    ];
}

function db_write(array $db): void {
    $raw = @file_get_contents(__FILE__);
    $parts = explode(DB_MARKER, $raw, 2);
    $head = $parts[0];
    $json = json_encode($db, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    $fp = fopen(__FILE__, 'c+');
    if (!$fp) return;
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, $head . DB_MARKER . $json . "\n");
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
}

function db(): array { static $db = null; if ($db === null) $db = db_read(); return $db; }
function save_db(array $db): void { db_write($db); }

/* ================= HELPERS ================= */

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function go(string $url): never { header('Location: '.$url); exit; }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function check_csrf(): void { if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')) { http_response_code(419); exit('Permintaan tidak valid. Muat ulang halaman dan coba lagi.'); } }
function user(): ?array { return $_SESSION['user'] ?? null; }
function flash(string $type, string $msg): void { $_SESSION['flash'] = ['type'=>$type,'msg'=>$msg]; }
function get_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function is_admin(): bool { return (user()['role'] ?? '') === 'Admin'; }

function log_action(array &$db, string $action, string $detail=''): void {
    $u = user();
    $db['logs'][] = ['id'=>count($db['logs'])+1,'time'=>date('Y-m-d H:i:s'),'user'=>$u['username']??'publik','action'=>$action,'detail'=>$detail,'ip'=>$_SERVER['REMOTE_ADDR']??''];
    if (count($db['logs']) > 300) array_shift($db['logs']);
}

function find_person(array $db, int $id): ?array { foreach ($db['people'] as $p) if ((int)$p['id']===$id) return $p; return null; }
function find_person_by_token(array $db, string $token): ?array { foreach ($db['people'] as $p) if (strcasecmp($p['token'],$token)===0) return $p; return null; }
function person_name(array $db, int $id): string { $p = find_person($db,$id); return $p['name'] ?? 'Tidak diketahui'; }
function count_today(array $db, string $status): int { $n=0; foreach ($db['attendance'] as $a) if ($a['date']===date('Y-m-d') && $a['status']===$status) $n++; return $n; }
function initials(string $name): string { $w = preg_split('/\s+/', trim($name)); $s = strtoupper(($w[0][0]??'').(count($w)>1?$w[count($w)-1][0]:'')); return $s ?: '?'; }

function greeting(): string {
    $h = (int)date('G');
    if ($h < 10) return 'Selamat pagi';
    if ($h < 15) return 'Selamat siang';
    if ($h < 18) return 'Selamat sore';
    return 'Selamat malam';
}

/* ================= TEMA WARNA ================= */

function accent_palette(): array {
    return [
        'blue'   => ['label'=>'Biru Modern',  'p1'=>'#2563eb','p2'=>'#38bdf8','p1rgb'=>'37,99,235'],
        'purple' => ['label'=>'Ungu Elegan',  'p1'=>'#7c3aed','p2'=>'#d946ef','p1rgb'=>'124,58,237'],
        'green'  => ['label'=>'Hijau Segar',  'p1'=>'#059669','p2'=>'#34d399','p1rgb'=>'5,150,105'],
        'rose'   => ['label'=>'Merah Muda',   'p1'=>'#e11d48','p2'=>'#fb7185','p1rgb'=>'225,29,72'],
        'orange' => ['label'=>'Oranye Ceria', 'p1'=>'#ea580c','p2'=>'#fbbf24','p1rgb'=>'234,88,12'],
    ];
}
function accent_of(array $db): array { $all = accent_palette(); $key = $db['settings']['accent'] ?? 'blue'; return $all[$key] ?? $all['blue']; }

function page_title(string $page): string {
    return [
        'dashboard'=>'Dashboard','attendance'=>'Absensi','people'=>'Data Personel','schedules'=>'Jadwal',
        'leaves'=>'Izin & Cuti','reports'=>'Laporan','announcements'=>'Pengumuman','users'=>'Pengguna',
        'logs'=>'Aktivitas','settings'=>'Pengaturan','profile'=>'Profil','scan'=>'Scan / Token Operator',
        'selfabsen'=>'Absen Mandiri',
    ][$page] ?? 'Dashboard';
}

check_csrf();
$db = db();

/* ================= LOGIKA ABSENSI (dipakai admin & absen mandiri) ================= */

function do_attendance(array &$db, int $pid, string $date, string $time, string $method, string $note='', string $lat='', string $lng=''): array {
    $p = find_person($db, $pid);
    if (!$p) return ['ok'=>false,'type'=>'error','message'=>'Personel tidak ditemukan.'];
    if (!(int)($p['active'] ?? 1)) return ['ok'=>false,'type'=>'error','message'=>'Data personel ini tidak aktif.'];

    $existing = null;
    foreach ($db['attendance'] as &$a) { if ((int)$a['person_id']===$pid && $a['date']===$date) { $existing = &$a; break; } }
    unset($a);

    if ($existing) {
        if (!$existing['check_in']) {
            $start = $db['settings']['work_start'] ?? '08:00';
            $tol = (int)($db['settings']['late_tolerance'] ?? 10);
            $status = (strtotime($date.' '.$time) > strtotime($date.' '.$start) + $tol*60) ? 'Terlambat' : 'Hadir';
            $existing['check_in']=$time; $existing['status']=$status; $existing['method']=$method; $existing['lat']=$lat; $existing['lng']=$lng;
            if ($note) $existing['note']=$note;
            return ['ok'=>true,'type'=>'checkin','status'=>$status,'name'=>$p['name'],'time'=>$time,'message'=>'Absen masuk berhasil dicatat.'];
        } elseif (!$existing['check_out']) {
            $existing['check_out']=$time;
            return ['ok'=>true,'type'=>'checkout','status'=>$existing['status'],'name'=>$p['name'],'time'=>$time,'message'=>'Absen pulang berhasil dicatat.'];
        } else {
            return ['ok'=>false,'type'=>'done','name'=>$p['name'],'message'=>'Kamu sudah absen masuk & pulang hari ini. Sampai jumpa besok! ●'];
        }
    }

    $start = $db['settings']['work_start'] ?? '08:00';
    $tol = (int)($db['settings']['late_tolerance'] ?? 10);
    $status = (strtotime($date.' '.$time) > strtotime($date.' '.$start) + $tol*60) ? 'Terlambat' : 'Hadir';
    $db['attendance'][] = ['id'=>count($db['attendance'])+1,'person_id'=>$pid,'date'=>$date,'check_in'=>$time,'check_out'=>'','status'=>$status,'method'=>$method,'note'=>$note,'lat'=>$lat,'lng'=>$lng,'device'=>substr($_SERVER['HTTP_USER_AGENT']??'',0,80)];
    return ['ok'=>true,'type'=>'checkin','status'=>$status,'name'=>$p['name'],'time'=>$time,'message'=>'Absen masuk berhasil dicatat.'];
}

$CHEER = [
    'Semangat menjalani hari ini! ★','Tetap semangat & produktif! ⚑','Awali hari dengan senyuman! ☺',
    'Kamu keren, tepat waktu! ◷','Satu langkah kedisiplinan hari ini ✦','Jangan lupa istirahat & minum air ya ◆',
    'Hebat! Sampai jumpa besok ●','Terima kasih sudah disiplin absen ★',
];

/* ================= LOGOUT ================= */

if (isset($_GET['logout'])) { session_destroy(); go('?page=login'); }

/* ================= TEMA & GAYA UMUM (dipakai halaman publik) ================= */

function public_theme_vars(array $db): string {
    $ac = accent_of($db);
    return "--p1:{$ac['p1']};--p2:{$ac['p2']};--p1rgb:{$ac['p1rgb']};";
}

/* ================= HALAMAN LOGIN (publik) ================= */

if (isset($_GET['page']) && $_GET['page']==='login') {
    if (user()) go('?page=dashboard');
    $ac = accent_of($db);
    $error = '';
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        $username = trim($_POST['username'] ?? ''); $pass = $_POST['password'] ?? ''; $ok = null;
        foreach ($db['users'] as $u) if ($u['username']===$username && $u['active'] && password_verify($pass,$u['password'])) { $ok=$u; break; }
        if ($ok) {
            session_regenerate_id(true);
            $_SESSION['user'] = $ok; $_SESSION['csrf'] = bin2hex(random_bytes(16));
            log_action($db, 'LOGIN', 'Login berhasil'); save_db($db);
            go('?page=dashboard');
        }
        $error = 'Username atau password salah.';
    }
    ?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk — <?=e($db['settings']['app_name'])?></title>
    <style>
    :root{<?=public_theme_vars($db)?>}
    *{box-sizing:border-box}
    body{margin:0;font-family:'Segoe UI',Inter,Arial,sans-serif;background:linear-gradient(160deg,#eef4ff,#f7f2ff 60%);color:#10213b;min-height:100vh;display:grid;place-items:center;padding:20px}
    .login{width:min(1000px,96vw);min-height:590px;background:#fff;border-radius:28px;overflow:hidden;display:grid;grid-template-columns:1.05fr .95fr;box-shadow:0 30px 80px rgba(var(--p1rgb),.18)}
    .hero{background:linear-gradient(150deg,#0c1b33,var(--p1) 65%,var(--p2));padding:48px;color:white;position:relative;overflow:hidden}
    .hero:after{content:'';position:absolute;width:360px;height:360px;border-radius:50%;border:55px solid #ffffff12;right:-130px;bottom:-100px}
    .hero:before{content:'';position:absolute;width:180px;height:180px;border-radius:50%;background:#ffffff10;left:-60px;top:-60px}
    .brand{font-weight:800;font-size:22px;letter-spacing:-.5px;display:flex;align-items:center;gap:10px;position:relative;z-index:1}
    .brand .mark{width:38px;height:38px;border-radius:12px;background:#ffffff22;display:grid;place-items:center;font-size:18px;backdrop-filter:blur(4px)}
    .hero h1{font-size:42px;line-height:1.08;margin:80px 0 16px;letter-spacing:-1.5px;position:relative;z-index:1}
    .hero p{color:#e4ecff;max-width:390px;line-height:1.7;position:relative;z-index:1}
    .badge{display:inline-flex;margin-top:26px;padding:9px 13px;border:1px solid #ffffff2b;border-radius:999px;background:#ffffff14;font-size:12px;position:relative;z-index:1}
    .self-link{margin-top:34px;position:relative;z-index:1}
    .self-link a{color:#fff;background:#ffffff20;border:1px solid #ffffff3a;padding:12px 16px;border-radius:12px;text-decoration:none;font-weight:700;font-size:13px;display:inline-flex;gap:8px;align-items:center}
    .self-link a:hover{background:#ffffff30}
    .form{padding:56px 50px;display:flex;flex-direction:column;justify-content:center}
    .form h2{font-size:29px;margin:0 0 6px}
    .muted{color:#71809a}
    .field{margin-top:20px}
    .field label{font-size:13px;font-weight:700;display:block;margin-bottom:8px}
    .field input{width:100%;padding:13px 15px;border:1px solid #dbe3f0;border-radius:12px;outline:none;font-size:14px}
    .field input:focus{border-color:var(--p1);box-shadow:0 0 0 4px rgba(var(--p1rgb),.12)}
    .btn-main{border:0;background:linear-gradient(120deg,var(--p1),var(--p2));color:#fff;padding:14px 18px;border-radius:12px;font-weight:800;cursor:pointer;width:100%;margin-top:22px;font-size:14px}
    .btn-main:hover{filter:brightness(1.05)}
    .demo{margin-top:20px;padding:12px;background:#f5f8fc;border-radius:12px;font-size:12px;color:#65738a;line-height:1.6}
    .err{background:#fff0f1;color:#c93443;padding:11px;border-radius:10px;margin-top:16px;font-size:13px}
    @media(max-width:760px){.login{grid-template-columns:1fr}.hero{display:none}.form{padding:40px 26px}}
    </style></head><body>
    <div class="login">
        <div class="hero">
            <div class="brand"><span class="mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2" stroke="#fff" stroke-width="1.8"/><path d="M9 3h6v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V3z" fill="#fff"/><path d="M8.5 12.5l2.2 2.2L15.5 10" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span> <?=e(strtoupper($db['settings']['app_name']))?></div>
            <h1>Kehadiran yang lebih rapi, cepat, dan modern.</h1>
            <p><?=e($db['settings']['school_name'])?> — satu sistem untuk absensi, personel, izin, jadwal, dan laporan dalam satu dashboard.</p>
            <span class="badge">● Sistem siap digunakan</span>
            <div class="self-link"><a href="?page=selfabsen">◎ Absen mandiri tanpa login →</a></div>
        </div>
        <div class="form">
            <div class="muted" style="font-size:13px;font-weight:700">SELAMAT DATANG KEMBALI</div>
            <h2>Masuk ke dashboard</h2>
            <p class="muted">Kelola kehadiran tanpa proses yang ribet.</p>
            <?php if ($error): ?><div class="err"><?=e($error)?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="csrf" value="<?=e(csrf())?>">
                <div class="field"><label>Username</label><input name="username" placeholder="Masukkan username" required autofocus></div>
                <div class="field"><label>Password</label><input type="password" name="password" placeholder="Masukkan password" required></div>
                <button class="btn-main">Masuk ke Sistem →</button>
            </form>
            <div class="demo"><b>Akun demo</b><br>Admin: <b>admin</b> / <b>admin123</b><br>Operator: <b>operator</b> / <b>operator123</b></div>
        </div>
    </div>
    </body></html><?php
    exit;
}

/* ================= HALAMAN ABSEN MANDIRI (publik, tanpa login) ================= */

if (isset($_GET['page']) && $_GET['page']==='selfabsen') {
    $ac = accent_of($db);
    $result = null;

    if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '') === 'selfcheckin') {
        $pid = (int)($_POST['person_id'] ?? 0);
        $method = $_POST['method'] ?? 'Nama Sendiri';
        $date = date('Y-m-d'); $time = date('H:i');
        $r = do_attendance($db, $pid, $date, $time, $method);
        if ($r['ok']) {
            log_action($db, 'ABSEN MANDIRI', $r['name'].' — '.$r['type'].' via '.$method);
            save_db($db);
            $qs = http_build_query(['page'=>'selfabsen','done'=>1,'name'=>$r['name'],'status'=>$r['status'],'type'=>$r['type'],'time'=>$r['time']]);
            go('?'.$qs);
        } else {
            $result = $r;
        }
    }

    $people_json = json_encode(array_map(function($p){
        return ['id'=>(int)$p['id'],'name'=>$p['name'],'code'=>$p['code'],'group'=>$p['group'],'type'=>$p['type'],'token'=>$p['token'],'color'=>$p['avatar_color'] ?? '#2563eb','initials'=>initials($p['name'])];
    }, array_values(array_filter($db['people'], fn($p)=>(int)($p['active']??1)))), JSON_UNESCAPED_UNICODE);

    $done = isset($_GET['done']);
    $doneName = $_GET['name'] ?? ''; $doneStatus = $_GET['status'] ?? ''; $doneType = $_GET['type'] ?? ''; $doneTime = $_GET['time'] ?? '';
    $cheer = $CHEER[array_rand($CHEER)];
    ?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Absen Mandiri — <?=e($db['settings']['app_name'])?></title>
    <style>
    :root{<?=public_theme_vars($db)?>}
    *{box-sizing:border-box}
    body{margin:0;font-family:'Segoe UI',Inter,Arial,sans-serif;background:radial-gradient(circle at 15% 0%,rgba(var(--p1rgb),.16),transparent 55%),radial-gradient(circle at 100% 100%,rgba(var(--p1rgb),.10),transparent 45%),#f4f7fb;color:#10213b;min-height:100vh}
    .wrap{max-width:640px;margin:0 auto;padding:26px 18px 60px}
    .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}
    .brand{display:flex;align-items:center;gap:10px;font-weight:800;font-size:16px}
    .brand .mark{width:34px;height:34px;border-radius:10px;background:linear-gradient(120deg,var(--p1),var(--p2));display:grid;place-items:center;color:#fff}
    .clock{font-size:12px;color:#64748b;text-align:right}
    .clock b{display:block;font-size:17px;color:#10213b;font-variant-numeric:tabular-nums}
    .hero-card{background:linear-gradient(120deg,var(--p1),var(--p2));border-radius:24px;padding:28px 26px;color:#fff;box-shadow:0 20px 45px rgba(var(--p1rgb),.28);position:relative;overflow:hidden}
    .hero-card:after{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:#ffffff14;right:-70px;top:-70px}
    .hero-card h1{margin:0 0 6px;font-size:24px;letter-spacing:-.5px;position:relative}
    .hero-card p{margin:0;opacity:.92;font-size:13px;position:relative}
    .tabs{display:flex;gap:8px;margin:22px 0 16px;background:#fff;border-radius:14px;padding:6px;box-shadow:0 6px 18px #18345d10}
    .tab{flex:1;text-align:center;padding:11px 6px;border-radius:10px;font-weight:700;font-size:13px;color:#64748b;cursor:pointer;user-select:none}
    .tab.active{background:linear-gradient(120deg,var(--p1),var(--p2));color:#fff}
    .panel{display:none;background:#fff;border-radius:18px;padding:20px;box-shadow:0 10px 30px #18345d0d}
    .panel.active{display:block}
    .search{width:100%;padding:13px 15px;border:1px solid #e4e9f1;border-radius:12px;font-size:14px;outline:none}
    .search:focus{border-color:var(--p1);box-shadow:0 0 0 4px rgba(var(--p1rgb),.12)}
    .plist{margin-top:12px;display:flex;flex-direction:column;gap:8px;max-height:340px;overflow:auto}
    .pitem{display:flex;align-items:center;gap:12px;padding:10px 12px;border:1px solid #eef1f6;border-radius:13px;cursor:pointer;text-align:left;background:#fff}
    .pitem:hover{border-color:var(--p1);background:#fafcff}
    .pitem .av{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;color:#fff;font-weight:800;font-size:13px;flex:none}
    .pitem b{display:block;font-size:13px}
    .pitem small{color:#8996a8;font-size:11px}
    .tokrow{display:flex;gap:8px}
    .tokrow input{flex:1;padding:13px 15px;border:1px solid #e4e9f1;border-radius:12px;font-size:15px;letter-spacing:1px;outline:none;text-transform:uppercase}
    .tokrow input:focus{border-color:var(--p1);box-shadow:0 0 0 4px rgba(var(--p1rgb),.12)}
    .btn{border:0;background:#eef2f7;color:#10213b;padding:12px 16px;border-radius:12px;font-weight:800;cursor:pointer;font-size:13px}
    .btn-grad{background:linear-gradient(120deg,var(--p1),var(--p2));color:#fff}
    .qrwrap{text-align:center;padding:10px 0}
    #qr-reader{border-radius:16px;overflow:hidden;margin:0 auto;max-width:340px}
    .hint{font-size:12px;color:#8996a8;margin-top:10px;line-height:1.6}
    .confirm{margin-top:16px;padding:16px;border-radius:16px;background:#f4faf7;border:1.5px solid #b9ecd4;display:none}
    .confirm.show{display:flex;gap:14px;align-items:center}
    .confirm .av{width:52px;height:52px;border-radius:50%;display:grid;place-items:center;color:#fff;font-weight:800;font-size:16px;flex:none}
    .confirm .info b{font-size:15px;display:block}
    .confirm .info small{color:#5f7767;font-size:12px}
    .submitbar{margin-top:14px;display:none}
    .submitbar.show{display:block}
    .submitbar button{width:100%;padding:15px;font-size:14px;border-radius:14px}
    .msg{margin-top:12px;padding:12px 14px;border-radius:12px;font-size:13px}
    .msg.err{background:#fff0f1;color:#c93443}
    .msg.info{background:#fff8e6;color:#8a6100}
    .footer-note{text-align:center;color:#a3adbd;font-size:11px;margin-top:26px}
    .footer-note a{color:var(--p1);text-decoration:none;font-weight:700}

    /* Overlay sukses + konfeti */
    .overlay{position:fixed;inset:0;background:rgba(10,20,40,.55);display:<?=$done?'flex':'none'?>;align-items:center;justify-content:center;z-index:200;padding:20px}
    canvas#confetti{position:fixed;inset:0;z-index:201;pointer-events:none}
    .success-card{position:relative;z-index:202;background:#fff;border-radius:26px;padding:38px 30px;max-width:360px;width:100%;text-align:center;box-shadow:0 30px 80px #00152d50;animation:pop .5s cubic-bezier(.26,1.4,.5,1)}
    @keyframes pop{0%{transform:scale(.6);opacity:0}70%{transform:scale(1.06)}100%{transform:scale(1);opacity:1}}
    .check-circle{width:88px;height:88px;border-radius:50%;background:linear-gradient(120deg,#22c55e,#4ade80);display:grid;place-items:center;margin:0 auto 18px;animation:bounce 1s ease infinite alternate;box-shadow:0 14px 30px #22c55e4d}
    @keyframes bounce{from{transform:translateY(0)}to{transform:translateY(-8px)}}
    .check-circle svg{width:44px;height:44px}
    .success-card h2{margin:0 0 6px;font-size:21px}
    .success-card .stt{display:inline-block;padding:5px 12px;border-radius:999px;font-size:11px;font-weight:800;margin:8px 0 10px}
    .success-card p.cheer{color:#64748b;font-size:13px;margin:6px 0 18px}
    .success-card .time{font-size:12px;color:#98a4b6}
    .success-card .close-btn{margin-top:18px;width:100%;padding:13px;border-radius:13px;border:0;background:#eef2f7;font-weight:800;cursor:pointer}

    @media(max-width:480px){.wrap{padding:16px 12px 50px}.hero-card h1{font-size:20px}}
    </style></head><body>
    <div class="wrap">
        <div class="topbar">
            <div class="brand"><span class="mark"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2" stroke="#fff" stroke-width="1.8"/><path d="M9 3h6v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V3z" fill="#fff"/><path d="M8.5 12.5l2.2 2.2L15.5 10" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span> <?=e($db['settings']['app_name'])?></div>
            <div class="clock"><span id="dateNow">-</span><b id="clockNow">--:--:--</b></div>
        </div>

        <div class="hero-card">
            <h1 id="greetText">● <?=e(greeting())?>!</h1>
            <p><?=e($db['settings']['school_name'])?> · Pilih nama kamu, ketik token, atau scan QR untuk absen.</p>
        </div>

        <div class="tabs">
            <div class="tab active" data-tab="nama">▤ Pilih Nama</div>
            <div class="tab" data-tab="token">⚿ Token</div>
            <div class="tab" data-tab="qr">◎ Scan QR</div>
        </div>

        <form method="post" id="selfForm">
            <input type="hidden" name="csrf" value="<?=e(csrf())?>">
            <input type="hidden" name="action" value="selfcheckin">
            <input type="hidden" name="person_id" id="f_person_id">
            <input type="hidden" name="method" id="f_method" value="Nama Sendiri">

            <div class="panel active" id="panel-nama">
                <input class="search" id="searchName" placeholder="⌕ Ketik nama atau kode kamu...">
                <div class="plist" id="listName"></div>
            </div>

            <div class="panel" id="panel-token">
                <div class="tokrow">
                    <input id="tokenInput" placeholder="Contoh: AD-STD001" autocapitalize="characters">
                    <button type="button" class="btn" onclick="lookupToken()">Cari</button>
                </div>
                <p class="hint">Token dapat dilihat pada kartu ID di menu Personel (khusus admin/operator) atau tanyakan ke petugas.</p>
            </div>

            <div class="panel" id="panel-qr">
                <div class="qrwrap">
                    <div id="qr-reader"></div>
                    <p class="hint" id="qrHint">Izinkan akses kamera, lalu arahkan ke QR pada kartu ID kamu.</p>
                </div>
            </div>

            <div class="confirm" id="confirmBox">
                <div class="av" id="confAv"></div>
                <div class="info"><b id="confName"></b><small id="confMeta"></small></div>
            </div>

            <?php if ($result && !$result['ok']): ?>
                <div class="msg <?=$result['type']==='done'?'info':'err'?>"><?=e($result['message'])?></div>
            <?php endif; ?>

            <div class="submitbar" id="submitBar">
                <button type="submit" class="btn btn-grad">✓ Absen Sekarang</button>
            </div>
        </form>

        <p class="footer-note">Petugas / Admin? <a href="?page=login">Masuk ke dashboard →</a></p>
    </div>

    <?php if ($done): ?>
    <div class="overlay" id="successOverlay">
        <canvas id="confetti"></canvas>
        <div class="success-card">
            <div class="check-circle"><svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
            <h2><?=$doneType==='checkout'?'Sampai jumpa lagi!':'Absen berhasil!'?></h2>
            <div><b><?=e($doneName)?></b></div>
            <?php if ($doneStatus): ?><span class="stt" style="background:<?=$doneStatus==='Terlambat'?'#fff3d9;color:#a66a00':'#e5f8ef;color:#087b4d'?>"><?=e($doneStatus)?></span><?php endif; ?>
            <p class="cheer"><?=e($cheer)?></p>
            <div class="time">Tercatat pukul <?=e($doneTime)?> · <?=e(date('d F Y'))?></div>
            <button class="close-btn" onclick="location.href='?page=selfabsen'">Selesai</button>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
    const PEOPLE = <?=$people_json?>;

    // Tab switching
    document.querySelectorAll('.tab').forEach(t=>t.addEventListener('click',()=>{
        document.querySelectorAll('.tab').forEach(x=>x.classList.remove('active'));
        document.querySelectorAll('.panel').forEach(x=>x.classList.remove('active'));
        t.classList.add('active');
        document.getElementById('panel-'+t.dataset.tab).classList.add('active');
        hideConfirm();
        if(t.dataset.tab==='qr') startScanner(); else stopScanner();
    }));

    function renderList(items){
        const box=document.getElementById('listName');
        box.innerHTML='';
        if(!items.length){box.innerHTML='<div class="hint" style="text-align:center;padding:14px">Nama tidak ditemukan.</div>';return;}
        items.forEach(p=>{
            const d=document.createElement('div');
            d.className='pitem';
            d.innerHTML=`<div class="av" style="background:${p.color}">${p.initials}</div><div><b>${p.name}</b><br><small>${p.code} · ${p.group}</small></div>`;
            d.onclick=()=>selectPerson(p,'Nama Sendiri');
            box.appendChild(d);
        });
    }
    renderList(PEOPLE);
    document.getElementById('searchName').addEventListener('input',e=>{
        const q=e.target.value.toLowerCase();
        renderList(PEOPLE.filter(p=>p.name.toLowerCase().includes(q)||p.code.toLowerCase().includes(q)||p.group.toLowerCase().includes(q)));
    });

    function lookupToken(){
        const v=document.getElementById('tokenInput').value.trim().toLowerCase();
        const p=PEOPLE.find(x=>x.token.toLowerCase()===v);
        if(p) selectPerson(p,'Token');
        else alert('Token tidak dikenali. Periksa kembali penulisannya.');
    }
    document.getElementById('tokenInput').addEventListener('keydown',e=>{ if(e.key==='Enter'){ e.preventDefault(); lookupToken(); }});

    function selectPerson(p,method){
        document.getElementById('f_person_id').value=p.id;
        document.getElementById('f_method').value=method;
        document.getElementById('confAv').style.background=p.color;
        document.getElementById('confAv').innerText=p.initials;
        document.getElementById('confName').innerText=p.name;
        document.getElementById('confMeta').innerText=p.code+' · '+p.group+' ('+method+')';
        document.getElementById('confirmBox').classList.add('show');
        document.getElementById('submitBar').classList.add('show');
        document.getElementById('confirmBox').scrollIntoView({behavior:'smooth',block:'center'});
    }
    function hideConfirm(){
        document.getElementById('confirmBox').classList.remove('show');
        document.getElementById('submitBar').classList.remove('show');
        document.getElementById('f_person_id').value='';
    }

    // Scanner QR (kamera)
    let scanner=null, scannerRunning=false;
    function startScanner(){
        if(scannerRunning) return;
        try{
            scanner=new Html5Qrcode('qr-reader');
            scanner.start({facingMode:'environment'},{fps:10,qrbox:220},decodedText=>{
                const p=PEOPLE.find(x=>x.token.toLowerCase()===decodedText.trim().toLowerCase());
                if(p){ selectPerson(p,'Scan QR'); document.getElementById('qrHint').innerText='✓ QR dikenali: '+p.name; stopScanner(); }
                else { document.getElementById('qrHint').innerText='QR tidak dikenali, coba lagi.'; }
            }, ()=>{}).then(()=>{scannerRunning=true;}).catch(()=>{
                document.getElementById('qrHint').innerText='Kamera tidak tersedia / izin ditolak. Gunakan tab Token sebagai gantinya.';
            });
        }catch(e){ document.getElementById('qrHint').innerText='Kamera tidak didukung di perangkat ini.'; }
    }
    function stopScanner(){ if(scanner && scannerRunning){ scanner.stop().then(()=>{scannerRunning=false;}).catch(()=>{}); } }

    // Jam & tanggal live
    function tick(){
        const now=new Date();
        document.getElementById('clockNow').innerText=now.toLocaleTimeString('id-ID',{hour12:false});
        document.getElementById('dateNow').innerText=now.toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long'});
    }
    tick(); setInterval(tick,1000);

    <?php if ($done): ?>
    // Konfeti sederhana pakai canvas, tanpa dependency eksternal
    (function(){
        const c=document.getElementById('confetti'); const ctx=c.getContext('2d');
        function resize(){c.width=innerWidth;c.height=innerHeight;} resize(); addEventListener('resize',resize);
        const colors=['#f43f5e','#fbbf24','#22c55e','#3b82f6','#a855f7','#06b6d4'];
        let pieces=Array.from({length:140},()=>({
            x:Math.random()*c.width, y:-20-Math.random()*c.height*.5,
            r:4+Math.random()*5, c:colors[Math.floor(Math.random()*colors.length)],
            vy:2+Math.random()*3.5, vx:-1.5+Math.random()*3, rot:Math.random()*360, vr:-6+Math.random()*12
        }));
        let frames=0;
        function loop(){
            ctx.clearRect(0,0,c.width,c.height);
            pieces.forEach(p=>{
                p.x+=p.vx; p.y+=p.vy; p.rot+=p.vr;
                ctx.save(); ctx.translate(p.x,p.y); ctx.rotate(p.rot*Math.PI/180);
                ctx.fillStyle=p.c; ctx.fillRect(-p.r/2,-p.r/2,p.r,p.r*1.6); ctx.restore();
            });
            frames++;
            if(frames<260) requestAnimationFrame(loop); else ctx.clearRect(0,0,c.width,c.height);
        }
        loop();
    })();
    <?php endif; ?>
    </script>
    </body></html><?php
    exit;
}

/* ================= AREA TERPROTEKSI (butuh login) ================= */

if (!user()) go('?page=login');
$page = $_GET['page'] ?? 'dashboard';
$allowed = ['dashboard','attendance','people','schedules','leaves','reports','announcements','users','logs','settings','profile','scan'];
if (!in_array($page, $allowed, true)) $page = 'dashboard';

/* ---- Aksi POST (admin/operator) ---- */
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $act = $_POST['action'] ?? '';

    if ($act === 'attendance') {
        $pid = (int)($_POST['person_id'] ?? 0);
        $date = $_POST['date'] ?? date('Y-m-d');
        $time = $_POST['time'] ?? date('H:i');
        $method = $_POST['method'] ?? 'Manual';
        $note = trim($_POST['note'] ?? '');
        $lat = trim($_POST['lat'] ?? ''); $lng = trim($_POST['lng'] ?? '');
        $r = do_attendance($db, $pid, $date, $time, $method, $note, $lat, $lng);
        if ($r['ok']) { log_action($db,'ABSENSI',$r['name'].' — '.$r['message']); save_db($db); flash('success', $r['name'].': '.$r['message']); }
        else { flash('danger', $r['message']); }
        go('?page=attendance');
    }

    if ($act === 'save_person') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'code'=>trim($_POST['code'] ?? ''), 'name'=>trim($_POST['name'] ?? ''),
            'type'=>$_POST['type'] ?? 'Siswa', 'group'=>trim($_POST['group'] ?? ''),
            'position'=>trim($_POST['position'] ?? ''), 'email'=>trim($_POST['email'] ?? ''),
            'phone'=>trim($_POST['phone'] ?? ''),
            'token'=>trim($_POST['token'] ?? '') ?: 'AD-'.strtoupper(bin2hex(random_bytes(3))),
            'avatar_color'=>trim($_POST['avatar_color'] ?? '') ?: '#2563eb',
            'active'=>1,
        ];
        if (!$data['code'] || !$data['name']) { flash('danger','Kode dan nama wajib diisi.'); go('?page=people'); }
        if ($id) {
            foreach ($db['people'] as &$p) if ((int)$p['id']===$id) { $p = array_merge($p,$data); break; }
            unset($p); $msg = 'Data personel diperbarui.';
        } else {
            $data['id'] = (count($db['people']) ? max(array_column($db['people'],'id')) : 0) + 1;
            $db['people'][] = $data; $msg = 'Personel baru ditambahkan.';
        }
        log_action($db,'PERSONEL',$msg.' '.$data['name']); save_db($db); flash('success',$msg); go('?page=people');
    }

    if ($act === 'delete_person' && is_admin()) {
        $id = (int)$_POST['id'];
        $db['people'] = array_values(array_filter($db['people'], fn($p)=>(int)$p['id']!==$id));
        log_action($db,'PERSONEL','Menghapus personel #'.$id); save_db($db); flash('success','Personel dihapus.'); go('?page=people');
    }

    if ($act === 'save_schedule') {
        $id = (int)($_POST['id'] ?? 0);
        $data = ['name'=>trim($_POST['name'] ?? ''),'group'=>trim($_POST['group'] ?? ''),'day'=>trim($_POST['day'] ?? 'Senin-Jumat'),'start'=>$_POST['start'] ?? '08:00','end'=>$_POST['end'] ?? '16:00'];
        if ($id) { foreach ($db['schedules'] as &$s) if ((int)$s['id']===$id) { $s = array_merge($s,$data); break; } unset($s); }
        else { $data['id'] = (count($db['schedules']) ? max(array_column($db['schedules'],'id')) : 0) + 1; $db['schedules'][] = $data; }
        save_db($db); flash('success','Jadwal disimpan.'); go('?page=schedules');
    }
    if ($act === 'delete_schedule' && is_admin()) {
        $id = (int)$_POST['id'];
        $db['schedules'] = array_values(array_filter($db['schedules'], fn($s)=>(int)$s['id']!==$id));
        save_db($db); flash('success','Jadwal dihapus.'); go('?page=schedules');
    }

    if ($act === 'save_leave') {
        $pid = (int)$_POST['person_id'];
        $db['leaves'][] = ['id'=>(count($db['leaves'])?max(array_column($db['leaves'],'id')):0)+1,'person_id'=>$pid,'date'=>$_POST['date'] ?? date('Y-m-d'),'type'=>$_POST['type'] ?? 'Izin','reason'=>trim($_POST['reason'] ?? ''),'status'=>'Menunggu','created_at'=>date('Y-m-d H:i')];
        save_db($db); flash('success','Pengajuan izin tersimpan.'); go('?page=leaves');
    }
    if ($act === 'leave_status') {
        $id = (int)$_POST['id']; $st = $_POST['status'];
        foreach ($db['leaves'] as &$l) if ((int)$l['id']===$id) $l['status']=$st; unset($l);
        save_db($db); flash('success','Status pengajuan diperbarui.'); go('?page=leaves');
    }

    if ($act === 'announcement') {
        $db['announcements'][] = ['id'=>(count($db['announcements'])?max(array_column($db['announcements'],'id')):0)+1,'title'=>trim($_POST['title']),'body'=>trim($_POST['body']),'date'=>date('Y-m-d'),'priority'=>$_POST['priority'] ?? 'Normal'];
        save_db($db); flash('success','Pengumuman diterbitkan.'); go('?page=announcements');
    }
    if ($act === 'delete_announcement' && is_admin()) {
        $id = (int)$_POST['id'];
        $db['announcements'] = array_values(array_filter($db['announcements'], fn($n)=>(int)$n['id']!==$id));
        save_db($db); flash('success','Pengumuman dihapus.'); go('?page=announcements');
    }

    if ($act === 'save_settings' && is_admin()) {
        $keys = ['app_name','school_name','timezone','work_start','work_end','late_tolerance','office_lat','office_lng','office_radius','accent'];
        foreach ($keys as $k) $db['settings'][$k] = trim($_POST[$k] ?? $db['settings'][$k] ?? '');
        date_default_timezone_set($db['settings']['timezone'] ?: 'Asia/Makassar');
        save_db($db); flash('success','Pengaturan berhasil disimpan.'); go('?page=settings');
    }

    if ($act === 'save_user' && is_admin()) {
        $id = (int)($_POST['id'] ?? 0);
        $data = ['username'=>trim($_POST['username']),'name'=>trim($_POST['name']),'role'=>$_POST['role'] ?? 'Operator','person_id'=>(int)($_POST['person_id'] ?? 0),'active'=>1];
        $pass = trim($_POST['password'] ?? '');
        if ($pass) $data['password'] = password_hash($pass, PASSWORD_DEFAULT);
        if ($id) { foreach ($db['users'] as &$u) if ((int)$u['id']===$id) { $u = array_merge($u,$data); break; } unset($u); }
        else { $data['id'] = (count($db['users'])?max(array_column($db['users'],'id')):0)+1; $data['password'] = password_hash($pass ?: 'operator123', PASSWORD_DEFAULT); $db['users'][] = $data; }
        save_db($db); flash('success','Pengguna disimpan.'); go('?page=users');
    }
    if ($act === 'delete_user' && is_admin()) {
        $id = (int)$_POST['id'];
        if ($id !== (int)(user()['id'] ?? 0)) { $db['users'] = array_values(array_filter($db['users'], fn($u)=>(int)$u['id']!==$id)); save_db($db); flash('success','Pengguna dihapus.'); }
        else { flash('danger','Tidak bisa menghapus akun yang sedang digunakan.'); }
        go('?page=users');
    }

    if ($act === 'backup') {
        $json = json_encode($db, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="absensi-backup-'.date('Ymd-His').'.json"');
        echo $json; exit;
    }
}

/* ---- Export CSV ---- */
if (isset($_GET['export']) && $_GET['export']==='attendance') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan-absensi-'.date('Ymd').'.csv');
    $out = fopen('php://output','w');
    fputcsv($out, ['Tanggal','Kode','Nama','Tipe','Grup','Check In','Check Out','Status','Metode','Catatan']);
    foreach ($db['attendance'] as $a) {
        $p = find_person($db, (int)$a['person_id']);
        fputcsv($out, [$a['date'], $p['code'] ?? '', $p['name'] ?? '', $p['type'] ?? '', $p['group'] ?? '', $a['check_in'], $a['check_out'], $a['status'], $a['method'], $a['note']]);
    }
    fclose($out); exit;
}

$flash = get_flash();
$today = date('Y-m-d');
$stats = [
    'total'=>count(array_filter($db['people'], fn($p)=>$p['active'])),
    'present'=>count_today($db,'Hadir'),
    'late'=>count_today($db,'Terlambat'),
    'leave'=>count_today($db,'Izin'),
];
if ($page==='dashboard') {
    $week = [];
    for ($i=6; $i>=0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days")); $week[$d] = 0;
        foreach ($db['attendance'] as $a) if ($a['date']===$d && in_array($a['status'], ['Hadir','Terlambat'], true)) $week[$d]++;
    }
}

/* ================= SHELL DASHBOARD (head/foot) ================= */

function render_head(string $title, array $db): void {
    $ac = accent_of($db);
    $accEntries = accent_palette();
    ?><!doctype html><html lang="id" data-theme="light"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=e($title)?> — <?=e($db['settings']['app_name'])?></title>
    <style>
    :root{
        --p1:<?=$ac['p1']?>;--p2:<?=$ac['p2']?>;--p1rgb:<?=$ac['p1rgb']?>;
        --navy:#0b1930;--bg:#f4f7fb;--line:#e4e9f1;--text:#12213a;--muted:#718096;--card:#fff;
        --green:#12a36a;--red:#e44755;--amber:#d99a14;--shadow:0 10px 30px rgba(18,52,93,.05);
    }
    html[data-theme="dark"]{
        --navy:#070f1f;--bg:#0e1626;--line:#22304a;--text:#e7edf7;--muted:#8ea0bd;--card:#141e33;--shadow:0 10px 30px rgba(0,0,0,.35);
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,ui-sans-serif,'Segoe UI',Arial,sans-serif;background:var(--bg);color:var(--text);font-size:14px;transition:background .2s,color .2s}
    .app{display:flex;min-height:100vh}
    .side{width:252px;background:var(--navy);color:#d8e2f1;padding:22px 15px;position:fixed;inset:0 auto 0 0;z-index:20;overflow-y:auto}
    .logo{height:56px;display:flex;align-items:center;gap:10px;padding:0 13px;font-weight:900;font-size:16px;color:white;letter-spacing:.2px}
    .logo-mark{width:35px;height:35px;border-radius:10px;background:linear-gradient(120deg,var(--p1),var(--p2));display:grid;place-items:center;box-shadow:0 8px 20px rgba(var(--p1rgb),.35)}
    .nav{margin-top:14px}
    .nav a{display:flex;align-items:center;gap:12px;color:#9fb0c9;text-decoration:none;padding:11px 13px;border-radius:10px;margin:3px 0;font-weight:600;font-size:13px}
    .nav a:hover,.nav a.active{background:linear-gradient(120deg,var(--p1),var(--p2));color:#fff}
    .nav .section{font-size:10px;text-transform:uppercase;letter-spacing:1.3px;color:#637894;padding:16px 13px 6px}
    .nav .kiosk{background:#ffffff10;border:1px dashed #ffffff30}
    .bottom{margin-top:16px;border-top:1px solid #ffffff12;padding-top:14px}
    .bottom a{display:block;color:#9fb0c9;text-decoration:none;padding:6px 4px;font-size:13px}
    .bottom .logout{color:#ff9da7;margin-top:4px}
    .main{margin-left:252px;width:calc(100% - 252px)}
    .top{min-height:74px;background:var(--card);border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 32px;position:sticky;top:0;z-index:10;flex-wrap:wrap;gap:10px}
    .search{width:min(300px,32vw);border:1px solid var(--line);background:var(--bg);border-radius:11px;padding:11px 13px;color:var(--muted)}
    .top-right{display:flex;align-items:center;gap:14px}
    .clockmini{text-align:right;font-size:11px;color:var(--muted)}
    .clockmini b{display:block;font-size:14px;color:var(--text);font-variant-numeric:tabular-nums}
    .themebtn{width:38px;height:38px;border-radius:10px;border:1px solid var(--line);background:var(--bg);cursor:pointer;font-size:15px;display:grid;place-items:center}
    .user{display:flex;align-items:center;gap:10px}
    .avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(120deg,var(--p1),var(--p2));color:#fff;display:grid;place-items:center;font-weight:800}
    .content{padding:30px 34px;max-width:1500px;margin:auto}
    .head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;gap:14px;flex-wrap:wrap}
    .head h1{font-size:27px;margin:0 0 6px;letter-spacing:-.7px}
    .head p{margin:0;color:var(--muted)}
    .actions{display:flex;gap:9px;flex-wrap:wrap}
    .btn{display:inline-flex;align-items:center;gap:7px;padding:10px 14px;border-radius:10px;border:1px solid var(--line);background:var(--card);color:var(--text);font-weight:750;text-decoration:none;cursor:pointer;font-size:13px}
    .btn.primary{background:linear-gradient(120deg,var(--p1),var(--p2));border-color:transparent;color:white}
    .btn.dark{background:var(--navy);border-color:var(--navy);color:white}
    .btn.danger{color:#c53644}
    .btn.small{padding:7px 10px;font-size:12px}
    .grid4{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
    .stat{border-radius:16px;padding:19px;box-shadow:var(--shadow);color:#fff;position:relative;overflow:hidden}
    .stat:after{content:'';position:absolute;width:110px;height:110px;border-radius:50%;background:#ffffff14;right:-30px;top:-30px}
    .stat.s1{background:linear-gradient(135deg,#2563eb,#38bdf8)}
    .stat.s2{background:linear-gradient(135deg,#059669,#34d399)}
    .stat.s3{background:linear-gradient(135deg,#ea580c,#fbbf24)}
    .stat.s4{background:linear-gradient(135deg,#7c3aed,#d946ef)}
    .stat .icon{width:36px;height:36px;border-radius:10px;background:#ffffff26;display:grid;place-items:center;font-size:16px;margin-bottom:14px;position:relative}
    .stat .num{font-size:26px;font-weight:850;position:relative}
    .stat .label{opacity:.92;font-size:12px;margin-top:3px;position:relative}
    .stat .trend{font-size:11px;margin-top:11px;opacity:.85;position:relative}
    .card{background:var(--card);border:1px solid var(--line);border-radius:15px;box-shadow:var(--shadow);overflow:hidden}
    .card-head{padding:16px 18px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px}
    .card-head h3{margin:0;font-size:15px}
    .card-body{padding:18px}
    .dashboard-grid{display:grid;grid-template-columns:1.45fr .85fr;gap:18px;margin-top:18px}
    .chart{height:225px;display:flex;align-items:flex-end;gap:12px;padding:20px 5px 8px}
    .bar-wrap{height:100%;flex:1;display:flex;align-items:flex-end;justify-content:center;gap:5px;position:relative}
    .bar{width:70%;max-width:30px;background:linear-gradient(180deg,var(--p2),var(--p1));border-radius:7px 7px 2px 2px;min-height:5px;transition:height .6s ease}
    .bar-label{position:absolute;bottom:-23px;font-size:10px;color:var(--muted)}
    .notice{padding:12px;border:1px solid var(--line);border-radius:11px;margin-bottom:10px}
    .notice strong{display:block;margin-bottom:4px}
    .notice small{color:var(--muted)}
    table{width:100%;border-collapse:collapse}
    th,td{text-align:left;padding:13px 14px;border-bottom:1px solid var(--line);font-size:12px}
    th{font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);background:var(--bg)}
    tr:hover td{background:rgba(var(--p1rgb),.035)}
    .status{display:inline-flex;padding:5px 9px;border-radius:999px;font-size:10px;font-weight:800}
    .status.Hadir,.status.Diterima,.status.Aktif{background:#e5f8ef;color:#087b4d}
    .status.Terlambat{background:#fff3d9;color:#a66a00}
    .status.Izin,.status.Menunggu{background:#eaf2ff;color:#2764ae}
    .status.Ditolak,.status.Alpa{background:#ffeaec;color:#b73544}
    .toolbar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:14px}
    .input,.select,textarea{padding:10px 12px;border:1px solid var(--line);border-radius:9px;background:var(--card);color:var(--text);outline:none;font:inherit}
    .input:focus,.select:focus,textarea:focus{border-color:var(--p1);box-shadow:0 0 0 3px rgba(var(--p1rgb),.12)}
    .input{min-width:200px}
    .form-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
    .form-group label{display:block;font-size:12px;font-weight:750;margin-bottom:6px}
    .form-group .input,.form-group .select,.form-group textarea{width:100%}
    .form-group.full{grid-column:1/-1}
    .swatches{display:flex;gap:8px;flex-wrap:wrap}
    .swatch{width:30px;height:30px;border-radius:50%;cursor:pointer;border:2px solid transparent}
    .swatch.sel{border-color:var(--text)}
    .modal{display:none;position:fixed;inset:0;background:#0a193050;z-index:100;align-items:center;justify-content:center;padding:20px}
    .modal.open{display:flex}
    .modal-box{width:min(650px,96vw);background:var(--card);border-radius:17px;box-shadow:0 30px 80px #00152d40;max-height:90vh;overflow:auto}
    .modal-box.wide{width:min(760px,96vw)}
    .modal-head{padding:18px 20px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center}
    .modal-body{padding:20px}
    .alert{padding:12px 14px;border-radius:10px;margin-bottom:18px;font-size:13px}
    .alert.success{background:#e9f9f2;color:#087b4d}
    .alert.danger{background:#ffedef;color:#b73544}
    .empty{text-align:center;color:var(--muted);padding:45px}
    .progress{height:8px;background:var(--line);border-radius:99px;overflow:hidden}
    .progress span{display:block;height:100%;background:linear-gradient(120deg,var(--p1),var(--p2));border-radius:99px}
    .mini-list{display:flex;flex-direction:column;gap:10px}
    .mini{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--line)}
    .mini:last-child{border:0}
    .idcard{width:320px;margin:0 auto;border-radius:20px;background:linear-gradient(150deg,var(--navy),var(--p1) 70%,var(--p2));color:#fff;padding:22px;position:relative;overflow:hidden}
    .idcard:after{content:'';position:absolute;width:150px;height:150px;border-radius:50%;background:#ffffff12;right:-50px;bottom:-50px}
    .idcard .brand{font-size:11px;letter-spacing:1.5px;text-transform:uppercase;opacity:.85}
    .idcard .idav{width:56px;height:56px;border-radius:50%;background:#ffffff22;display:grid;place-items:center;font-weight:800;font-size:19px;margin:14px 0 8px}
    .idcard .idname{font-size:17px;font-weight:800}
    .idcard .idmeta{font-size:11px;opacity:.85;margin-top:2px}
    #qrcanvas-holder{background:#fff;padding:10px;border-radius:12px;margin-top:14px;display:inline-block}
    .code{font-size:22px;font-weight:900;letter-spacing:2.5px;text-align:center;margin:10px 0}
    .footer{padding:25px 0;color:var(--muted);font-size:11px;text-align:center}
    .mobile-menu{display:none}
    @media(max-width:1000px){.grid4{grid-template-columns:repeat(2,1fr)}.dashboard-grid{grid-template-columns:1fr}.side{width:220px}.main{margin-left:220px;width:calc(100% - 220px)}}
    @media(max-width:720px){.side{transform:translateX(-100%);transition:.2s}.side.open{transform:none}.main{margin-left:0;width:100%}.mobile-menu{display:block;border:0;background:none;font-size:22px;color:var(--text)}.top{padding:0 16px}.search{display:none}.content{padding:20px 15px}.grid4{grid-template-columns:1fr 1fr}.form-grid{grid-template-columns:1fr}.head{gap:12px;flex-direction:column}.actions{width:100%}.dashboard-grid{grid-template-columns:1fr}.table-wrap{overflow:auto}.top-right{gap:8px}.clockmini{display:none}}
    </style></head><body><div class="app">
    <aside class="side" id="side">
        <div class="logo"><span class="logo-mark"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2" stroke="#fff" stroke-width="1.8"/><path d="M9 3h6v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V3z" fill="#fff"/><path d="M8.5 12.5l2.2 2.2L15.5 10" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span> <?=e(strtoupper($db['settings']['app_name']))?></div>
        <nav class="nav">
            <div class="section">Utama</div>
            <a href="?page=dashboard" class="<?=$GLOBALS['page']==='dashboard'?'active':''?>">⌂ <span>Dashboard</span></a>
            <a href="?page=attendance" class="<?=$GLOBALS['page']==='attendance'?'active':''?>">◷ <span>Absensi</span></a>
            <a href="?page=scan" class="<?=$GLOBALS['page']==='scan'?'active':''?>">▣ <span>Scan / Token</span></a>
            <a href="?page=selfabsen" target="_blank" class="kiosk">◎ <span>Buka Absen Mandiri ↗</span></a>
            <div class="section">Manajemen</div>
            <a href="?page=people" class="<?=$GLOBALS['page']==='people'?'active':''?>">♙ <span>Personel & Kartu ID</span></a>
            <a href="?page=schedules" class="<?=$GLOBALS['page']==='schedules'?'active':''?>">▦ <span>Jadwal</span></a>
            <a href="?page=leaves" class="<?=$GLOBALS['page']==='leaves'?'active':''?>">✓ <span>Izin & Cuti</span></a>
            <a href="?page=announcements" class="<?=$GLOBALS['page']==='announcements'?'active':''?>">◉ <span>Pengumuman</span></a>
            <div class="section">Analitik</div>
            <a href="?page=reports" class="<?=$GLOBALS['page']==='reports'?'active':''?>">▤ <span>Laporan</span></a>
            <a href="?page=logs" class="<?=$GLOBALS['page']==='logs'?'active':''?>">⌁ <span>Aktivitas</span></a>
            <?php if (is_admin()): ?>
            <div class="section">Sistem</div>
            <a href="?page=users" class="<?=$GLOBALS['page']==='users'?'active':''?>">♧ <span>Pengguna</span></a>
            <a href="?page=settings" class="<?=$GLOBALS['page']==='settings'?'active':''?>">⚙ <span>Pengaturan</span></a>
            <?php endif; ?>
        </nav>
        <div class="bottom">
            <a href="?page=profile">◉ <?=e(user()['name'])?></a>
            <a href="?logout=1" class="logout">↪ Keluar</a>
        </div>
    </aside>
    <main class="main">
        <header class="top">
            <div style="display:flex;align-items:center;gap:14px">
                <button class="mobile-menu" onclick="document.getElementById('side').classList.toggle('open')">☰</button>
                <input class="search" placeholder="⌕  Cari menu, personel, kode..." onkeydown="if(event.key==='Enter') location='?page=people&q='+encodeURIComponent(this.value)">
            </div>
            <div class="top-right">
                <div class="clockmini"><span id="hClock">--:--:--</span><b id="hDate">-</b></div>
                <button class="themebtn" id="themeToggle" title="Ganti mode gelap/terang">☾</button>
                <div class="user"><div class="avatar"><?=e(strtoupper(substr(user()['name'],0,1)))?></div><div><b style="font-size:12px"><?=e(user()['name'])?></b><div style="font-size:10px;color:var(--muted)"><?=e(user()['role'])?></div></div></div>
            </div>
        </header>
        <div class="content">
        <?php $__flash = $GLOBALS['flash'] ?? null; if ($__flash): ?><div class="alert <?=$__flash['type']==='success'?'success':'danger'?>"><?=e($__flash['msg'])?></div><?php endif; ?>
    <?php
}

function render_foot(): void {
    ?></div></main></div>
    <script>
    function modal(id,open=true){const el=document.getElementById(id);if(el)el.classList.toggle('open',open)}
    function confirmDelete(form,msg){if(confirm(msg))form.submit()}
    function filterTable(input,id){const q=input.value.toLowerCase();document.querySelectorAll('#'+id+' tbody tr').forEach(r=>r.style.display=r.innerText.toLowerCase().includes(q)?'':'none')}
    function filterStatus(select,id){const q=select.value;document.querySelectorAll('#'+id+' tbody tr').forEach(r=>r.style.display=!q||r.innerText.includes(q)?'':'none')}
    function getLocation(btn){if(!navigator.geolocation){alert('Browser tidak mendukung GPS.');return}btn.innerText='Mengambil lokasi...';navigator.geolocation.getCurrentPosition(pos=>{const form=btn.closest('form');form.querySelector('[name=lat]').value=pos.coords.latitude;form.querySelector('[name=lng]').value=pos.coords.longitude;btn.innerText='✓ Lokasi tersimpan'},()=>{btn.innerText='⌖ GPS gagal; isi manual';alert('Izin lokasi ditolak atau lokasi tidak tersedia.')})}
    document.querySelectorAll('.modal').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open')}));
    function pickSwatch(el,input){document.querySelectorAll('.swatches .swatch').forEach(s=>s.classList.remove('sel'));el.classList.add('sel');document.getElementById(input).value=el.dataset.color;}

    // Jam live di topbar
    function hTick(){const n=new Date();const c=document.getElementById('hClock');const d=document.getElementById('hDate');if(c){c.innerText=n.toLocaleTimeString('id-ID',{hour12:false});d.innerText=n.toLocaleDateString('id-ID',{weekday:'short',day:'numeric',month:'short'});}}
    hTick();setInterval(hTick,1000);

    // Mode gelap
    (function(){
        const root=document.documentElement;
        const btn=document.getElementById('themeToggle');
        const saved=localStorage.getItem('ad_theme')||'light';
        root.setAttribute('data-theme',saved);
        if(btn) btn.innerText = saved==='dark' ? '☼' : '☾';
        if(btn) btn.addEventListener('click',()=>{
            const cur=root.getAttribute('data-theme')==='dark'?'light':'dark';
            root.setAttribute('data-theme',cur);
            localStorage.setItem('ad_theme',cur);
            btn.innerText = cur==='dark' ? '☼' : '☾';
        });
    })();
    </script>
    </body></html><?php
}

/* ================= RENDER HALAMAN ================= */

render_head(page_title($page), $db);

if ($page==='dashboard'): ?>
<div class="head">
    <div><h1><?=e(greeting())?>, <?=e(explode(' ', user()['name'])[0])?> ●</h1><p>Ringkasan kehadiran hari ini · <?=date('d F Y')?></p></div>
    <div class="actions"><a class="btn" href="?page=reports">Lihat laporan</a><a class="btn primary" href="?page=attendance">+ Catat absensi</a></div>
</div>
<div class="grid4">
    <div class="stat s1"><div class="icon">♙</div><div class="num"><?=number_format($stats['total'])?></div><div class="label">Total personel aktif</div><div class="trend">↑ data terdaftar</div></div>
    <div class="stat s2"><div class="icon">✓</div><div class="num"><?=number_format($stats['present'])?></div><div class="label">Hadir hari ini</div><div class="trend">● kehadiran tercatat</div></div>
    <div class="stat s3"><div class="icon">◷</div><div class="num"><?=number_format($stats['late'])?></div><div class="label">Terlambat</div><div class="trend">● perlu perhatian</div></div>
    <div class="stat s4"><div class="icon">✉</div><div class="num"><?=number_format($stats['leave'])?></div><div class="label">Izin hari ini</div><div class="trend">● pengajuan</div></div>
</div>
<div class="dashboard-grid">
    <div class="card"><div class="card-head"><h3>Tren kehadiran 7 hari</h3><span style="font-size:11px;color:var(--muted)">Jumlah hadir</span></div>
        <div class="card-body"><div class="chart"><?php $max=max(1,max($week)); foreach ($week as $d=>$n): ?>
            <div class="bar-wrap"><div class="bar" style="height:<?=max(5,($n/$max)*82)?>%" title="<?=$n?> hadir"></div><div class="bar-label"><?=date('D',strtotime($d))?></div></div>
        <?php endforeach; ?></div></div>
    </div>
    <div class="card"><div class="card-head"><h3>Pengumuman terbaru</h3><a href="?page=announcements" style="font-size:11px;color:var(--p1)">Lihat semua</a></div>
        <div class="card-body"><?php foreach (array_reverse(array_slice($db['announcements'],-4)) as $n): ?>
            <div class="notice"><strong><?=e($n['title'])?></strong><small><?=e($n['body'])?></small><div style="margin-top:7px;font-size:10px;color:var(--muted)"><?=e($n['date'])?> · <?=e($n['priority'])?></div></div>
        <?php endforeach; ?></div>
    </div>
</div>
<div class="card" style="margin-top:18px">
    <div class="card-head"><h3>Absensi terbaru</h3><a class="btn small" href="?page=attendance">Kelola</a></div>
    <div class="table-wrap"><table><thead><tr><th>Personel</th><th>Grup</th><th>Check-in</th><th>Check-out</th><th>Status</th><th>Metode</th></tr></thead><tbody>
    <?php $rows=array_reverse($db['attendance']); $shown=0; foreach ($rows as $a) { if ($a['date']!==$today) continue; $p=find_person($db,(int)$a['person_id']); if (!$p) continue; if ($shown++>=6) break; ?>
        <tr><td><b><?=e($p['name'])?></b><br><small style="color:var(--muted)"><?=e($p['code'])?></small></td><td><?=e($p['group'])?></td><td><?=e($a['check_in']?:'—')?></td><td><?=e($a['check_out']?:'—')?></td><td><span class="status <?=e($a['status'])?>"><?=e($a['status'])?></span></td><td><?=e($a['method'])?></td></tr>
    <?php } if (!$shown): ?><tr><td colspan="6" class="empty">Belum ada absensi hari ini.</td></tr><?php endif; ?>
    </tbody></table></div>
</div>

<?php elseif ($page==='attendance'): ?>
<div class="head"><div><h1>Absensi</h1><p>Catat check-in, check-out, status dan lokasi secara praktis.</p></div><div class="actions"><a class="btn" href="?page=scan">▣ Scan / Token</a><button class="btn primary" onclick="modal('attModal')">+ Catat absensi</button></div></div>
<div class="card"><div class="card-head"><h3>Rekap hari ini</h3><div style="font-size:11px;color:var(--muted)"><?=date('d F Y')?></div></div>
<div class="toolbar" style="padding:14px 18px 0"><input class="input" placeholder="Cari nama..." oninput="filterTable(this,'attTable')"><select class="select" onchange="filterStatus(this,'attTable')"><option value="">Semua status</option><option>Hadir</option><option>Terlambat</option><option>Izin</option><option>Alpa</option></select><a class="btn" href="?export=attendance">↓ Export CSV</a></div>
<div class="table-wrap"><table id="attTable"><thead><tr><th>Personel</th><th>Grup</th><th>Check-in</th><th>Check-out</th><th>Status</th><th>Metode</th><th>Catatan</th></tr></thead><tbody>
<?php foreach (array_reverse($db['attendance']) as $a) { if ($a['date']!==$today) continue; $p=find_person($db,(int)$a['person_id']); if (!$p) continue; ?>
    <tr><td><b><?=e($p['name'])?></b><br><small style="color:var(--muted)"><?=e($p['code'])?></small></td><td><?=e($p['group'])?></td><td><?=e($a['check_in']?:'—')?></td><td><?=e($a['check_out']?:'—')?></td><td><span class="status <?=e($a['status'])?>"><?=e($a['status'])?></span></td><td><?=e($a['method'])?></td><td><?=e($a['note']?:'—')?></td></tr>
<?php } ?></tbody></table></div></div>
<div class="modal" id="attModal"><div class="modal-box"><div class="modal-head"><b>Catat absensi</b><button class="btn small" onclick="modal('attModal',false)">×</button></div>
<div class="modal-body"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="attendance">
<div class="form-grid">
<div class="form-group full"><label>Personel</label><select class="select" name="person_id" required><?php foreach ($db['people'] as $p): ?><option value="<?=$p['id']?>"><?=e($p['code'].' — '.$p['name'].' · '.$p['group'])?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Tanggal</label><input class="input" type="date" name="date" value="<?=date('Y-m-d')?>"></div>
<div class="form-group"><label>Jam</label><input class="input" type="time" name="time" value="<?=date('H:i')?>"></div>
<div class="form-group"><label>Metode</label><select class="select" name="method"><option>Dashboard</option><option>QR / Token</option><option>Mobile</option><option>Fingerprint</option></select></div>
<div class="form-group"><label>Lokasi</label><button type="button" class="btn" onclick="getLocation(this)">⌖ Ambil lokasi GPS</button><input type="hidden" name="lat"><input type="hidden" name="lng"></div>
<div class="form-group full"><label>Catatan</label><textarea name="note" rows="3" placeholder="Opsional"></textarea></div>
</div><button class="btn primary" style="margin-top:18px">Simpan absensi</button></form></div></div></div>

<?php elseif ($page==='scan'): ?>
<div class="head"><div><h1>Scan / Token Operator</h1><p>Mode cepat untuk operator: ketik atau tempel token personel untuk check-in/out.</p></div></div>
<div class="dashboard-grid">
<div class="card"><div class="card-head"><h3>Check-in cepat</h3></div><div class="card-body">
<form method="post" id="scanForm"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="attendance"><input type="hidden" name="person_id" id="scanPerson"><input type="hidden" name="method" value="QR / Token"><input type="hidden" name="date" value="<?=date('Y-m-d')?>"><input type="hidden" name="time" value="<?=date('H:i')?>">
<div style="max-width:280px;margin:10px auto 20px;text-align:center"><div id="qrcanvas-holder"><div id="scanQr"></div></div><div class="code" id="tokenPreview">AD-EMP001</div></div>
<input class="input" style="width:100%" id="token" name="token_fake" placeholder="Contoh: AD-EMP001" oninput="findToken(this.value)">
<div id="scanResult" style="margin-top:10px;color:var(--muted)"></div>
<button class="btn primary" style="width:100%;margin-top:10px" type="button" onclick="submitScan()">✓ Check-in / Check-out sekarang</button>
</form></div></div>
<div class="card"><div class="card-head"><h3>Token personel</h3></div><div class="card-body"><div class="mini-list">
<?php foreach ($db['people'] as $p): ?><div class="mini"><div><b><?=e($p['name'])?></b><div style="font-size:10px;color:var(--muted)"><?=e($p['code'].' · '.$p['group'])?></div></div><button class="btn small" onclick="useToken('<?=e($p['token'])?>',<?=$p['id']?>)"><?=e($p['token'])?></button></div><?php endforeach; ?>
</div></div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
const tokens=<?=json_encode(array_map(fn($p)=>['id'=>$p['id'],'token'=>$p['token'],'name'=>$p['name']],$db['people']))?>;
let scanQrObj=new QRCode(document.getElementById('scanQr'),{text:'AD-EMP001',width:150,height:150});
function useToken(t,id){document.getElementById('token').value=t;document.getElementById('scanPerson').value=id;document.getElementById('tokenPreview').innerText=t;document.getElementById('scanResult').innerHTML='✓ <b>'+tokens.find(x=>x.id===id).name+'</b> dikenali.';scanQrObj.clear();scanQrObj.makeCode(t);}
function findToken(v){let x=tokens.find(x=>x.token.toLowerCase()===v.trim().toLowerCase());document.getElementById('scanPerson').value=x?x.id:'';document.getElementById('tokenPreview').innerText=v||'AD-EMP001';document.getElementById('scanResult').innerHTML=x?'✓ <b>'+x.name+'</b> dikenali.':'Token belum dikenali.';scanQrObj.clear();scanQrObj.makeCode(v||'AD-EMP001');}
function submitScan(){if(!document.getElementById('scanPerson').value){alert('Masukkan token yang valid.');return}document.getElementById('scanForm').submit()}
</script>

<?php elseif ($page==='people'): $q = trim($_GET['q'] ?? ''); $edit = null; if (isset($_GET['edit'])) $edit = find_person($db,(int)$_GET['edit']); $card = null; if (isset($_GET['card'])) $card = find_person($db,(int)$_GET['card']); $swatches=['#2563eb','#059669','#7c3aed','#e11d48','#ea580c','#0891b2','#65a30d','#c026d3']; ?>
<div class="head"><div><h1>Data Personel</h1><p>Kelola siswa, guru, dan pegawai — lengkap dengan token & kartu ID QR.</p></div><button class="btn primary" onclick="modal('personModal')">+ Tambah personel</button></div>
<div class="card"><div class="toolbar" style="padding:16px 18px 0"><form><input type="hidden" name="page" value="people"><input class="input" name="q" value="<?=e($q)?>" placeholder="Cari nama, kode, grup..."><button class="btn">Cari</button></form><span style="margin-left:auto;color:var(--muted);font-size:12px"><?=count($db['people'])?> personel</span></div>
<div class="table-wrap"><table><thead><tr><th>Personel</th><th>Tipe</th><th>Grup / Departemen</th><th>Jabatan</th><th>Kontak</th><th>Token</th><th>Aksi</th></tr></thead><tbody>
<?php $n=0; foreach ($db['people'] as $p) { $hay=strtolower(implode(' ',array_map('strval',$p))); if ($q && strpos($hay,strtolower($q))===false) continue; $n++; ?>
<tr><td style="display:flex;align-items:center;gap:10px"><div class="avatar" style="width:32px;height:32px;font-size:12px;background:<?=e($p['avatar_color']??'#2563eb')?>"><?=e(initials($p['name']))?></div><div><b><?=e($p['name'])?></b><br><small style="color:var(--muted)"><?=e($p['code'])?></small></div></td><td><?=e($p['type'])?></td><td><?=e($p['group'])?></td><td><?=e($p['position'])?></td><td><?=e($p['phone'])?><br><small><?=e($p['email'])?></small></td><td><code><?=e($p['token'])?></code></td>
<td><a class="btn small" href="?page=people&card=<?=$p['id']?>">▤ Kartu</a> <a class="btn small" href="?page=people&edit=<?=$p['id']?>">Edit</a> <?php if (is_admin()): ?><form style="display:inline" method="post" onsubmit="return confirm('Hapus personel ini?')"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="delete_person"><input type="hidden" name="id" value="<?=$p['id']?>"><button class="btn small danger">Hapus</button></form><?php endif; ?></td></tr>
<?php } if (!$n): ?><tr><td colspan="7" class="empty">Data tidak ditemukan.</td></tr><?php endif; ?>
</tbody></table></div></div>

<div class="modal <?=$edit?'open':''?>" id="personModal"><div class="modal-box"><div class="modal-head"><b><?=$edit?'Edit personel':'Tambah personel'?></b><button class="btn small" onclick="modal('personModal',false)">×</button></div>
<div class="modal-body"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="save_person"><input type="hidden" name="id" value="<?=$edit['id']??0?>"><input type="hidden" name="avatar_color" id="avatarColorInput" value="<?=e($edit['avatar_color']??'#2563eb')?>">
<div class="form-grid">
<div class="form-group"><label>Kode</label><input class="input" name="code" required value="<?=e($edit['code']??'')?>" placeholder="STD005 / EMP005"></div>
<div class="form-group"><label>Nama lengkap</label><input class="input" name="name" required value="<?=e($edit['name']??'')?>"></div>
<div class="form-group"><label>Tipe</label><select class="select" name="type"><option <?=($edit['type']??'')==='Siswa'?'selected':''?>>Siswa</option><option <?=($edit['type']??'')==='Pegawai'?'selected':''?>>Pegawai</option></select></div>
<div class="form-group"><label>Grup / Departemen</label><input class="input" name="group" value="<?=e($edit['group']??'')?>" placeholder="XII RPL 1"></div>
<div class="form-group"><label>Jabatan</label><input class="input" name="position" value="<?=e($edit['position']??'')?>"></div>
<div class="form-group"><label>No. HP</label><input class="input" name="phone" value="<?=e($edit['phone']??'')?>"></div>
<div class="form-group"><label>Email</label><input class="input" name="email" type="email" value="<?=e($edit['email']??'')?>"></div>
<div class="form-group"><label>Token absensi</label><input class="input" name="token" value="<?=e($edit['token']??'')?>" placeholder="Otomatis jika kosong"></div>
<div class="form-group full"><label>Warna avatar</label><div class="swatches">
<?php foreach ($swatches as $c): ?><div class="swatch <?=($edit['avatar_color']??'#2563eb')===$c?'sel':''?>" style="background:<?=$c?>" data-color="<?=$c?>" onclick="pickSwatch(this,'avatarColorInput')"></div><?php endforeach; ?>
</div></div>
</div><button class="btn primary" style="margin-top:18px">Simpan data</button></form></div></div></div>

<?php if ($card): ?>
<div class="modal open" id="cardModal"><div class="modal-box"><div class="modal-head"><b>Kartu ID Personel</b><button class="btn small" onclick="location.href='?page=people'">×</button></div>
<div class="modal-body" style="text-align:center">
<div class="idcard"><div class="brand"><?=e($db['settings']['school_name'])?></div><div class="idav" style="background:<?=e($card['avatar_color']??'#2563eb')?>"><?=e(initials($card['name']))?></div><div class="idname"><?=e($card['name'])?></div><div class="idmeta"><?=e($card['code'])?> · <?=e($card['type'])?></div><div class="idmeta"><?=e($card['group'])?> <?=$card['position']?' · '.e($card['position']):''?></div></div>
<div id="idQr" style="margin:16px 0 6px;display:flex;justify-content:center"></div>
<div style="font-size:12px;color:var(--muted)">Token: <b><?=e($card['token'])?></b> — scan QR ini di halaman <b>Absen Mandiri</b></div>
<button class="btn primary" style="margin-top:16px" onclick="window.print()">⎙ Cetak Kartu</button>
</div></div></div>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById('idQr'),{text:'<?=e($card['token'])?>',width:170,height:170});</script>
<?php endif; ?>

<?php elseif ($page==='schedules'): ?>
<div class="head"><div><h1>Jadwal Kehadiran</h1><p>Atur jam kerja atau jam sekolah untuk penentuan status terlambat.</p></div><button class="btn primary" onclick="modal('scheduleModal')">+ Tambah jadwal</button></div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>Nama jadwal</th><th>Grup</th><th>Hari</th><th>Jam masuk</th><th>Jam pulang</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($db['schedules'] as $s): ?><tr><td><b><?=e($s['name'])?></b></td><td><?=e($s['group'])?></td><td><?=e($s['day'])?></td><td><?=e($s['start'])?></td><td><?=e($s['end'])?></td><td><?php if (is_admin()): ?><form method="post" onsubmit="return confirm('Hapus jadwal ini?')"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="delete_schedule"><input type="hidden" name="id" value="<?=$s['id']?>"><button class="btn small danger">Hapus</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<div class="modal" id="scheduleModal"><div class="modal-box"><div class="modal-head"><b>Tambah jadwal</b><button class="btn small" onclick="modal('scheduleModal',false)">×</button></div><div class="modal-body"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="save_schedule"><div class="form-grid"><div class="form-group"><label>Nama</label><input class="input" name="name" required></div><div class="form-group"><label>Grup</label><input class="input" name="group" required></div><div class="form-group"><label>Hari</label><input class="input" name="day" value="Senin-Jumat"></div><div class="form-group"><label>Jam masuk</label><input class="input" type="time" name="start" value="08:00"></div><div class="form-group"><label>Jam pulang</label><input class="input" type="time" name="end" value="16:00"></div></div><button class="btn primary">Simpan jadwal</button></form></div></div></div>

<?php elseif ($page==='leaves'): ?>
<div class="head"><div><h1>Izin & Cuti</h1><p>Kelola pengajuan izin, sakit, cuti dan status persetujuannya.</p></div><button class="btn primary" onclick="modal('leaveModal')">+ Ajukan izin</button></div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>Personel</th><th>Tanggal</th><th>Jenis</th><th>Alasan</th><th>Dibuat</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach (array_reverse($db['leaves']) as $l): ?><tr><td><b><?=e(person_name($db,(int)$l['person_id']))?></b></td><td><?=e($l['date'])?></td><td><?=e($l['type'])?></td><td><?=e($l['reason'])?></td><td><?=e($l['created_at'])?></td><td><span class="status <?=e($l['status'])?>"><?=e($l['status'])?></span></td>
<td><?php if ($l['status']==='Menunggu'): ?><form method="post" style="display:inline"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="leave_status"><input type="hidden" name="id" value="<?=$l['id']?>"><input type="hidden" name="status" value="Diterima"><button class="btn small">Terima</button></form> <form method="post" style="display:inline"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="leave_status"><input type="hidden" name="id" value="<?=$l['id']?>"><input type="hidden" name="status" value="Ditolak"><button class="btn small danger">Tolak</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<div class="modal" id="leaveModal"><div class="modal-box"><div class="modal-head"><b>Ajukan izin / cuti</b><button class="btn small" onclick="modal('leaveModal',false)">×</button></div><div class="modal-body"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="save_leave"><div class="form-grid"><div class="form-group full"><label>Personel</label><select class="select" name="person_id"><?php foreach ($db['people'] as $p): ?><option value="<?=$p['id']?>"><?=e($p['name'].' · '.$p['group'])?></option><?php endforeach; ?></select></div><div class="form-group"><label>Tanggal</label><input class="input" type="date" name="date" value="<?=date('Y-m-d')?>"></div><div class="form-group"><label>Jenis</label><select class="select" name="type"><option>Izin</option><option>Sakit</option><option>Cuti</option><option>Dinas</option></select></div><div class="form-group full"><label>Alasan</label><textarea name="reason" rows="4" required></textarea></div></div><button class="btn primary">Kirim pengajuan</button></form></div></div></div>

<?php elseif ($page==='reports'): ?>
<div class="head"><div><h1>Laporan & Analitik</h1><p>Rekap kehadiran yang siap dicetak atau diekspor ke CSV.</p></div><div class="actions"><a class="btn" href="?export=attendance">↓ Export CSV</a><button class="btn primary" onclick="window.print()">⎙ Cetak</button></div></div>
<div class="grid4">
<div class="stat s1"><div class="icon">✓</div><div class="num"><?=count($db['attendance'])?></div><div class="label">Total catatan absensi</div></div>
<div class="stat s2"><div class="icon">♙</div><div class="num"><?=count($db['people'])?></div><div class="label">Personel terdaftar</div></div>
<div class="stat s3"><div class="icon">◷</div><div class="num"><?=count(array_filter($db['attendance'],fn($a)=>$a['status']==='Terlambat'))?></div><div class="label">Total terlambat</div></div>
<div class="stat s4"><div class="icon">✉</div><div class="num"><?=count($db['leaves'])?></div><div class="label">Pengajuan izin</div></div>
</div>
<div class="card" style="margin-top:18px"><div class="card-head"><h3>Rekap semua absensi</h3></div><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Personel</th><th>Grup</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead><tbody>
<?php foreach (array_reverse($db['attendance']) as $a): $p=find_person($db,(int)$a['person_id']); ?><tr><td><?=e($a['date'])?></td><td><?=e($p['name']??'-')?></td><td><?=e($p['group']??'-')?></td><td><?=e($a['check_in'])?></td><td><?=e($a['check_out']?:'—')?></td><td><span class="status <?=e($a['status'])?>"><?=e($a['status'])?></span></td></tr><?php endforeach; ?>
</tbody></table></div></div>

<?php elseif ($page==='announcements'): ?>
<div class="head"><div><h1>Pengumuman</h1><p>Bagikan informasi penting ke seluruh pengguna sistem.</p></div><button class="btn primary" onclick="modal('announceModal')">+ Buat pengumuman</button></div>
<div class="dashboard-grid"><div class="card"><div class="card-head"><h3>Daftar pengumuman</h3></div><div class="card-body">
<?php foreach (array_reverse($db['announcements']) as $n): ?><div class="notice"><div style="display:flex;justify-content:space-between;gap:10px"><strong><?=e($n['title'])?></strong><span class="status <?=e($n['priority']==='Penting'?'Terlambat':'Hadir')?>"><?=e($n['priority'])?></span></div><div style="color:var(--muted);line-height:1.6"><?=nl2br(e($n['body']))?></div><small><?=e($n['date'])?></small><?php if (is_admin()): ?> · <form method="post" style="display:inline" onsubmit="return confirm('Hapus pengumuman ini?')"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="delete_announcement"><input type="hidden" name="id" value="<?=$n['id']?>"><button class="btn small danger" style="padding:2px 8px">Hapus</button></form><?php endif; ?></div><?php endforeach; ?>
</div></div><div class="card"><div class="card-head"><h3>Ide penggunaan</h3></div><div class="card-body"><div class="notice"><strong>▲ Pengumuman sekolah</strong><small>Ujian, kegiatan, upacara, rapat, atau perubahan jadwal.</small></div><div class="notice"><strong>◈ Pengingat absensi</strong><small>Ingatkan pengguna untuk check-in sebelum jam masuk.</small></div><div class="notice"><strong>◆ Informasi kantor</strong><small>Jadwal meeting, kebijakan, dan agenda tim.</small></div></div></div></div>
<div class="modal" id="announceModal"><div class="modal-box"><div class="modal-head"><b>Buat pengumuman</b><button class="btn small" onclick="modal('announceModal',false)">×</button></div><div class="modal-body"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="announcement"><div class="form-group"><label>Judul</label><input class="input" style="width:100%" name="title" required></div><div class="form-group" style="margin-top:14px"><label>Prioritas</label><select class="select" name="priority"><option>Normal</option><option>Penting</option></select></div><div class="form-group" style="margin-top:14px"><label>Isi</label><textarea name="body" rows="5" style="width:100%" required></textarea></div><button class="btn primary">Terbitkan</button></form></div></div></div>

<?php elseif ($page==='users'): ?><?php if (!is_admin()): ?><div class="empty">Akses hanya untuk Admin.</div><?php else: ?>
<div class="head"><div><h1>Pengguna Sistem</h1><p>Atur akun dan hak akses operator/admin.</p></div><button class="btn primary" onclick="modal('userModal')">+ Tambah pengguna</button></div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Personel terkait</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($db['users'] as $u): ?><tr><td><b><?=e($u['name'])?></b></td><td><?=e($u['username'])?></td><td><?=e($u['role'])?></td><td><?=e(person_name($db,(int)$u['person_id']))?></td><td><span class="status Aktif">Aktif</span></td><td><form method="post" onsubmit="return confirm('Hapus pengguna ini?')"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="delete_user"><input type="hidden" name="id" value="<?=$u['id']?>"><button class="btn small danger">Hapus</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<div class="modal" id="userModal"><div class="modal-box"><div class="modal-head"><b>Tambah pengguna</b><button class="btn small" onclick="modal('userModal',false)">×</button></div><div class="modal-body"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="save_user"><div class="form-grid"><div class="form-group"><label>Nama</label><input class="input" name="name" required></div><div class="form-group"><label>Username</label><input class="input" name="username" required></div><div class="form-group"><label>Password</label><input class="input" name="password" type="password" required></div><div class="form-group"><label>Role</label><select class="select" name="role"><option>Operator</option><option>Admin</option></select></div><div class="form-group full"><label>Personel terkait</label><select class="select" name="person_id"><?php foreach ($db['people'] as $p): ?><option value="<?=$p['id']?>"><?=e($p['name'])?></option><?php endforeach; ?></select></div></div><button class="btn primary">Simpan pengguna</button></form></div></div></div>
<?php endif; ?>

<?php elseif ($page==='logs'): ?>
<div class="head"><div><h1>Aktivitas Sistem</h1><p>Jejak aktivitas untuk membantu audit dan keamanan.</p></div></div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Detail</th><th>IP</th></tr></thead><tbody>
<?php foreach (array_reverse($db['logs']) as $l): ?><tr><td><?=e($l['time'])?></td><td><?=e($l['user'])?></td><td><b><?=e($l['action'])?></b></td><td><?=e($l['detail'])?></td><td><?=e($l['ip'])?></td></tr><?php endforeach; if (!$db['logs']): ?><tr><td colspan="5" class="empty">Belum ada aktivitas.</td></tr><?php endif; ?>
</tbody></table></div></div>

<?php elseif ($page==='settings'): ?><?php if (!is_admin()): ?><div class="empty">Akses hanya untuk Admin.</div><?php else: $accents = accent_palette(); ?>
<div class="head"><div><h1>Pengaturan</h1><p>Konfigurasi identitas, jam kerja, toleransi keterlambatan, tema warna, dan lokasi.</p></div></div>
<div class="dashboard-grid">
<div class="card"><div class="card-head"><h3>Konfigurasi sistem</h3></div><div class="card-body"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="save_settings">
<div class="form-grid">
<div class="form-group"><label>Nama aplikasi</label><input class="input" name="app_name" value="<?=e($db['settings']['app_name'])?>"></div>
<div class="form-group"><label>Nama sekolah / kantor</label><input class="input" name="school_name" value="<?=e($db['settings']['school_name'])?>"></div>
<div class="form-group"><label>Timezone</label><select class="select" name="timezone"><?php foreach (['Asia/Makassar','Asia/Jakarta','Asia/Jayapura'] as $tz): ?><option <?=$db['settings']['timezone']===$tz?'selected':''?>><?=$tz?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Toleransi terlambat (menit)</label><input class="input" type="number" name="late_tolerance" value="<?=e($db['settings']['late_tolerance'])?>"></div>
<div class="form-group"><label>Jam masuk</label><input class="input" type="time" name="work_start" value="<?=e($db['settings']['work_start'])?>"></div>
<div class="form-group"><label>Jam pulang</label><input class="input" type="time" name="work_end" value="<?=e($db['settings']['work_end'])?>"></div>
<div class="form-group"><label>Latitude lokasi</label><input class="input" name="office_lat" value="<?=e($db['settings']['office_lat'])?>"></div>
<div class="form-group"><label>Longitude lokasi</label><input class="input" name="office_lng" value="<?=e($db['settings']['office_lng'])?>"></div>
<div class="form-group"><label>Radius lokasi (meter)</label><input class="input" type="number" name="office_radius" value="<?=e($db['settings']['office_radius'])?>"></div>
<div class="form-group full"><label>Tema warna dashboard</label><div class="swatches">
<?php foreach ($accents as $key=>$a): ?><label style="display:flex;flex-direction:column;align-items:center;gap:6px;font-size:10px;color:var(--muted);cursor:pointer"><input type="radio" name="accent" value="<?=$key?>" <?=($db['settings']['accent']??'blue')===$key?'checked':''?> style="width:26px;height:26px;accent-color:<?=$a['p1']?>"><?=e($a['label'])?></label><?php endforeach; ?>
</div></div>
</div><button class="btn primary" style="margin-top:18px">Simpan pengaturan</button></form></div></div>
<div class="card"><div class="card-head"><h3>Database satu file</h3></div><div class="card-body"><p style="color:var(--muted);line-height:1.7">Database Absensi Digital disimpan di bagian data file ini. Tidak perlu membuat database MySQL terlebih dahulu.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="backup"><button class="btn">↓ Download backup JSON</button></form><div class="notice" style="margin-top:15px"><strong>Tips keamanan</strong><small>Gunakan password kuat, aktifkan HTTPS saat online, dan backup file secara berkala.</small></div></div></div>
</div>
<?php endif; ?>

<?php elseif ($page==='profile'): ?>
<div class="head"><div><h1>Profil Saya</h1><p>Informasi akun yang sedang digunakan.</p></div></div>
<div class="card"><div class="card-body"><div style="display:flex;gap:18px;align-items:center"><div class="avatar" style="width:70px;height:70px;font-size:24px"><?=e(strtoupper(substr(user()['name'],0,1)))?></div><div><h2 style="margin:0 0 4px"><?=e(user()['name'])?></h2><div style="color:var(--muted)"><?=e(user()['role'])?> · <?=e(user()['username'])?></div></div></div>
<div class="form-grid" style="margin-top:25px"><div class="notice"><strong>Keamanan</strong><small>Password tersimpan menggunakan password hashing PHP.</small></div><div class="notice"><strong>Session</strong><small>Login aktif dengan session server.</small></div></div>
</div></div>

<?php endif;
render_foot();
__halt_compiler();

__ABSENSI_DB_START__
{
    "settings": {
        "app_name": "Absensi Digital",
        "school_name": "SMK Cendekia Nusantara",
        "timezone": "Asia/Makassar",
        "work_start": "07:30",
        "work_end": "15:30",
        "late_tolerance": 10,
        "office_lat": "",
        "office_lng": "",
        "office_radius": 150,
        "accent": "blue",
        "theme": "light"
    },
    "users": [
        {
            "id": 1,
            "username": "admin",
            "password": "$2y$10$nAhGynaO9cNDJOYQ2yJv5Oky8Hsk2zRZfOX4o6KiqVWg6Lts4cuR2",
            "name": "Zevaa",
            "role": "Admin",
            "person_id": 1,
            "active": 1
        },
        {
            "id": 2,
            "username": "operator",
            "password": "$2y$10$lT75zW.7JGGccO.HweEjBe7.28LxwFWImXommcX98VwFzKPkOqzHO",
            "name": "Zyra",
            "role": "Operator",
            "person_id": 2,
            "active": 1
        }
    ],
    "people": [
        {
            "id": 1,
            "code": "AB001",
            "name": "Avia",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "avia@absensidigital.local",
            "phone": "081234567901",
            "token": "AD-AB001",
            "avatar_color": "#2563eb",
            "active": 1
        },
        {
            "id": 2,
            "code": "AB002",
            "name": "Syifa",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "syifa@absensidigital.local",
            "phone": "081234567902",
            "token": "AD-AB002",
            "avatar_color": "#059669",
            "active": 1
        },
        {
            "id": 3,
            "code": "AB003",
            "name": "Nona",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "nona@absensidigital.local",
            "phone": "081234567903",
            "token": "AD-AB003",
            "avatar_color": "#7c3aed",
            "active": 1
        },
        {
            "id": 4,
            "code": "AB004",
            "name": "Zahra",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "zahra@absensidigital.local",
            "phone": "081234567904",
            "token": "AD-AB004",
            "avatar_color": "#e11d48",
            "active": 1
        },
        {
            "id": 5,
            "code": "AB005",
            "name": "Ifah",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "ifah@absensidigital.local",
            "phone": "081234567905",
            "token": "AD-AB005",
            "avatar_color": "#ea580c",
            "active": 1
        },
        {
            "id": 6,
            "code": "AB006",
            "name": "Azizah",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "azizah@absensidigital.local",
            "phone": "081234567906",
            "token": "AD-AB006",
            "avatar_color": "#0891b2",
            "active": 1
        },
        {
            "id": 7,
            "code": "AB007",
            "name": "Salsa",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "salsa@absensidigital.local",
            "phone": "081234567907",
            "token": "AD-AB007",
            "avatar_color": "#65a30d",
            "active": 1
        },
        {
            "id": 8,
            "code": "AB008",
            "name": "Zaskia",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "zaskia@absensidigital.local",
            "phone": "081234567908",
            "token": "AD-AB008",
            "avatar_color": "#c026d3",
            "active": 1
        },
        {
            "id": 9,
            "code": "AB009",
            "name": "Sweet",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "sweet@absensidigital.local",
            "phone": "081234567909",
            "token": "AD-AB009",
            "avatar_color": "#f59e0b",
            "active": 1
        },
        {
            "id": 10,
            "code": "AB010",
            "name": "Ayu",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "ayu@absensidigital.local",
            "phone": "081234567910",
            "token": "AD-AB010",
            "avatar_color": "#14b8a6",
            "active": 1
        },
        {
            "id": 11,
            "code": "AB011",
            "name": "Nida",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "nida@absensidigital.local",
            "phone": "081234567911",
            "token": "AD-AB011",
            "avatar_color": "#6366f1",
            "active": 1
        },
        {
            "id": 12,
            "code": "AB012",
            "name": "Fatin",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "fatin@absensidigital.local",
            "phone": "081234567912",
            "token": "AD-AB012",
            "avatar_color": "#db2777",
            "active": 1
        },
        {
            "id": 13,
            "code": "AB013",
            "name": "Humai",
            "type": "Siswa",
            "group": "Grup Absensi",
            "position": "Anggota",
            "email": "humai@absensidigital.local",
            "phone": "081234567913",
            "token": "AD-AB013",
            "avatar_color": "#84cc16",
            "active": 1
        }
    ],
    "attendance": [
        {
            "id": 1,
            "person_id": 1,
            "date": "2026-08-12",
            "check_in": "07:31",
            "check_out": "15:46",
            "status": "Hadir",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 2,
            "person_id": 2,
            "date": "2026-08-12",
            "check_in": "07:32",
            "check_out": "15:47",
            "status": "Hadir",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 3,
            "person_id": 3,
            "date": "2026-08-12",
            "check_in": "07:33",
            "check_out": "15:48",
            "status": "Terlambat",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 4,
            "person_id": 4,
            "date": "2026-08-12",
            "check_in": "07:34",
            "check_out": "15:49",
            "status": "Hadir",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 5,
            "person_id": 5,
            "date": "2026-08-12",
            "check_in": "",
            "check_out": "",
            "status": "Izin",
            "method": "Dashboard",
            "note": "Keperluan keluarga",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 6,
            "person_id": 6,
            "date": "2026-08-12",
            "check_in": "07:36",
            "check_out": "15:51",
            "status": "Hadir",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 7,
            "person_id": 7,
            "date": "2026-08-12",
            "check_in": "07:37",
            "check_out": "15:52",
            "status": "Hadir",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 8,
            "person_id": 8,
            "date": "2026-08-12",
            "check_in": "07:38",
            "check_out": "15:53",
            "status": "Hadir",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 9,
            "person_id": 9,
            "date": "2026-08-12",
            "check_in": "07:39",
            "check_out": "15:54",
            "status": "Hadir",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 10,
            "person_id": 10,
            "date": "2026-08-12",
            "check_in": "07:40",
            "check_out": "15:55",
            "status": "Hadir",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 11,
            "person_id": 11,
            "date": "2026-08-12",
            "check_in": "07:41",
            "check_out": "15:56",
            "status": "Terlambat",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 12,
            "person_id": 12,
            "date": "2026-08-12",
            "check_in": "07:42",
            "check_out": "15:57",
            "status": "Hadir",
            "method": "Dashboard",
            "note": "",
            "lat": "",
            "lng": "",
            "device": "Demo"
        },
        {
            "id": 13,
            "person_id": 13,
            "date": "2026-08-12",
            "check_in": "",
            "check_out": "",
            "status": "Izin",
            "method": "Dashboard",
            "note": "Keperluan keluarga",
            "lat": "",
            "lng": "",
            "device": "Demo"
        }
    ],
    "schedules": [
        {
            "id": 3,
            "name": "Jam Kerja Kantor",
            "group": "IT & Sistem",
            "day": "Senin-Jumat",
            "start": "08:00",
            "end": "16:00"
        },
        {
            "id": 4,
            "name": "Guru & Staff",
            "group": "Kesiswaan",
            "day": "Senin-Jumat",
            "start": "07:15",
            "end": "15:30"
        }
    ],
    "leaves": [
        {
            "id": 1,
            "person_id": 6,
            "date": "2026-08-12",
            "type": "Izin",
            "reason": "Keperluan keluarga",
            "status": "Diterima",
            "created_at": "2026-08-12 14:56"
        }
    ],
    "announcements": [
        {
            "id": 1,
            "title": "Selamat datang di Absensi Digital ★",
            "body": "Sekarang kamu bisa absen sendiri lewat menu Absen Mandiri — cukup pilih nama, ketik token, atau scan QR di kartu pelajar/pegawai.",
            "date": "2026-08-12",
            "priority": "Normal"
        },
        {
            "id": 2,
            "title": "Pengingat jam masuk ◷",
            "body": "Pastikan melakukan check-in sebelum batas keterlambatan agar status kehadiran tetap rapi.",
            "date": "2026-08-12",
            "priority": "Penting"
        },
        {
            "id": 3,
            "title": "17 Agustus",
            "body": "Lomba 17 Agustus",
            "date": "2026-08-14",
            "priority": "Normal"
        }
    ],
    "logs": [
        {
            "id": 1,
            "time": "2026-08-12 14:56:00",
            "user": "admin",
            "action": "LOGIN",
            "detail": "Login berhasil",
            "ip": "::1"
        },
        {
            "id": 2,
            "time": "2026-08-14 18:37:09",
            "user": "admin",
            "action": "LOGIN",
            "detail": "Login berhasil",
            "ip": "::1"
        },
        {
            "id": 3,
            "time": "2026-08-14 18:44:46",
            "user": "admin",
            "action": "LOGIN",
            "detail": "Login berhasil",
            "ip": "::1"
        },
        {
            "id": 4,
            "time": "2026-08-14 18:58:49",
            "user": "admin",
            "action": "LOGIN",
            "detail": "Login berhasil",
            "ip": "::1"
        },
        {
            "id": 5,
            "time": "2026-08-17 14:28:05",
            "user": "admin",
            "action": "LOGIN",
            "detail": "Login berhasil",
            "ip": "::1"
        },
        {
            "id": 6,
            "time": "2026-08-17 19:09:53",
            "user": "admin",
            "action": "LOGIN",
            "detail": "Login berhasil",
            "ip": "::1"
        },
        {
            "id": 7,
            "time": "2026-08-22 09:29:05",
            "user": "admin",
            "action": "LOGIN",
            "detail": "Login berhasil",
            "ip": "::1"
        }
    ]
}
