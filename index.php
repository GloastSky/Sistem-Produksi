<?php
include 'koneksi.php';

// Ambil NIM default (parameter GET atau fallback)
$nim = isset($_GET['nim']) ? $_GET['nim'] : '2024081001';

// Ambil profil aktif
$stmt = $conn->prepare("SELECT nim, nama, univ, prodi, foto, akunX, akunFB, akunIG, slogan FROM tblprofil WHERE nim = ? LIMIT 1");
$stmt->bind_param("s", $nim);
$stmt->execute();
$res = $stmt->get_result();
$profil = $res->fetch_assoc();
$stmt->close();

if (!$profil) {
    $res = $conn->query("SELECT nim, nama, univ, prodi, foto, akunX, akunFB, akunIG, slogan FROM tblprofil ORDER BY nim ASC LIMIT 1");
    $profil = ($res && $res->num_rows>0) ? $res->fetch_assoc() : [
        'nim'=>'','nama'=>'Tidak ditemukan','univ'=>'-','prodi'=>'-','foto'=>'default.jpg',
        'akunX'=>'-','akunFB'=>'-','akunIG'=>'-','slogan'=>'-'
    ];
    $nim = $profil['nim'];
}

// Ambil semua profil untuk circle
$allProfiles = [];
$stmtAll = $conn->prepare("SELECT nim, foto FROM tblprofil ORDER BY nim ASC");
$stmtAll->execute();
$resAll = $stmtAll->get_result();
while ($r = $resAll->fetch_assoc()) $allProfiles[]=$r;
$stmtAll->close();

// Ambil menu
$menuRes = $conn->query("SELECT idMenu, teksMenu, link FROM tblmenu ORDER BY CAST(idMenu AS UNSIGNED) ASC");
$menus = []; if($menuRes) while($m=$menuRes->fetch_assoc()) $menus[]=$m;

// Ambil hobi
$hobiList = [];
$stmtHobi = $conn->prepare("SELECT hobi FROM tblhobi WHERE nim=?");
$stmtHobi->bind_param("s",$nim);
$stmtHobi->execute();
$resH=$stmtHobi->get_result();
if($resH && $resH->num_rows>0) while($h=$resH->fetch_assoc()) $hobiList[]=$h['hobi'];
$stmtHobi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MySIProfile</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
#circle-container { position:absolute; left:50%; top:50%; transform:translate(-50%,-50%); pointer-events:none; transition:opacity .25s ease, transform .25s ease; }
.circle-photo { transition: transform .18s ease, box-shadow .18s ease, opacity .18s ease; pointer-events:auto; }
</style>
</head>
<body>

<header>
    <div class="header-container">
        <div class="logo" id="logo" style="position: relative;">
            <img id="main-photo" src="uploads/<?php echo htmlspecialchars($profil['foto']); ?>" class="main-photo" alt="Foto Profil" style="cursor:pointer;">
            <div id="circle-container" style="opacity:0;"></div>
        </div>
        <h1>Profil Mahasiswa</h1>
        <!-- Tombol menuju halaman admin -->
        <div class="admin-panel">
            <a href="admin.php"><button>Admin Panel</button></a>
        </div>
    </div>
</header>

<nav>
    <ul>
        <?php foreach($menus as $m): ?>
            <li><a href="#" data-link="<?php echo htmlspecialchars($m['link']); ?>"><?php echo htmlspecialchars($m['teksMenu']); ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>

<section id="konten"></section>
    <aside>
        <h3>Hobi:</h3>
        <ul id="aside-hobi">
            <?php if(count($hobiList)>0) foreach($hobiList as $h) echo "<li>".htmlspecialchars($h)."</li>";
            else echo "<li>Tidak ada hobi</li>"; ?>
        </ul>
    </aside>

