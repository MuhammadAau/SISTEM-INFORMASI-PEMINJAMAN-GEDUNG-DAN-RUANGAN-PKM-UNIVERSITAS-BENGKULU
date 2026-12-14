<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $borrower_name = htmlspecialchars($_POST['borrower_name']);
    $tema = htmlspecialchars($_POST['tema']);
    $instansi = htmlspecialchars($_POST['instansi']);
    $reservation_date = htmlspecialchars($_POST['reservation_date']);
    $reservation_time = htmlspecialchars($_POST['reservation_time']);
    $facilities = htmlspecialchars($_POST['facilities']);
    $nomor_surat = htmlspecialchars($_POST['nomor_surat']);
    $committee_name = htmlspecialchars($_POST['committee_name']);
    $nip_committee = htmlspecialchars($_POST['nip_committee']);
    $jabatan_ketum = htmlspecialchars($_POST['jabatan_committee']);
    $nama_ketupat = htmlspecialchars($_POST['name_ketupat']);
    $nip_ketupat = htmlspecialchars($_POST['nip_ketupat']);
    $jabatan_ketupat = htmlspecialchars($_POST['jabatan_ketupat']);
    $formatted_date = date("l, d F Y", strtotime($reservation_date));

    // Check if uploads directory exists, if not, create it
    $uploadDir = 'uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);  // Make sure the directory is writable
    }

    // Handle file upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $logo = $_FILES['logo'];
        $logoPath = $uploadDir . basename($logo['name']);
        
        if (move_uploaded_file($logo['tmp_name'], $logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
            $logoSrc = 'data:' . mime_content_type($logoPath) . ';base64,' . $logoData;
        } else {
            die('Error uploading logo');
        }
    } else {
        die('Logo upload failed');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">
    <title>Generated Letter</title>
    <style>
        /* Ensure the document is A4 size */
        @page {
            size: A4;
            margin: 20mm;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .kop {
            width: 100%;
            border-collapse: collapse;
        }

        .kop .logo {
            width: 100px;
        }

        .kop .kop-text {
            text-align: center;
            font-size: 12px;
        }

        .kop .kop-text font {
            display: block;
        }

        .letter {
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #000;
        }

        .tandatangan {
            margin-top: 5px;
            display: flex;
            justify-content: space-between;
            text-align: center;
            line-height: 1;
        }

        .tandatangan .section {
            width: 50%;
        }

        .tandatangan .center-section {
            margin-top: 120px;
            width: 50%;
            text-align: center;
        }
        .right-align {
            line-height: 1;
            text-align: right;
        }

        .ttd {
            width: 100px;
        }

        .stempel {
            width: 120px;
        }

        .parent {
            position: relative;
        }

        /* Additional styling for better layout */
        p {
            line-height: 1.5;
            font-size: 12px;
        }

        .kop-text {
            font-size: 14px;
        }

        .kop-text font {
            font-size: 14px;
        }
        
        /* Style for logos */
        .kop .left-logo {
            width: 100px;
        }

        .kop .right-logo {
            width: 100px;
        }

    </style>
</head>
<body>
    <table class="kop">
        <tr>
            <td>
                <img class="left-logo" src="data:image/png;base64,<?php echo base64_encode(file_get_contents('assets/img/unib.png')); ?>" alt="logo">
            </td>
            <td class="kop-text">
                <center>
                    <font size="4">KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</font>
                    <font size="4"><b>UNIVERSITAS BENGKULU</b></font>
                    <font size="4"><b><?php echo $instansi; ?></b></font>
                    <font size="2">Jalan WR. Supratman Kandang Limun Bengkulu 38371A</font>
                    <font size="2">Telepon: (0736) 21170, Psw.203-232, 21186 Faksimile: (0736) 21186</font>
                </center>
            </td>
            <td>
                <img class="right-logo" src="<?php echo $logoSrc; ?>" alt="logo">
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <hr>
            </td>
        </tr>
    </table>
    <p> Nomor   : <?php echo $nomor_surat; ?> <br> Perihal : <b>Peminjaman Ruangan</b></p>
    <div >
        <p>
        Yth. <b>Wakil Rektor Bidang Sumber Daya Universitas Bengkulu</b><br>
        Di tempat <br><br>
        Assalamu’alaikum Warohmatullahi Wabarakatuh <br>
        Segala puji hanyalah milik Allah SWT. Shalawat dan salam semoga tetap tercurahkan kepada Nabi Muhammad SAW. <br>
        Sehubungan dengan akan diadakannya <?php echo $borrower_name; ?> 
        dengan tema "<?php echo $tema; ?>"
        oleh <?php echo $instansi; ?>,
        yang akan dilaksanakan pada: <br><br>

        <b> Hari, Tanggal : <?php echo $formatted_date; ?></b><br>
        <b>Pukul         : <?php echo $reservation_time; ?></b><br>
        <b>Tempat        : <?php echo $facilities; ?></b><br><br>

        Maka dengan ini kami sampaikan permohonan peminjaman pada tanggal tersebut, demi kelancaran dan kesuksesan acara ini, kami mohon kepada Bapak agar dapat memenuhinya. <br>
        Demikianlah Surat Peminjaman ini kami buat, atas perhatian dan kerjasamanya kamiucapkan terimakasih. <br>
        Wassalamu’alaikum Warahmatullahi Wabarakatuh
        </p>
    </div>    
    <p class="right-align">Bengkulu, <?php echo date("d F Y"); ?></p>
    <div class="tandatangan">

        <div class="section">
            <p><?php echo $jabatan_ketum; ?><br><?php echo $instansi; ?></p><br><br>
            <p><?php echo $committee_name; ?><br>NIP <?php echo $nip_committee; ?></p>
        </div>
        <div class="section center-section">
            <p>Menyetujui,<br>Wakil Rektor Bidang Kemahasiswaan<br>Universitas Bengkulu</p><br><br>
            <p>Prof. Dr. Candra Irawan, S.H., M.Hum<br>NIP 1973101519970221001</p>
        </div>
        <div class="section">
            <p><?php echo $jabatan_ketupat; ?><br><?php echo $instansi; ?></p> <br><br>
            <p><?php echo $nama_ketupat; ?><br>NIP <?php echo $nip_ketupat; ?></p>
        </div>
    </div><br>
</body>
</html>
