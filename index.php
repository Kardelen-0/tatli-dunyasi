<?php
session_start();
$msg = '';

$tatlılar = [
  ['id'=>1,'ad'=>'Baklava','fiyat'=>85,'emoji'=>'🍯','ulke'=>'Türkiye','img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqcXBktNsIimO0afpqZTFfKzsZaqzk-5FHsQ&s'],
  ['id'=>2,'ad'=>'Cheesecake','fiyat'=>120,'emoji'=>'🍰','ulke'=>'Amerika','img'=>'https://d17wu0fn6x6rgz.cloudfront.net/img/w/tarif/ogt/cheesecake-870.webp'],
  ['id'=>3,'ad'=>'Mochi','fiyat'=>95,'emoji'=>'🍡','ulke'=>'Japonya','img'=>'https://www.datocms-assets.com/43891/1670829320-mochi.jpg'],
  ['id'=>4,'ad'=>'Churros','fiyat'=>65,'emoji'=>'🥐','ulke'=>'İspanya','img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSOqATrs-gX5UI990_F9Z4CqV8FiWZFRCYIGg&s'],
  ['id'=>5,'ad'=>'Tiramisu','fiyat'=>110,'emoji'=>'☕','ulke'=>'İtalya','img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSTeoN59j4cov4R6Qkjya-m-Zq3UNNpj2OJlQ&s'],
  ['id'=>6,'ad'=>'Macaron','fiyat'=>75,'emoji'=>'🫧','ulke'=>'Fransa','img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQkYbGehgeD0DtRHUzhSRMZKdAABBuWDIBPLA&s'],
  ['id'=>7,'ad'=>'Waffle','fiyat'=>80,'emoji'=>'🧇','ulke'=>'Belçika','img'=>'https://image.cnnturk.com/i/cnnturk/75/740x416/630e2893b57f1508fcb8a9ba.jpg'],
  ['id'=>8,'ad'=>'Gelato','fiyat'=>55,'emoji'=>'🍨','ulke'=>'İtalya','img'=>'https://www.turismoroma.it/sites/default/files/Il%20gelato%20artigianale%201920x1080.jpg'],
];

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $a = $_POST['action'] ?? '';
  if ($a==='giris') {
    $e=trim($_POST['email']??''); $s=$_POST['sifre']??'';
    if ($e && strlen($s)>=6) { $_SESSION['user']=explode('@',$e)[0]; $msg='✅ Giriş başarılı!'; }
    else $msg='❌ Bilgiler hatalı.';
  } elseif ($a==='kayit') {
    $ad=trim($_POST['ad']??''); $e=trim($_POST['email']??''); $s=$_POST['sifre']??'';
    if ($ad && $e && strlen($s)>=6) { $_SESSION['user']=$ad; $msg='✅ Hoş geldin '.$ad.'!'; }
    else $msg='❌ Tüm alanları doldurun (şifre min 6).';
  } elseif ($a==='ekle') {
    $id=(int)($_POST['id']??0);
    foreach($tatlılar as $t) if($t['id']===$id){
      $_SESSION['sepet'][$id]=['ad'=>$t['ad'],'fiyat'=>$t['fiyat'],'emoji'=>$t['emoji'],'adet'=>($_SESSION['sepet'][$id]['adet']??0)+1];
      $msg='🛒 '.$t['ad'].' eklendi!'; break;
    }
  } elseif ($a==='sil') { unset($_SESSION['sepet'][$_POST['id']]); }
  elseif ($a==='siparis') {
    if (!isset($_SESSION['user'])) $msg='❌ Sipariş için giriş yapın!';
    elseif (empty($_SESSION['sepet'])) $msg='❌ Sepet boş!';
    else { $_SESSION['sepet']=[]; $msg='✅ Siparişiniz alındı! 🎉'; }
  } elseif ($a==='cikis') { session_destroy(); header('Location:index.php'); exit; }
}