<footer>
    <div class="sosmed" id="footer-sosmed">
    <?php
        function normalizeUrl($platform, $username){
            if(!$username || $username==='-') return '#';
                $platform = strtolower($platform);
                if($platform==='x') return 'https://x.com/'.$username;
                if($platform==='instagram') return 'https://instagram.com/'.$username;
                if($platform==='facebook') return 'https://facebook.com/'.$username;
            return '#';
        }

        $sosmed_default = [
            ['icon'=>'fab fa-twitter','platform'=>'x','username'=>$profil['akunX'],'text'=>$profil['akunX']],
            ['icon'=>'fab fa-facebook','platform'=>'facebook','username'=>$profil['akunFB'],'text'=>$profil['akunFB']],
            ['icon'=>'fab fa-instagram','platform'=>'instagram','username'=>$profil['akunIG'],'text'=>$profil['akunIG']]
        ];
        
        foreach($sosmed_default as $s){
            $url = normalizeUrl($s['platform'], $s['username']);
            $text = ($s['text'] && $s['text']!=='-') ? $s['text'] : '-';
            echo '<a href="'.$url.'" target="_blank"><i class="'.$s['icon'].'"></i> '.htmlspecialchars($text).'</a>';
        }
    ?>
    </div>
    <div class="copyright">
        <p>© Copyright 2020. All Rights Reserved</p>
    </div>
    <div class="namaweb">
        <p><strong>MySIProfile</strong><br><?php echo htmlspecialchars($profil['slogan']); ?></p>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const nimDefaultInit="<?php echo htmlspecialchars($nim); ?>";
    const allProfiles=<?php echo json_encode($allProfiles); ?>;
    let nimDefault=nimDefaultInit;

    const mainPhoto=document.getElementById('main-photo');
    const circleContainer=document.getElementById('circle-container');
    const logoEl=document.getElementById('logo');

    function renderCircle(){
        circleContainer.innerHTML='';
        const others = allProfiles.filter(p=>p.nim!==nimDefault);
        if(others.length===0){ circleContainer.style.opacity=0; circleContainer.style.pointerEvents='none'; return; }
        others.forEach(p=>{
            const img=document.createElement('img');
            img.src='uploads/'+p.foto;
            img.className='circle-photo';
            img.setAttribute('data-nim',p.nim);
            img.style.position='absolute';
            img.style.left='50%';
            img.style.top='50%';
            img.style.opacity='0';
            circleContainer.appendChild(img);
        });
        positionCirclePhotos();
    }

    function positionCirclePhotos(){
        const photos=Array.from(circleContainer.querySelectorAll('.circle-photo'));
        if(photos.length===0) return;
        const logoSize=logoEl.getBoundingClientRect().width;
        const radius=logoSize*0.7;
        const step=360/photos.length;
        photos.forEach((img,i)=>{
            const deg=-45+i*step;
            const rad=deg*Math.PI/180;
            const x=radius*Math.cos(rad);
            const y=radius*Math.sin(rad);
            img.style.left=`calc(50% + ${x}px)`;
            img.style.top=`calc(50% + ${y}px)`;
            img.style.opacity='1';
            img.style.transform='translate(-50%,-50%)';
        });
        circleContainer.style.opacity='1';
    }

    let circleVisible=false;
    mainPhoto.addEventListener('click',()=>{
        if(!circleVisible){ renderCircle(); circleContainer.style.opacity='0.98'; circleVisible=true; positionCirclePhotos(); }
        else{ circleContainer.style.opacity='0'; circleVisible=false; }
    });

    window.addEventListener('resize',()=>{ if(circleVisible) positionCirclePhotos(); });

    function normalizeUrl(platform, username){
        if(!username || username==='-') return '#';
        platform = platform.toLowerCase();
        if(platform==='x') return 'https://x.com/' + username;
        if(platform==='instagram') return 'https://instagram.com/' + username;
        if(platform==='facebook') return 'https://facebook.com/' + username;
        return '#';
    }

    circleContainer.addEventListener('click',async ev=>{
        const target=ev.target.closest('.circle-photo');
        if(!target) return;
        ev.preventDefault();
        const nimBaru=target.getAttribute('data-nim');
        if(!nimBaru) return;
        mainPhoto.src=target.src;

        try{
            const resp=await fetch('ambil_konten.php?menu=full&nim='+encodeURIComponent(nimBaru),{credentials:'same-origin'});
            if(!resp.ok){ const txt=await resp.text(); throw new Error('HTTP '+resp.status+': '+txt); }
            const data=await resp.json();

            document.getElementById('konten').innerHTML=data.biodata||'<p>Data biodata tidak tersedia.</p>';
            document.getElementById('aside-hobi').innerHTML=data.hobi||'<li>Tidak ada hobi</li>';

            if(data.profil){
                const footerSosmed=document.getElementById('footer-sosmed');
                footerSosmed.innerHTML='';
                const links=[
                    {icon:'fab fa-twitter',platform:'x',username:data.profil.akunX,text:data.profil.akunX},
                    {icon:'fab fa-facebook',platform:'facebook',username:data.profil.akunFB,text:data.profil.akunFB},
                    {icon:'fab fa-instagram',platform:'instagram',username:data.profil.akunIG,text:data.profil.akunIG}
                ];
                links.forEach(l=>{
                    const a=document.createElement('a');
                    a.href = normalizeUrl(l.platform, l.username);
                    a.target='_blank';
                    a.innerHTML=`<i class="${l.icon}"></i> ${l.text && l.text!=='-'?l.text:'-'}`;
                    a.style.display='block';
                    a.style.marginBottom='4px';
                    footerSosmed.appendChild(a);
                });
                document.querySelector('.namaweb p').innerHTML=`<strong>MySIProfile</strong><br>${escapeHtml(data.profil.slogan||"-")}`;
            }

            nimDefault=nimBaru;
            renderCircle();
            circleVisible=true;
            positionCirclePhotos();

        }catch(err){ console.error(err); alert('Gagal memuat profil: '+err.message); }
    });

    function escapeHtml(s){ if(!s) return ''; return String(s).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;').replaceAll("'","&#039;"); }

    document.addEventListener('DOMContentLoaded',()=>{
        fetch('ambil_konten.php?menu=biodata&nim='+encodeURIComponent(nimDefault))
        .then(r=>r.ok?r.text():Promise.reject(r.statusText))
        .then(txt=>document.getElementById('konten').innerHTML=txt)
        .catch(()=>document.getElementById('konten').innerHTML='<p>Error memuat konten.</p>');
    });

    document.querySelectorAll('nav ul li a').forEach(a=>{
        a.addEventListener('click',function(e){
            e.preventDefault();
            const menu=this.getAttribute('data-link');
            fetch('ambil_konten.php?menu='+encodeURIComponent(menu)+'&nim='+encodeURIComponent(nimDefault))
            .then(r=>r.ok?r.text():Promise.reject(r.statusText))
            .then(txt=>document.getElementById('konten').innerHTML=txt)
            .catch(()=>document.getElementById('konten').innerHTML='<p>Error memuat konten.</p>');
        });
    });
</script>

</body>
</html>
