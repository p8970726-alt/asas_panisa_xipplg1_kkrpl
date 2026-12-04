
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SMKN 4 Tasikmalaya - PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
    scroll-behavior: smooth;
}

body {
    background: #f5f5f5;
}

/* NAVBAR */
.navbar {
    width: 100%;
    height: 58px;
    background: #70d995;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 20px;
}

.logo {
    width: 48px;
    height: 58px;
    background: white;
    position: relative;
    overflow: hidden;
}

.logo::before {
    content: "";
    position: absolute;
    width: 30px;
    height: 75px;
    background: #168a9c;
    transform: rotate(-12deg);
    left: 5px;
    top: -5px;
}

.logo::after {
    content: "";
    position: absolute;
    width: 38px;
    height: 38px;
    background: #239ba6;
    border-radius: 50%;
    right: -8px;
    top: 2px;
}

.brand h3 {
    font-size: 14px;
    font-weight: normal;
}

.navbar nav {
    display: flex;
    gap: 65px;
    margin-right: 40px;
}

.navbar nav a {
    color: black;
    text-decoration: none;
    font-size: 14px;
}

.navbar nav a:hover {
    color: white;
}

/* DASHBOARD */
.container {
    width: 95%;
    max-width: 1100px;
    margin: 10px auto;
    background: white;
    min-height: 450px;
    padding-bottom: 60px;
}

.informasi {
    background: #b9dfad;
    display: flex;
    align-items: center;
    gap: 35px;
    padding: 15px;
    min-height: 155px;
}

.logo-pplg {
    width: 125px;
    height: 128px;
    background: white;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
}

.logo-pplg::before {
    content: "";
    position: absolute;
    background: #168a9b;
    width: 40px;
    height: 160px;
    transform: rotate(-12deg);
    left: 15px;
    top: -10px;
}

.logo-pplg::after {
    content: "";
    position: absolute;
    width: 80px;
    height: 80px;
    background: linear-gradient(120deg, #168a9b, #42c9a1);
    border-radius: 50%;
    right: -1px;
    top: 0;
}

.deskripsi {
    flex: 1;
    font-size: 13px;
    line-height: 1.35;
    color: black;
}

/* FASILITAS */
.judul {
    padding: 15px 5px;
    font-size: 17px;
    font-weight: normal;
}

.fasilitas {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    padding: 15px;
}

.card {
    background: #bce8b3;
    text-align: center;
    min-height: 160px;
    padding: 15px;
}

.card img {
    width: 100%;
    height: 75px;
    object-fit: cover;
}

.card p {
    font-size: 16px;
    margin-top: 25px;
}

/* DATA GURU */
#data-guru {
    padding: 15px;
    background: #b9e8b4;
    min-height: 400px;
    margin-top: 30px;
}

#data-guru .judul {
    background: white;
    margin: -15px -15px 20px;
    padding: 18px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #a1dfa0;
    font-size: 14px;
}

th {
    text-align: left;
    font-weight: normal;
    padding: 13px;
    background: #a2dda0;
}

td {
    padding: 14px 13px;
    border-bottom: 1px solid #83c98a;
}

tr:hover {
    background: #8bd990;
}

/* ABOUT */
#about {
    background: #b9e8b4;
    min-height: 350px;
    text-align: center;
    margin-top: 30px;
    padding: 20px;
}

#about h2 {
    font-size: 18px;
    font-weight: normal;
    margin: 25px;
}

.foto {
    width: 130px;
    height: 150px;
    background: white;
    margin: auto;
    padding: 5px;
}

.foto img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profil-nama {
    margin-top: 15px;
    font-size: 14px;
}

/* FOOTER */
footer {
    background: #70d995;
    text-align: center;
    padding: 18px;
    font-size: 12px;
}

/* RESPONSIVE */
@media(max-width: 650px) {
    .navbar {
        height: auto;
        padding: 10px;
        flex-direction: column;
        gap: 12px;
    }

    .brand {
        gap: 10px;
    }

    .logo {
        height: 40px;
    }

    .navbar nav {
        gap: 20px;
        margin: 10px 0;
    }

    .informasi {
        flex-direction: column;
        align-items: flex-start;
    }

    .fasilitas {
        grid-template-columns: repeat(2, 1fr);
    }

    .card p {
        font-size: 13px;
    }

    .deskripsi {
        font-size: 12px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        min-width: 650px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="brand">
        <div class="logo"></div>
        <h3>SMKN 4 TASIKMALAYA</h3>
    </div>

    <nav>
        <a href="#dashboard">Dashboard</a>
        <a href="#data-guru">Data Guru</a>
        <a href="#about">About</a>
    </nav>
</header>

<!-- DASHBOARD -->
<section id="dashboard" class="container">

    <div class="informasi">
        <div class="logo-pplg"></div>

        <div class="deskripsi">
            <p>
                <b>PPLG</b> adalah singkatan dari Pengembangan Perangkat
                Lunak dan Gim yaitu salah satu program keahlian di
                Sekolah Menengah Kejuruan (SMK) yang berfokus pada
                pembuatan, pengembangan, pengujian, dan pemeliharaan
                perangkat lunak serta penerapan teknologi digital.
                Jurusan ini merupakan perubahan nama dari
                <b>RPL (Rekayasa Perangkat Lunak)</b>.
            </p>
        </div>
    </div>

    <h2 class="judul">Fasilitas Jurusan</h2>

    <div class="fasilitas">

        <div class="card">
            <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?w=500"
            alt="Lab Komputer">
            <p>Lab komputer</p>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=500"
            alt="Lab Desain">
            <p>Lab Desain</p>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=500"
            alt="Lab Desain">
            <p>Lab Desain</p>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=500"
            alt="Ruang Pembelajaran">
            <p>Ruang Pembelajaran</p>
        </div>

    </div>
</section>

<!-- DATA GURU -->
<section id="data-guru" class="container">

    <h2 class="judul">Data Guru</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Mata Pelajaran</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>P.Taufik H, S.KOM</td>
                    <td>131760000968765</td>
                    <td>Kaprodi PPLG</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>P.Zul Hilmi, S.T</td>
                    <td>1512600096198659</td>
                    <td>Kabeng PPLG</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>P.Andi M.P.S.Kom</td>
                    <td>145680098765432</td>
                    <td>Konsentrasi Keahlian Figma</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>P.Bintang A.W, S.T</td>
                    <td>198765321009879</td>
                    <td>Konsentrasi Keahlian Laravel</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>P.Adil Iasan, S.T</td>
                    <td>143128009376254</td>
                    <td>Konsentrasi Keahlian CSS</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="container">

    <h2>Profil Pembuat</h2>

    <div class="foto">
        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400"
        alt="Foto Pembuat">
    </div>

    <p class="profil-nama">Nama Pembuat</p>
</section>

<footer>
    SMKN 4 TASIKMALAYA | Jurusan PPLG
</footer>

</body>
</html>