$sAdet = array_sum(array_column($_SESSION['sepet']??[], 'adet'));
$sToplam = array_sum(array_map(fn($i)=>$i['fiyat']*$i['adet'], $_SESSION['sepet']??[]));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tatlı Dünyası</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:sans-serif;background:#0d0b1a;color:#e2e0f0}
nav{position:sticky;top:0;z-index:99;background:rgba(13,11,26,.92);backdrop-filter:blur(12px);border-bottom:1px solid #7c3aed33;padding:0 1.5rem;height:62px;display:flex;align-items:center;justify-content:space-between}
.logo{font-size:1.3rem;font-weight:900;background:linear-gradient(135deg,#9b59f5,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.nav-r{display:flex;gap:8px;align-items:center}
.btn{border:none;cursor:pointer;font-family:sans-serif;font-weight:600;border-radius:50px;padding:8px 18px;font-size:.83rem;transition:all .2s}
.bo{background:transparent;border:1px solid #7c3aed44;color:#e2e0f0}.bo:hover{border-color:#9b59f5;color:#9b59f5}
.bp{background:linear-gradient(135deg,#7c3aed,#ec4899);color:#fff}.bp:hover{opacity:.9;transform:translateY(-1px)}
.cb{background:#1e1a38;border:1px solid #7c3aed33;color:#e2e0f0;padding:8px 16px;border-radius:50px;cursor:pointer;font-size:.83rem;font-weight:600;position:relative}
.bk{background:#ec4899;color:#fff;border-radius:50%;width:17px;height:17px;font-size:.6rem;font-weight:700;display:flex;align-items:center;justify-content:center;position:absolute;top:-4px;right:-4px}
.hero{text-align:center;padding:70px 1rem 50px;background:radial-gradient(ellipse 80% 50% at 50% 0,rgba(124,58,237,.28) 0,transparent 60%)}
.hero h1{font-size:clamp(2rem,6vw,3.8rem);font-weight:900;line-height:1.1;margin-bottom:14px}
.gr{background:linear-gradient(135deg,#9b59f5,#ec4899,#22d3ee);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.hero p{color:#8b84b0;margin-bottom:24px}
.sec{max-width:1300px;margin:0 auto;padding:50px 1.5rem}
.sec h2{font-size:1.7rem;font-weight:900;margin-bottom:24px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px}
.card{background:#1e1a38;border:1px solid #7c3aed22;border-radius:14px;overflow:hidden;transition:all .3s}
.card:hover{transform:translateY(-5px);border-color:#7c3aed55;box-shadow:0 12px 30px #7c3aed1a}
.card img{width:100%;height:170px;object-fit:cover}
.cb2{padding:14px}
.ct{display:flex;justify-content:space-between;align-items:center;margin-bottom:4px}
.ct h3{font-size:1rem;font-weight:700}
.fl{font-size:.75rem;color:#8b84b0}
.cf{display:flex;justify-content:space-between;align-items:center;margin-top:10px}
.pr{font-size:1.2rem;font-weight:900;background:linear-gradient(135deg,#9b59f5,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.ba{background:linear-gradient(135deg,#7c3aed,#ec4899);color:#fff;border:none;padding:8px 14px;border-radius:50px;cursor:pointer;font-weight:600;font-size:.8rem;transition:all .2s}.ba:hover{transform:scale(1.05)}
.toast{position:fixed;top:78px;right:18px;z-index:999;padding:11px 18px;border-radius:9px;font-weight:600;font-size:.85rem;animation:si .3s ease;backdrop-filter:blur(10px)}
.ok{background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.4);color:#6ee7b7}
.er{background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.4);color:#fca5a5}
@keyframes si{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}
.ov{display:none;position:fixed;inset:0;z-index:100;background:rgba(0,0,0,.7);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:20px}
.ov.on{display:flex}
.mod{background:#13102a;border:1px solid #7c3aed44;border-radius:18px;padding:28px;width:100%;max-width:390px;position:relative;animation:pi .3s ease}
.modc{max-width:460px}
@keyframes pi{from{transform:scale(.92);opacity:0}to{transform:scale(1);opacity:1}}
.xb{position:absolute;top:12px;right:12px;width:30px;height:30px;border-radius:50%;background:#1e1a38;border:1px solid #7c3aed33;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#8b84b0;font-size:.9rem}.xb:hover{color:#fff}
.mt{font-size:1.5rem;font-weight:900;text-align:center;margin-bottom:4px}
.ms{text-align:center;color:#8b84b0;font-size:.85rem;margin-bottom:18px}
.tabs{display:flex;gap:3px;background:#0d0b1a;border-radius:9px;padding:3px;margin-bottom:18px}
.tb{flex:1;padding:8px;border-radius:6px;background:transparent;border:none;cursor:pointer;color:#8b84b0;font-weight:600;font-size:.85rem;transition:all .2s;font-family:sans-serif}
.tb.on{background:linear-gradient(135deg,#7c3aed,#ec4899);color:#fff}
label{display:block;font-size:.8rem;font-weight:600;color:#8b84b0;margin-bottom:5px}
input{width:100%;padding:10px 13px;background:#1e1a38;border:1px solid #7c3aed33;border-radius:9px;color:#e2e0f0;font-family:sans-serif;font-size:.85rem;outline:none;margin-bottom:12px;transition:border .2s}
input:focus{border-color:#9b59f5}
.bfull{width:100%;padding:11px;border-radius:9px;margin-top:2px;font-size:.92rem}
.fl2{text-align:center;margin-top:12px;font-size:.8rem;color:#8b84b0}
.fl2 a{color:#9b59f5;cursor:pointer;font-weight:600}
.si{display:flex;align-items:center;gap:10px;padding:10px;background:#1e1a38;border-radius:9px;margin-bottom:7px;border:1px solid #7c3aed22}
.se{font-size:1.5rem}
.sn{font-weight:700;font-size:.88rem}.sp{color:#9b59f5;font-size:.8rem}
.sd{background:none;border:none;cursor:pointer;color:#f87171}
.stot{display:flex;justify-content:space-between;align-items:center;padding:12px;background:#1e1a38;border-radius:9px;margin:12px 0;border:1px solid #7c3aed22}
.stpr{font-size:1.3rem;font-weight:900;background:linear-gradient(135deg,#9b59f5,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.emp{text-align:center;padding:28px;color:#8b84b0;font-size:1.5rem}
footer{background:#13102a;border-top:1px solid #7c3aed22;padding:24px;text-align:center;color:#8b84b0;font-size:.83rem;margin-top:20px}
</style>
</head>
<body>

<?php if($msg): ?>
<div class="toast <?=strpos($msg,'❌')!==false?'er':'ok'?>"><?=htmlspecialchars($msg)?></div>
<script>setTimeout(()=>document.querySelector('.toast')?.remove(),4000)</script>
<?php endif; ?>

<nav>
  <div class="logo">🍰 Tatlı Dünyası</div>
  <div class="nav-r">
    <button class="cb" onclick="op('sepet')">🛒 Sepet<?php if($sAdet>0):?><span class="bk"><?=$sAdet?></span><?php endif;?></button>
    <?php if(isset($_SESSION['user'])): ?>
      <span style="font-size:.83rem;color:#9b59f5;font-weight:700">👤 <?=htmlspecialchars($_SESSION['user'])?></span>
      <form method="POST" style="margin:0"><input type="hidden" name="action" value="cikis"><button type="submit" class="btn bo">Çıkış</button></form>
    <?php else: ?>
      <button class="btn bo" onclick="op('giris')">Giriş</button>
      <button class="btn bp" onclick="op('kayit')">Kayıt Ol</button>
    <?php endif; ?>
  </div>
</nav>

<div class="hero">
  <h1>Dünyanın En Ünlü<br><span class="gr">Tatlıları</span></h1>
  <p>10 ülkeden efsane lezzetleri sipariş et</p>
  <button class="btn bp" onclick="document.getElementById('m').scrollIntoView({behavior:'smooth'})">Keşfet →</button>
</div>

<div class="sec" id="m">
  <h2>🌍 Tatlılar</h2>
  <div class="grid">
    <?php foreach($tatlılar as $t): ?>
    <div class="card">
      <img src="<?=htmlspecialchars($t['img'])?>" alt="<?=htmlspecialchars($t['ad'])?>" loading="lazy">
      <div class="cb2">
        <div class="ct"><h3><?=$t['emoji']?> <?=htmlspecialchars($t['ad'])?></h3><span class="fl">📍<?=htmlspecialchars($t['ulke'])?></span></div>
        <div class="cf">
          <span class="pr"><?=$t['fiyat']?> ₺</span>
          <form method="POST"><input type="hidden" name="action" value="ekle"><input type="hidden" name="id" value="<?=$t['id']?>">
            <button type="submit" class="ba">+ Sepete Ekle</button>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<footer>© 2026 · 📞 +90 555 345 67 89 · kardelentula8@gmail.com</footer>

<!-- AUTH MODAL -->
<div class="ov" id="ov-auth" onclick="if(event.target===this)cl('auth')">
<div class="mod">
  <button class="xb" onclick="cl('auth')">✕</button>
  <div class="tabs">
    <button class="tb on" id="tg" onclick="sw('giris')">Giriş Yap</button>
    <button class="tb" id="tk" onclick="sw('kayit')">Kayıt Ol</button>
  </div>
  <div id="fg">
    <div class="mt">Hoş Geldiniz</div><div class="ms">Hesabınıza giriş yapın</div>
    <form method="POST"><input type="hidden" name="action" value="giris">
      <label>E-posta</label><input type="email" name="email" placeholder="ornek@mail.com" required>
      <label>Şifre</label><input type="password" name="sifre" placeholder="Şifreniz" required>
      <button type="submit" class="btn bp bfull">Giriş Yap</button>
    </form>
    <div class="fl2">Hesabın yok mu? <a onclick="sw('kayit')">Kayıt ol</a></div>
  </div>
  <div id="fk" style="display:none">
    <div class="mt">Katılın!</div><div class="ms">Ücretsiz hesap oluşturun</div>
    <form method="POST"><input type="hidden" name="action" value="kayit">
      <label>Ad Soyad</label><input type="text" name="ad" placeholder="Adınız" required>
      <label>E-posta</label><input type="email" name="email" placeholder="ornek@mail.com" required>
      <label>Şifre (min 6)</label><input type="password" name="sifre" placeholder="Şifre" required>
      <button type="submit" class="btn bp bfull">Kayıt Ol</button>
    </form>
    <div class="fl2">Hesabın var mı? <a onclick="sw('giris')">Giriş yap</a></div>
  </div>
</div>
</div>

<!-- SEPET MODAL -->
<div class="ov" id="ov-sepet" onclick="if(event.target===this)cl('sepet')">
<div class="mod modc">
  <button class="xb" onclick="cl('sepet')">✕</button>
  <div class="mt">🛒 Sepetim</div>
  <?php if(empty($_SESSION['sepet'])): ?>
    <div class="emp">🛒<br><small>Sepet boş</small></div>
  <?php else: ?>
    <div style="max-height:280px;overflow-y:auto">
    <?php foreach($_SESSION['sepet'] as $id=>$item): ?>
    <div class="si">
      <div class="se"><?=$item['emoji']?></div>
      <div style="flex:1"><div class="sn"><?=htmlspecialchars($item['ad'])?></div><div class="sp"><?=$item['fiyat']*$item['adet']?> ₺ × <?=$item['adet']?></div></div>
      <form method="POST"><input type="hidden" name="action" value="sil"><input type="hidden" name="id" value="<?=$id?>"><button type="submit" class="sd">🗑</button></form>
    </div>
    <?php endforeach; ?>
    </div>
    <div class="stot"><span>Toplam</span><span class="stpr"><?=$sToplam?> ₺</span></div>
    <form method="POST"><input type="hidden" name="action" value="siparis">
      <?php if(!isset($_SESSION['user'])): ?><p style="text-align:center;color:#f87171;font-size:.8rem;margin-bottom:8px">⚠️ <a onclick="op('giris')" style="color:#9b59f5;cursor:pointer">Giriş yapın</a></p><?php endif; ?>
      <button type="submit" class="btn bp bfull">Sipariş Ver · <?=$sToplam?> ₺</button>
    </form>
  <?php endif; ?>
</div>
</div>

<script>
function op(t){document.getElementById('ov-'+(t==='sepet'?'sepet':'auth')).classList.add('on');if(t!=='sepet')sw(t);document.body.style.overflow='hidden'}
function cl(t){document.getElementById('ov-'+(t==='sepet'?'sepet':'auth')).classList.remove('on');document.body.style.overflow=''}
function sw(t){document.getElementById('fg').style.display=t==='giris'?'':'none';document.getElementById('fk').style.display=t==='kayit'?'':'none';document.getElementById('tg').className='tb'+(t==='giris'?' on':'');document.getElementById('tk').className='tb'+(t==='kayit'?' on':'')}
document.addEventListener('keydown',e=>{if(e.key==='Escape'){cl('auth');cl('sepet')}})
</script>
</body>
</html>
