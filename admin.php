<?php
include 'koneksi.php';
header('Content-Type: text/html; charset=UTF-8');

$nim = $_POST['nim'] ?? '';
$nama = $_POST['nama'] ?? '';
$univ = $_POST['univ'] ?? '';
$prodi = $_POST['prodi'] ?? '';
$akunX = $_POST['akunX'] ?? '';
$akunFB = $_POST['akunFB'] ?? '';
$akunIG = $_POST['akunIG'] ?? '';
$slogan = $_POST['slogan'] ?? '';

// Handle AJAX CRUD
if(isset($_POST['action'])){
    $action = $_POST['action'];

    switch($action){
        // ===== TBLPROFIL =====
        case 'add_tblprofil':
        case 'edit_tblprofil':
            $foto_name = '';
            if(!is_dir('uploads')) mkdir('uploads',0755,true);

            if(isset($_FILES['foto']) && $_FILES['foto']['error']==0){
                if(!is_dir('uploads')) mkdir('uploads',0755,true);
                $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                $foto_name = uniqid('foto_').'.'.$ext;
                if(!move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/'.$foto_name)){
                    echo json_encode(['success'=>false,'msg'=>'Gagal upload foto']); exit;
                }
            } else if ($action=='edit_profil'){
                $foto_name = $_POST['foto_old'] ?? '';
            }

            if($action=='add_tblprofil'){
                // --- VALIDASI NIM ---
                $nim = trim($_POST['nim']);
                if(!$nim){
                    echo json_encode(['success'=>false,'msg'=>'NIM tidak boleh kosong']);
                    exit;
                }
                $res=$conn->prepare("SELECT nim FROM tblprofil WHERE nim=?");
                $res->bind_param("s",$nim);
                $res->execute();
                $resCheck=$res->get_result();
                if($resCheck && $resCheck->num_rows>0){
                    echo json_encode(['success'=>false,'msg'=>'NIM sudah ada']);
                    exit;
                }

                $stmt = $conn->prepare("INSERT INTO tblprofil (nim,nama,univ,prodi,foto,akunX,akunFB,akunIG,slogan) VALUES (?,?,?,?,?,?,?,?,?)");
                $stmt->bind_param("sssssssss", $_POST['nim'], $_POST['nama'], $_POST['univ'], $_POST['prodi'], $foto_name, $_POST['akunX'], $_POST['akunFB'], $_POST['akunIG'], $_POST['slogan']);
            } else {
                $stmt = $conn->prepare("UPDATE tblprofil SET nama=?, univ=?, prodi=?, foto=?, akunX=?, akunFB=?, akunIG=?, slogan=? WHERE nim=?");
                $stmt->bind_param("sssssssss", $_POST['nama'], $_POST['univ'], $_POST['prodi'], $foto_name, $_POST['akunX'], $_POST['akunFB'], $_POST['akunIG'], $_POST['slogan'], $_POST['nim']);
            }
            
            if($stmt->execute()){
                echo json_encode(['success'=>true]);
            } else {
                echo json_encode(['success'=>false,'msg'=>$stmt->error]);
            }
            
            exit;
        case 'delete_tblprofil':
            $stmt = $conn->prepare("DELETE FROM tblprofil WHERE nim=?");
            $stmt->bind_param("s", $_POST['nim']);
            $stmt->execute();
            echo json_encode(['success'=>true]);
            exit;

        // ===== TBLBIODATA =====
        case 'add_tblbiodata':
            $stmt=$conn->prepare("INSERT INTO tblbiodata (nim,agama,tglLahir,tmpLahir) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss", $_POST['nim'], $_POST['agama'], $_POST['tglLahir'], $_POST['tmpLahir']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'edit_tblbiodata':
            $stmt=$conn->prepare("UPDATE tblbiodata SET agama=?, tglLahir=?, tmpLahir=? WHERE idBiodata=?");
            $stmt->bind_param("sssi", $_POST['agama'], $_POST['tglLahir'], $_POST['tmpLahir'], $_POST['idBiodata']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'delete_tblbiodata':
            $stmt=$conn->prepare("DELETE FROM tblbiodata WHERE idBiodata=?");
            $stmt->bind_param("i", $_POST['idBiodata']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;

        // ===== TBLHOBI =====
        case 'add_tblhobi':
            $stmt=$conn->prepare("INSERT INTO tblhobi (nim,hobi) VALUES (?,?)");
            $stmt->bind_param("ss", $_POST['nim'], $_POST['hobi']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'edit_tblhobi':
            $stmt=$conn->prepare("UPDATE tblhobi SET hobi=? WHERE idHobi=?");
            $stmt->bind_param("si", $_POST['hobi'], $_POST['idHobi']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'delete_tblhobi':
            $stmt=$conn->prepare("DELETE FROM tblhobi WHERE idHobi=?");
            $stmt->bind_param("i", $_POST['idHobi']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;

        // ===== TBLPENGALAMAN =====
        case 'add_tblpengalaman':
            $stmt=$conn->prepare("INSERT INTO tblpengalaman (nim,pengalaman) VALUES (?,?)");
            $stmt->bind_param("ss", $_POST['nim'], $_POST['pengalaman']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'edit_tblpengalaman':
            $stmt=$conn->prepare("UPDATE tblpengalaman SET pengalaman=? WHERE idPengalaman=?");
            $stmt->bind_param("si", $_POST['pengalaman'], $_POST['idPengalaman']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'delete_tblpengalaman':
            $stmt=$conn->prepare("DELETE FROM tblpengalaman WHERE idPengalaman=?");
            $stmt->bind_param("i", $_POST['idPengalaman']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;

        // ===== TBLKEAHLIAN =====
        case 'add_tblkeahlian':
            $stmt=$conn->prepare("INSERT INTO tblkeahlian (nim,keahlian) VALUES (?,?)");
            $stmt->bind_param("ss", $_POST['nim'], $_POST['keahlian']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'edit_tblkeahlian':
            $stmt=$conn->prepare("UPDATE tblkeahlian SET keahlian=? WHERE idKeahlian=?");
            $stmt->bind_param("si", $_POST['keahlian'], $_POST['idKeahlian']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'delete_tblkeahlian':
            $stmt=$conn->prepare("DELETE FROM tblkeahlian WHERE idKeahlian=?");
            $stmt->bind_param("i", $_POST['idKeahlian']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;

        // ===== TBLPUBLIKASI =====
        case 'add_tblpublikasi':
            $stmt=$conn->prepare("INSERT INTO tblpublikasi (nim,publikasi) VALUES (?,?)");
            $stmt->bind_param("ss", $_POST['nim'], $_POST['publikasi']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'edit_tblpublikasi':
            $stmt=$conn->prepare("UPDATE tblpublikasi SET publikasi=? WHERE idPublikasi=?");
            $stmt->bind_param("si", $_POST['publikasi'], $_POST['idPublikasi']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;
        case 'delete_tblpublikasi':
            $stmt=$conn->prepare("DELETE FROM tblpublikasi WHERE idPublikasi=?");
            $stmt->bind_param("i", $_POST['idPublikasi']);
            $stmt->execute(); echo json_encode(['success'=>true]); exit;

        default: echo json_encode(['success'=>false,'msg'=>'Action tidak dikenal']); exit;
    }
}

// Ambil data semua tabel untuk tampilan
function fetchTable($conn,$table){
    $res=$conn->query("SELECT * FROM $table");
    $rows=[]; if($res) while($r=$res->fetch_assoc()) $rows[]=$r;
    return $rows;
}
$profil=fetchTable($conn,'tblprofil');
$biodata=fetchTable($conn,'tblbiodata');
$hobi=fetchTable($conn,'tblhobi');
$menu=fetchTable($conn,'tblmenu');
$keahlian    = fetchTable($conn,'tblkeahlian');
$pengalaman  = fetchTable($conn,'tblpengalaman');
$publikasi   = fetchTable($conn,'tblpublikasi');
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Admin Panel MySIProfile</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="admin.css"></link>
    </head>
    <body>
        <h1>Admin Panel MySIProfile</h1>
        <div class="profile-panel">
            <a href="index.php"><button>Kembali ke Profil</button></a>
        </div>

        <div class="tab">
            <div class="table-header">
                <h2>Data Profil</h2>
                <button class="add" data-table="tblprofil">Tambah</button>
            </div>
            <table>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Univ</th>
                    <th>Prodi</th>
                    <th>Foto</th>
                    <th>X</th>
                    <th>FB</th>
                    <th>IG</th>
                    <th>Slogan</th>
                    <th>Aksi</th>
                </tr>
                <?php foreach($profil as $p): ?>
                    <tr>
                        <td><?=htmlspecialchars($p['nim'])?></td>
                        <td><?=htmlspecialchars($p['nama'])?></td>
                        <td><?=htmlspecialchars($p['univ'])?></td>
                        <td><?=htmlspecialchars($p['prodi'])?></td>
                        <td><?php if($p['foto']) echo '<img src="uploads/'.htmlspecialchars($p['foto']).'" style="width:50px;">'; ?></td>
                        <td><?=htmlspecialchars($p['akunX'])?></td>
                        <td><?=htmlspecialchars($p['akunFB'])?></td>
                        <td><?=htmlspecialchars($p['akunIG'])?></td>
                        <td><?=htmlspecialchars($p['slogan'])?></td>
                        <td>
                            <button class="edit" data-table="tblprofil" data-id="<?=htmlspecialchars($p['nim'])?>">Edit</button>
                            <button class="delete" data-table="tblprofil" data-id="<?=htmlspecialchars($p['nim'])?>">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="tab">
            <div class="table-header">
                <h2>Data Biodata</h2>
                <button class="add" data-table="tblbiodata">Tambah</button>
            </div>
            <table>
                <tr>
                    <th>ID</th>
                    <th>NIM</th>
                    <th>Agama</th>
                    <th>Tanggal Lahir</th>
                    <th>Tempat Lahir</th>
                    <th>Aksi</th>
                </tr>
                <?php foreach($biodata as $b): ?>
                    <tr>
                        <td><?=$b['idBiodata']?></td>
                        <td><?=$b['nim']?></td>
                        <td><?=$b['agama']?></td>
                        <td><?=$b['tglLahir']?></td>
                        <td><?=$b['tmpLahir']?></td>
                        <td>
                            <button class="edit" data-table="tblbiodata" data-id="<?=$b['idBiodata']?>">Edit</button>
                            <button class="delete" data-table="tblbiodata" data-id="<?=$b['idBiodata']?>">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="tab">
            <div class="table-header">
                <h2>Data Hobi</h2>
                <button class="add" data-table="tblhobi">Tambah</button>
            </div>
            <table>
                <tr><th>ID</th><th>NIM</th><th>Hobi</th><th>Aksi</th></tr>
                <?php foreach($hobi as $h): ?>
                    <tr>
                        <td><?=$h['idHobi']?></td>
                        <td><?=$h['nim']?></td>
                        <td><?=$h['hobi']?></td>
                        <td>
                            <button class="edit" data-table="tblhobi" data-id="<?=$h['idHobi']?>">Edit</button>
                            <button class="delete" data-table="tblhobi" data-id="<?=$h['idHobi']?>">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="tab">
            <div class="table-header">
                <h2>Data Keahlian</h2>
                <button class="add" data-table="tblkeahlian">Tambah</button>
            </div>
            <table>
                <tr><th>ID</th><th>NIM</th><th>Keahlian</th><th>Aksi</th></tr>
                <?php foreach($keahlian as $keh): ?>
                    <tr>
                        <td><?=$keh['idKeahlian']?></td>
                        <td><?=$keh['nim']?></td>
                        <td><?=$keh['keahlian']?></td>
                        <td>
                            <button class="edit" data-table="tblkeahlian" data-id="<?=$h['idHobi']?>">Edit</button>
                            <button class="delete" data-table="tblkeahlian" data-id="<?=$h['idHobi']?>">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="tab">
            <div class="table-header">
                <h2>Data Pengalaman</h2>
                <button class="add" data-table="tblpengalaman">Tambah</button>
            </div>
            <table>
                <tr><th>ID</th><th>NIM</th><th>Pengalaman</th><th>Aksi</th></tr>
                <?php foreach($pengalaman as $peng): ?>
                    <tr>
                        <td><?=$peng['idPengalaman']?></td>
                        <td><?=$peng['nim']?></td>
                        <td><?=$peng['pengalaman']?></td>
                        <td>
                            <button class="edit" data-table="tblpengalaman" data-id="<?=$h['idHobi']?>">Edit</button>
                            <button class="delete" data-table="tblpengalaman" data-id="<?=$h['idHobi']?>">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="tab">
            <div class="table-header">
                <h2>Data Publikasi</h2>
                <button class="add" data-table="tblpublikasi">Tambah</button>
            </div>
            <table>
                <tr><th>ID</th><th>NIM</th><th>Publikasi</th><th>Aksi</th></tr>
                <?php foreach($publikasi as $pub): ?>
                    <tr>
                        <td><?=$pub['idPublikasi']?></td>
                        <td><?=$pub['nim']?></td>
                        <td><?=$pub['publikasi']?></td>
                        <td>
                            <button class="edit" data-table="tblpublikasi" data-id="<?=$h['idHobi']?>">Edit</button>
                            <button class="delete" data-table="tblpublikasi" data-id="<?=$h['idHobi']?>">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <script>
            // Handler Add/Edit/Delete
            $(document).on('click','button.add,button.edit,button.delete',function(){
                let table=$(this).data('table');
                let id=$(this).data('id')||'';
                let action='';

                if($(this).hasClass('add')) action='add_'+table;
                else if($(this).hasClass('edit')) action='edit_'+table;
                else if($(this).hasClass('delete')) action='delete_'+table;

                if(action.includes('delete')){
                    if(!confirm('Hapus data ini?')) return;
                    $.post('',{action:action, idBiodata:id, idHobi:id, idMenu:id, nim:id},function(res){
                        location.reload();
                    },'json');
                    return;
                }

                // Form prompt
                let formHtml='';
                if(table=='tblprofil'){
                    let nim='', nama='', univ='', prodi='', akunX='', akunFB='', akunIG='', slogan='';
                    if(action=='edit_tblprofil'){
                        let tr=$(this).closest('tr');
                        nim=tr.find('td:eq(0)').text().trim();
                        nama=tr.find('td:eq(1)').text().trim();
                        univ=tr.find('td:eq(2)').text().trim();
                        prodi=tr.find('td:eq(3)').text().trim();
                        akunX=tr.find('td:eq(5)').text().trim();
                        akunFB=tr.find('td:eq(6)').text().trim();
                        akunIG=tr.find('td:eq(7)').text().trim();
                        slogan=tr.find('td:eq(8)').text().trim();
                    }
                    formHtml+='<form id="form_profil" enctype="multipart/form-data">';
                    formHtml+='<label><b>NIM</b></label><input type="text" name="nim" value="'+nim+'" '+(action.includes('edit')?'readonly':'')+'"><br>';
                    formHtml+='<label><b>Nama</b></label><input type="text" name="nama" value="'+nama+'"><br>';
                    formHtml+='<label><b>Univ</b></label><input type="text" name="univ" value="'+univ+'"><br>';
                    formHtml+='<label><b>Prodi</b></label><input type="text" name="prodi" value="'+prodi+'"><br>';
                    formHtml+='<label><b>Foto</b></label><input type="file" name="foto"><br>';
                    formHtml+='<label><b>Akun X</b></label><input type="text" name="akunX" value="'+akunX+'"><br>';
                    formHtml+='<label><b>Akun FB</b></label><input type="text" name="akunFB" value="'+akunFB+'"><br>';
                    formHtml+='<label><b>Akun IG</b></label><input type="text" name="akunIG" value="'+akunIG+'"><br>';
                    formHtml+='<label><b>Slogan</b></label><input type="text" name="slogan" value="'+slogan+'"><br>';
                    formHtml+='<button type="submit">Simpan</button>';
                    formHtml+='<button type="button" id="btn_cancel">Cancel</button>';
                    formHtml+='</form>';
                } else if(table=='tblbiodata'){
                    let idBiodata='', nimValue='', agama='', tglLahir='', tmpLahir='';
                    
                    if(action=='edit_tblbiodata'){
                        let tr = $(this).closest('tr');
                        idBiodata = tr.find('td:eq(0)').text().trim(); // ambil ID
                        nimValue = tr.find('td:eq(1)').text().trim();
                        agama = tr.find('td:eq(2)').text().trim();
                        tglLahir = tr.find('td:eq(3)').text().trim();
                        tmpLahir = tr.find('td:eq(4)').text().trim();
                    }

                    formHtml += '<form id="form_biodata">';
                    formHtml += '<input type="hidden" name="idBiodata" value="'+idBiodata+'">';
                    formHtml += '<label><b>NIM</b></label><select name="nim">';
                    <?php foreach($profil as $p): ?>
                        formHtml += '<option value="<?= $p['nim'] ?>"><?= $p['nim'] ?> - <?= $p['nama'] ?></option>';
                    <?php endforeach; ?>
                    formHtml += '</select><br>';
                    formHtml += '<label><b>Agama</b></label><input type="text" name="agama" value="'+agama+'"><br>';
                    formHtml += '<label><b>Tgl Lahir</b></label><input type="date" name="tglLahir" value="'+tglLahir+'"><br>';
                    formHtml += '<label><b>Tempat Lahir</b></label><input type="text" name="tmpLahir" value="'+tmpLahir+'"><br>';
                    formHtml += '<button type="submit">Simpan</button>';
                    formHtml += '<button type="button" id="btn_cancel">Cancel</button>';
                    formHtml += '</form>';
                } else if(table=='tblhobi'){
                    let idHobi='', nimValue='', hobiValue='';
                    if(action=='edit_tblhobi'){
                        let tr = $(this).closest('tr');
                        idHobi = tr.find('td:eq(0)').text().trim(); // ambil ID
                        nimValue = tr.find('td:eq(1)').text().trim(); // ambil NIM
                        hobiValue = tr.find('td:eq(2)').text().trim(); // ambil Hobi
                    }

                    // buat form
                    formHtml += '<form id="form_hobi">';
                    formHtml += '<input type="hidden" name="idHobi" value="'+idHobi+'">'; // simpan ID untuk edit
                    formHtml += '<label><b>NIM</b></label><select name="nim">';
                    <?php foreach($profil as $p): ?>
                        formHtml += '<option value="<?= $p['nim'] ?>"><?= $p['nim'] ?> - <?= $p['nama'] ?></option>';
                    <?php endforeach; ?>
                    formHtml += '</select><br>';
                    formHtml += '<label><b>Hobi</b></label><input type="text" name="hobi" value="'+hobiValue+'"><br>';
                    formHtml += '<button type="submit">Simpan</button>';
                    formHtml += '<button type="button" id="btn_cancel">Cancel</button>';
                    formHtml += '</form>';
                } else if(table=='tblpengalaman'){
                    let idPengalaman='', nimValue='', pengalamanValue='';
                    
                    if(action=='edit_tblpengalaman'){
                        let tr = $(this).closest('tr');
                        idPengalaman = tr.find('td:eq(0)').text().trim(); // ambil ID
                        nimValue = tr.find('td:eq(1)').text().trim();     // ambil NIM
                        pengalamanValue = tr.find('td:eq(2)').text().trim(); // ambil pengalaman
                    }

                    // buat form
                    formHtml += '<form id="form_pengalaman">';
                    formHtml += '<input type="hidden" name="idPengalaman" value="'+idPengalaman+'">'; // simpan ID untuk edit
                    formHtml += '<label><b>NIM</b></label><select name="nim">';
                    <?php foreach($profil as $p): ?>
                        formHtml += '<option value="<?= $p['nim'] ?>"><?= $p['nim'] ?> - <?= $p['nama'] ?></option>';
                    <?php endforeach; ?>
                    formHtml += '</select><br>';
                    formHtml += '<label><b>Pengalaman</b></label><input type="text" name="pengalaman" value="'+pengalamanValue+'"><br>';
                    formHtml += '<button type="submit">Simpan</button>';
                    formHtml += '<button type="button" id="btn_cancel">Cancel</button>';
                    formHtml += '</form>';
                } else if(table=='tblkeahlian'){
                    let idKeahlian='', nimValue='', keahlianValue='';
                    
                    if(action=='edit_tblkeahlian'){
                        let tr = $(this).closest('tr');
                        idKeahlian = tr.find('td:eq(0)').text().trim(); // ambil ID
                        nimValue = tr.find('td:eq(1)').text().trim();   // ambil NIM
                        keahlianValue = tr.find('td:eq(2)').text().trim(); // ambil keahlian
                    }

                    // buat form
                    formHtml += '<form id="form_keahlian">';
                    formHtml += '<input type="hidden" name="idKeahlian" value="'+idKeahlian+'">'; 
                    formHtml += '<label><b>NIM</b></label><select name="nim">';
                    <?php foreach($profil as $p): ?>
                        formHtml += '<option value="<?= $p['nim'] ?>"><?= $p['nim'] ?> - <?= $p['nama'] ?></option>';
                    <?php endforeach; ?>
                    formHtml += '</select><br>';
                    formHtml += '<label><b>Keahlian</b></label><input type="text" name="keahlian" value="'+keahlianValue+'"><br>';
                    formHtml += '<button type="submit">Simpan</button>';
                    formHtml += '<button type="button" id="btn_cancel">Cancel</button>';
                    formHtml += '</form>';
                } else if(table=='tblpublikasi'){
                    let idPublikasi='', nimValue='', publikasiValue='';
                    
                    if(action=='edit_tblpublikasi'){
                        let tr = $(this).closest('tr');
                        idPublikasi = tr.find('td:eq(0)').text().trim(); // ambil ID
                        nimValue = tr.find('td:eq(1)').text().trim();    // ambil NIM
                        publikasiValue = tr.find('td:eq(2)').text().trim(); // ambil publikasi
                    }

                    // buat form
                    formHtml += '<form id="form_publikasi">';
                    formHtml += '<input type="hidden" name="idPublikasi" value="'+idPublikasi+'">'; 
                    formHtml += '<label><b>NIM</b></label><select name="nim">';
                    <?php foreach($profil as $p): ?>
                        formHtml += '<option value="<?= $p['nim'] ?>"><?= $p['nim'] ?> - <?= $p['nama'] ?></option>';
                    <?php endforeach; ?>
                    formHtml += '</select><br>';
                    formHtml += '<label><b>Publikasi</b></label><input type="text" name="publikasi" value="'+publikasiValue+'"><br>';
                    formHtml += '<button type="submit">Simpan</button>';
                    formHtml += '<button type="button" id="btn_cancel">Cancel</button>';
                    formHtml += '</form>';
                }

                // tampilkan form
                let $div = $('<div>').css({
                    'position':'fixed',
                    'top':'10%',
                    'left':'50%',
                    'transform':'translateX(-50%)',
                    'background':'#f9f9f9',
                    'padding':'20px',
                    'border':'1px solid #555',
                    'z-index':9999,
                    'border-radius':'20px',
                    'box-shadow':'0 4px 8px rgba(0,0,0,0.2)',
                    'width':'500px'
                });
                $div.html(formHtml);
                $('body').append($div);

                $div.find('input, select').css({
                    'border-radius': '8px',
                    'padding': '6px 10px',
                    'border': '1px solid #aaa',
                    'margin-bottom': '10px',
                    'width': '100%',
                    'box-sizing': 'border-box'
                });
                $div.find('button[type="submit"]').css({
                    'background-color':'#28a745', // hijau
                    'color':'white',
                    'border':'none',
                    'padding':'10px 20px',
                    'border-radius':'5px',
                    'cursor':'pointer',
                    'margin-right':'10px'
                });
                $div.find('#btn_cancel').css({
                    'background-color':'red', // abu-abu muda
                    'color':'#fff',
                    'border':'none',
                    'padding':'10px 20px',
                    'border-radius':'5px',
                    'cursor':'pointer'
                });

                // handler cancel
                $div.find('#btn_cancel').click(function(){
                    $div.remove();
                });

                // handler submit
                $div.find('form').submit(function(e){
                    e.preventDefault();
                    let formData = new FormData(this);
                    formData.append('action', action);
                    $.ajax({
                        url:'',
                        type:'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        success: function(res){ 
                            if(res.success) location.reload();
                            else alert('Gagal: ' + (res.msg||'Unknown error'));
                        },
                        error: function(){ alert('Error AJAX'); }
                    });
                });
            });
        </script>

    </body>
</html>
