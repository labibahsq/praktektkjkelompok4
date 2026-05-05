<?php
// 1. Data Anggota Kelompok
$anggota = [
    "Bibah" => [
        "nama_lengkap" => "Labibah Sausan Qothrunnada",
        "panggilan"    => "Bibah",
        "kelas"        => "XI RPL 7",
        "alamat"       => "Jl. Contoh No. 1, Kota A",
        "foto"         => "bibah.jpg" 
    ],
    "Rizza" => [
        "nama_lengkap" => "Mauludia Naila Rizza Maula",
        "panggilan"    => "Rizza",
        "kelas"        => "XI RPL 7",
        "alamat"       => "Jl. Contoh No. 2, Kota B",
        "foto"         => "images/rizza.jpg" 
    ],
    "April" => [
        "nama_lengkap" => "Adinda Aprilia Saharani",
        "panggilan"    => "April",
        "kelas"        => "XI RPL 7",
        "alamat"       => "Jl. Contoh No. 3, Kota C",
        "foto"         => "images/april.jpg" 
    ],
    "Azka" => [
        "nama_lengkap" => "Mochammad Azka Hussein Iskandar",
        "panggilan"    => "Azka",
        "kelas"        => "XI RPL 7",
        "alamat"       => "Jl. Contoh No. 4, Kota D",
        "foto"         => "images/azka.jpg"
    ],
    "Melvin" => [
        "nama_lengkap" => "Melvin Andrea Ismiananta",
        "panggilan"    => "Melvin", // Saya perbaiki panggilannya dari 'Agus' ke 'Melvin'
        "kelas"        => "XI RPL 7",
        "alamat"       => "Jl. Contoh No. 5, Kota E",
        "foto"         => "melvin.jpg"
    ]
];

// 2. Logika Penentuan Profil (Default ke 'Bibah' agar tidak error)
$user_key = isset($_GET['user']) ? $_GET['user'] : 'Bibah';

// 3. Cek apakah kunci ada di array (Gunakan ucfirst untuk jaga-jaga input huruf kecil)
$check_key = ucfirst($user_key); 

if (array_key_exists($check_key, $anggota)) {
    $data = $anggota[$check_key];
} else {
    // Jika tidak ditemukan, paksa tampilkan Bibah daripada muncul error die()
    $data = $anggota['Bibah'];
    $check_key = 'Bibah';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Kelompok XI RPL 7</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f0f2f5; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            padding: 40px 20px;
            margin: 0;
        }
        
        /* Navigasi Nama Panggilan */
        .nav-kelompok { 
            margin-bottom: 30px; 
            display: flex; 
            gap: 12px; 
            flex-wrap: wrap; 
            justify-content: center;
        }
        .nav-kelompok a { 
            text-decoration: none; 
            padding: 10px 25px; 
            background: white; 
            color: #007bff; 
            border: 2px solid #007bff;
            border-radius: 30px; 
            font-weight: bold;
            transition: all 0.3s ease; 
        }
        .nav-kelompok a:hover { 
            background: #007bff; 
            color: white; 
        }
        .nav-kelompok a.active { 
            background: #007bff; 
            color: white; 
            box-shadow: 0 4px 10px rgba(0,123,255,0.3);
        }

        /* Card Profil */
        .card { 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            width: 100%;
            max-width: 400px; 
            text-align: center; 
            transition: transform 0.3s ease;
        }
        .card:hover { transform: translateY(-5px); }
        
        .card img { 
            width: 160px; 
            height: 160px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 6px solid #f0f2f5; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px; 
        }
        
        .card h2 { margin: 10px 0; color: #1a1a1a; font-size: 24px; }
        .card hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
        
        .info-row { 
            text-align: left; 
            margin-bottom: 12px; 
            font-size: 15px;
            line-height: 1.6;
        }
        .label { 
            font-weight: bold; 
            color: #007bff; 
            display: block;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
        .value { color: #444; }
    </style>
</head>
<body>

    <div class="nav-kelompok">
        <?php foreach ($anggota as $key => $person): ?>
            <a href="index.php?user=<?php echo $key; ?>" 
               class="<?php echo ($check_key == $key) ? 'active' : ''; ?>">
               <?php echo $person['panggilan']; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <img src="<?php echo $data['foto']; ?>" alt="Foto <?php echo $data['panggilan']; ?>" onerror="this.src='https://via.placeholder.com/160?text=No+Image'">
        <h2><?php echo $data['nama_lengkap']; ?></h2>
        <hr>
        
        <div class="info-row">
            <span class="label">Kelas</span>
            <span class="value"><?php echo $data['kelas']; ?></span>
        </div>
        
        <div class="info-row">
            <span class="label">Alamat</span>
            <span class="value"><?php echo $data['alamat']; ?></span>
        </div>
    </div>

</body>
</html>
