<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Pribadi - Andika Wicaksana</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --bg-color: #f1f5f9;
            --text-dark: #1e293b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .container {
            background: white;
            max-width: 850px;
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
        }

        /* Sidebar Kiri */
        .sidebar {
            background: #1e293b;
            color: white;
            padding: 40px 30px;
            flex: 1;
            min-width: 280px;
            text-align: center; /* Foto diletakkan di tengah sidebar */
        }

        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #38bdf8;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .sidebar h2 {
            font-size: 24px;
            margin-bottom: 5px;
            color: #fff;
        }

        .sidebar p.profesi {
            color: #94a3b8;
            font-weight: 300;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .contact-info {
            margin-top: 40px;
            text-align: left;
        }

        .contact-info h3 {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #38bdf8;
            margin-bottom: 15px;
            border-bottom: 1px solid #334155;
            padding-bottom: 5px;
        }

        .contact-info p {
            font-size: 13px;
            margin-bottom: 12px;
            color: #cbd5e1;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Konten Kanan */
        .main-content {
            flex: 2;
            padding: 45px;
            min-width: 300px;
        }

        section {
            margin-bottom: 40px;
        }

        h3.section-title {
            font-size: 18px;
            border-left: 5px solid var(--primary-color);
            padding-left: 15px;
            margin-bottom: 20px;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        p {
            line-height: 1.7;
            color: var(--secondary-color);
            font-size: 15px;
        }

        .edu-item {
            border-left: 2px solid #e2e8f0;
            padding-left: 20px;
            margin-left: 10px;
        }

        /* Skill Bar */
        .skill-item { margin-bottom: 18px; }
        .skill-name {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-bottom: 6px;
            font-weight: 600;
        }
        .progress-bar {
            background: #f1f5f9;
            height: 8px;
            border-radius: 10px;
        }
        .progress {
            background: linear-gradient(90deg, #2563eb, #38bdf8);
            height: 100%;
            border-radius: 10px;
        }

        @media (max-width: 600px) {
            .container { flex-direction: column; }
            .sidebar { min-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="sidebar">
            <img src="https://github.com/KotaroGIYU/pp/blob/main/foto%20formal.jpg?raw=true" alt="Andika Wicaksana" class="profile-img">
            
            <h2>Andika Wicaksana</h2>
            <p class="profesi">Mahasiswa Komputerisasi Akuntansi</p>

            <div class="contact-info">
                <h3>Hubungi Saya</h3>
                <p>📧 andikawicaksana2006@email.com</p>
                <p>📍 Cirebon, Indonesia</p>
            </div>
        </div>

        <div class="main-content">
            <section>
                <h3 class="section-title">Tentang Saya</h3>
                <p>Saya adalah mahasiswa yang bersemangat dalam menggabungkan ilmu akuntansi dengan teknologi informasi. Memiliki minat besar pada pengembangan web dan optimasi sistem informasi untuk membantu efisiensi bisnis masa depan.</p>
            </section>

            <section>
                <h3 class="section-title">Pendidikan</h3>
                <div class="edu-item">
                    <strong>D3 Komputerisasi Akuntansi</strong><br>
                    <span style="color: var(--primary-color);">STMIK IKMI Cirebon</span><br>
                    <small>2025 - Sekarang</small>
                </div>
            </section>

            <section>
                <h3 class="section-title">Keahlian Teknis</h3>
                
                <div class="skill-item">
                    <div class="skill-name"><span>HTML & CSS</span> <span>80%</span></div>
                    <div class="progress-bar"><div class="progress" style="width: 80%;"></div></div>
                </div>

                <div class="skill-item">
                    <div class="skill-name"><span>Laravel</span> <span>60%</span></div>
                    <div class="progress-bar"><div class="progress" style="width: 60%;"></div></div>
                </div>

                <div class="skill-item">
                    <div class="skill-name"><span>Web Design (UI/UX)</span> <span>70%</span></div>
                    <div class="progress-bar"><div class="progress" style="width: 70%;"></div></div>
                </div>
            </section>
        </div>
    </div>

</body>
</html>