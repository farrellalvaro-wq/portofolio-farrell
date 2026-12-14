<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Farrell Alvaro</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
            color: #000000;
        }

        header {
            background-color: #222;
            color: white;
            text-align: center;
            padding: 30px;
        }

        nav {
            background-color: #333;
            text-align: center;
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 15px;
        }

        nav a:hover {
            color: #00bfff;
        }

        section {
            background-color: white;
            margin: 20px auto;
            padding: 30px;
            max-width: 800px;
        }

        .foto {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #333;
            color: white;
        }

        footer {
            background-color: #000000;
            color: white;
            text-align: center;
            padding: 20px;
        }

        button {
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <header>
        <h1>Farrell Alvaro</h1>
        <p>Mahasiswa | Web Developer Pemula</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#tentang">Tentang Saya</a>
        <a href="#skill">Skill</a>
        <a href="#kontak">Kontak</a>
    </nav>

    <section id="home">
        <h2>Halo, Saya Farrell Alvaro</h2>

        <img src="porto.jpeg" alt="Foto Farrell" class="foto">

        <p>
            Selamat datang di website portofolio saya.
            Saya adalah mahasiswa teknik informatika yang tertarik dengan dunia
            teknologi dan pemrograman.
        </p>
    </section>

    
    <section id="tentang">
        <h2>Tentang Saya</h2>

        <p>
            Saya sedang belajar membuat website menggunakan
            HTML dan CSS. Saya juga tertarik mempelajari
            pemrograman dan database.
        </p>

        <table>
            <tr>
                <th>Data</th>
                <th>Keterangan</th>
            </tr>

            <tr>
                <td>Nama</td>
                <td>Farrell Alvaro</td>
            </tr>

            <tr>
                <td>Status</td>
                <td>Mahasiswa</td>
            </tr>

            <tr>
                <td>Jurusan</td>
                <td>Teknik informatika</td>
            </tr>

            <tr>
                <td>Hobi</td>
                <td>Jalan-jalan</td>
            </tr>
        </table>
    </section>

    <section id="skill">
        <h2>Skill</h2>

        <ul>
            <li>HTML</li>
            <li>CSS</li>
            <li>Python</li>
            <li>Database</li>
        </ul>
    </section>

    <section id="kontak">
        <h2>Kontak Saya</h2>

        <iframe name="kotak_kirim_tersembunyi" style="display:none;"></iframe>

        <form action="" target="kotak_kirim_tersembunyi">
            <label>Nama:</label><br>
            <input type="text" placeholder="Masukkan nama" required>
            <br><br>

            <label>Email:</label><br>
            <input type="email" placeholder="Masukkan email" required>
            <br><br>

            <label>Pesan:</label><br>
            <textarea rows="5" placeholder="Tulis pesan" required></textarea>
            <br><br>
            <button type="submit">Kirim</button>
        </form>
    </section>

    <!-- Footer -->
    <footer>
        
    </footer>

</body>

</html>