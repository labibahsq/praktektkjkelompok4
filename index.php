<?php
$anggota = [
    "Bibah" => [
        "nama_lengkap" => "Labibah Sausan Qothrunnada",
        "panggilan"    => "Bibah",
        "kelas"        => "XI RPL 7",
        "foto"         => "bibah.jpg" 
    ],

    "Rizza" => [
        "nama_lengkap" => "Mauludia Naila Rizza Maula",
        "panggilan"    => "Rizza",
        "kelas"        => "XI RPL 7",
        "foto"         => "images/rizza.jpg" 
    ],

    "April" => [
        "nama_lengkap" => "Adinda Aprilia Saharani",
        "panggilan"    => "April",
        "kelas"        => "XI RPL 7",
        "foto"         => "images/april.jpg" 
    ],

    "Azka" => [
        "nama_lengkap" => "Mochammad Azka Hussein Iskandar",
        "panggilan"    => "Azka",
        "kelas"        => "XI RPL 7",
        "foto"         => "images/azka.jpg"
    ],
    "Melvin" => [
        "nama_lengkap" => "Melvin Andrea Ismiananta ",
        "panggilan"    => "Agus",
        "kelas"        => "XI RPL 7",
        "foto"         => "melvin.jpg"
    ]
];

$user_key = isset($_GET['user']) ? $_GET['user'] : 'budi';

if (array_key_exists($user_key, $anggota)) {
    $data = $anggota[$user_key];
} else {
    die("Data anggota tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Kelompok</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f9; display: flex; flex-direction: column; align-items: center; padding: 20px; }
        
        /* Navigasi Nama Panggilan */
        .nav-kelompok { margin-bottom: 30px; display: flex; gap: 10px; }
        .nav-kelompok a { text-decoration: none; padding: 10px 20px; background: #007bff; color: white; border-radius: 20px; transition: 0.3s; }
        .nav-kelompok a:hover { background: #0056b3; }
        .nav-kelompok a.active { background: #333; }

        /* Card Profil */
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        .card img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 5px solid #007bff; margin-bottom: 15px; }
        .card h2 { margin: 10px 0; color: #333; }
        .card p { margin: 5px 0; color: #666; }
        .label { font-weight: bold; color: #007bff; }
    </style>
</head>
<body>

    <div class="nav-kelompok">
        <?php foreach ($anggota as $key => $person): ?>
            <a href="index.php?user=<?php echo $key; ?>" 
               class="<?php echo ($user_key == $key) ? 'active' : ''; ?>">
               <?php echo $person['panggilan']; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <img src="<?php echo $data['foto']; ?>" alt="Foto Profil">
        <h2><?php echo $data['nama_lengkap']; ?></h2>
        <hr>
        <p><span class="label">Kelas:</span> <?php echo $data['kelas']; ?></p>
        <p><span class="label">Alamat:</span> <?php echo $data['alamat']; ?></p>
    </div>

</body>
</html>