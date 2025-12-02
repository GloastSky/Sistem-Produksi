<?php
include 'koneksi.php';

if (!isset($_GET['menu'])) {
    http_response_code(400);
    echo "Param 'menu' diperlukan.";
    exit;
}

$nim  = isset($_GET['nim']) ? $_GET['nim'] : '';
$menu = $_GET['menu'];

// helper hobi
function generateHobiHTML($conn, $nim) {
    $html = "";
    $stmt = $conn->prepare("SELECT hobi FROM tblhobi WHERE nim = ?");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        while ($r = $res->fetch_assoc()) {
            $html .= "<li>" . htmlspecialchars($r['hobi']) . "</li>";
        }
    } else {
        $html = "<li>Tidak ada hobi</li>";
    }
    $stmt->close();
    return $html;
}

function generateBiodataHTML($conn, $nim) {
    $html = "<h2>Biodata</h2>";
    $stmt = $conn->prepare("SELECT p.nim, p.nama, p.univ, p.prodi, p.foto, p.akunX, p.akunFB, p.akunIG, p.slogan, b.agama, b.tglLahir, b.tmpLahir
                            FROM tblprofil p
                            LEFT JOIN tblbiodata b ON b.nim = p.nim
                            WHERE p.nim = ? LIMIT 1");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    if ($row) {
        $html .= "<p><strong>NIM:</strong> " . htmlspecialchars($row['nim']) . "</p>";
        $html .= "<p><strong>Nama:</strong> " . htmlspecialchars($row['nama']) . "</p>";
        $html .= "<p><strong>Program Studi:</strong> " . htmlspecialchars($row['prodi']) . " — " . htmlspecialchars($row['univ']) . "</p>";
        $html .= "<p><strong>Agama:</strong> " . htmlspecialchars($row['agama'] ?? '-') . "</p>";
        $html .= "<p><strong>Tanggal Lahir:</strong> " . (!empty($row['tglLahir']) ? htmlspecialchars($row['tglLahir']) : '-') . "</p>";
        $html .= "<p><strong>Tempat Lahir:</strong> " . htmlspecialchars($row['tmpLahir'] ?? '-') . "</p>";
    } else {
        $html .= "<p>Data biodata tidak tersedia untuk NIM ini.</p>";
    }
    return $html;
}

function generateFooterHTML($conn, $nim) {
    $stmt = $conn->prepare("SELECT slogan FROM tblprofil WHERE nim = ? LIMIT 1");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    $slogan = $row['slogan'] ?? ''; // ← jika belum ada, default ke string kosong

    $html = '<footer class="profile-footer">';
    if (!empty($slogan)) {
        $html .= '<p>' . htmlspecialchars($slogan) . '</p>';
    } else {
        $html .= '<p>Profil belum memiliki slogan.</p>';
    }
    $html .= '</footer>';

    return $html;
}
// menu handlers (html fragments)
if ($menu === 'biodata') {
    echo generateBiodataHTML($conn, $nim);
    exit;
}

if ($menu === 'pendidikan') {
    $stmt = $conn->prepare("SELECT sd, sdTahunMulai, sdTahunSampai, smp, smpTahunMulai, smpTahunSampai, sma, smaTahunMulai, smaTahunSampai, s1 FROM tblpendidikan WHERE nim = ? LIMIT 1");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    echo "<h2>Pendidikan</h2><ul>";
    if ($row) {
        echo "<li>" . htmlspecialchars($row['sd']) . " (" . htmlspecialchars($row['sdTahunMulai']) . " - " . htmlspecialchars($row['sdTahunSampai']) . ")</li>";
        echo "<li>" . htmlspecialchars($row['smp']) . " (" . htmlspecialchars($row['smpTahunMulai']) . " - " . htmlspecialchars($row['smpTahunSampai']) . ")</li>";
        echo "<li>" . htmlspecialchars($row['sma']) . " (" . htmlspecialchars($row['smaTahunMulai']) . " - " . htmlspecialchars($row['smaTahunSampai']) . ")</li>";
        echo "<li>" . htmlspecialchars($row['s1']) . "</li>";
    } else {
        echo "<li>Data pendidikan tidak tersedia.</li>";
    }
    echo "</ul>";
    exit;
}

if ($menu === 'pengalaman') {
    $stmt = $conn->prepare("SELECT pengalaman FROM tblpengalaman WHERE nim = ?");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $res = $stmt->get_result();
    echo "<h2>Pengalaman</h2><ul>";
    if ($res && $res->num_rows > 0) {
        while ($r = $res->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($r['pengalaman']) . "</li>";
        }
    } else {
        echo "<li>Tidak ada pengalaman.</li>";
    }
    echo "</ul>";
    $stmt->close();
    exit;
}

if ($menu === 'keahlian') {
    $stmt = $conn->prepare("SELECT keahlian FROM tblkeahlian WHERE nim = ?");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $res = $stmt->get_result();
    echo "<h2>Keahlian</h2><ul>";
    if ($res && $res->num_rows > 0) {
        while ($r = $res->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($r['keahlian']) . "</li>";
        }
    } else {
        echo "<li>Tidak ada keahlian.</li>";
    }
    echo "</ul>";
    $stmt->close();
    exit;
}

if ($menu === 'publikasi') {
    $stmt = $conn->prepare("SELECT publikasi FROM tblpublikasi WHERE nim = ?");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $res = $stmt->get_result();
    echo "<h2>Publikasi</h2><ul>";
    if ($res && $res->num_rows > 0) {
        while ($r = $res->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($r['publikasi']) . "</li>";
        }
    } else {
        echo "<li>Tidak ada publikasi.</li>";
    }
    echo "</ul>";
    $stmt->close();
    exit;
}

// mode full: return biodata html + hobi html + profil raw fields (JSON)
if ($menu === 'full') {
    $biodataHTML = generateBiodataHTML($conn, $nim);
    $hobiHTML = generateHobiHTML($conn, $nim);
    $footerHTML = generateFooterHTML($conn, $nim); // ← tambahkan ini

    $stmt = $conn->prepare("
        SELECT nim, nama, univ, prodi, foto, akunX, akunFB, akunIG, slogan 
        FROM tblprofil 
        WHERE nim = ? 
        LIMIT 1
    ");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $res = $stmt->get_result();
    $profil = $res->fetch_assoc();
    $stmt->close();

    if (!$profil) {
        http_response_code(404);
        echo json_encode(['error' => 'Profil tidak ditemukan']);
        exit;
    }

    $response = [
        'biodata' => $biodataHTML,
        'hobi'    => $hobiHTML,
        'footer'  => $footerHTML, // ← kirimkan footer juga (dipakai jika mau update full)
        'profil'  => [
            'nim'    => $profil['nim'],
            'nama'   => $profil['nama'],
            'univ'   => $profil['univ'],
            'prodi'  => $profil['prodi'],
            'foto'   => $profil['foto'],
            'akunX'  => $profil['akunX'],
            'akunFB' => $profil['akunFB'],
            'akunIG' => $profil['akunIG'],
            'slogan' => $profil['slogan']
        ]
    ];

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response);
    exit;
}

http_response_code(404);
echo "Menu tidak ditemukan.";
exit;
