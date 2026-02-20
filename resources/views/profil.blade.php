<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa Kreatif</title>
    <style>
        /* Menggunakan font yang lebih modern */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        body { 
            font-family: 'Poppins', sans-serif; 
            /* Gradient Background agar tidak flat */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh;
            margin: 0;
        }

        .card { 
            background: white; 
            padding: 30px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
            width: 350px; 
            text-align: center; 
            transition: transform 0.3s ease; /* Efek saat mouse mendekat */
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .profile-img { 
            width: 140px; 
            height: 140px; 
            border-radius: 50%; 
            object-fit: cover; 
            margin-bottom: 20px; 
            border: 5px solid #f0f0f0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h1 { 
            color: #2c3e50; 
            font-size: 22px; 
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-badge {
            background: #e1f5fe;
            color: #039be5;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }

        .info { 
            text-align: left; 
            margin-top: 10px; 
        }

        .info-item {
            background: #f8f9fa;
            margin: 10px 0;
            padding: 12px 15px;
            border-radius: 10px;
            border-left: 4px solid #764ba2; /* Aksen warna ungu */
        }

        .info-item strong {
            display: block;
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
        }

        .info-item span {
            color: #333;
            font-weight: 500;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="card">
        <img src="https://github.com/KotaroGIYU/pp/blob/main/foto%20formal.jpg?raw=true" alt="Foto Profil" class="profile-img">
        
        <h1>Andika Wicaksana</h1>
        <div class="status-badge">Mahasiswa Aktif</div>
        
        <div class="info">
            <div class="info-item">
                <strong>NIM</strong>
                <span>32241618</span>
            </div>
            <div class="info-item">
                <strong>Program Studi</strong>
                <span>Komputerisasi Akuntansi</span>
            </div>
            <div class="info-item">
                <strong>Tahun Akademik</strong>
                <span>2025/2026</span>
            </div>
        </div>
    </div>
</body>
</html>