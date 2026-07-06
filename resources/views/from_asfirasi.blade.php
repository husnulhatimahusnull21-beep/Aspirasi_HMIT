<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Aspirasi</title>
    <style>
        /* Mengatur latar belakang halaman menjadi gelap seperti di gambar */
        body {
            background-color: #0f172a;
            color: #ffffff;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Kotak form utama (Card) */
        .card {
            background-color: #1e293b;
            padding: 30px;
            border-radius: 12px;
            width: 400px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        h2 {
            color: #06b6d4; /* Warna cyan untuk judul */
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .sub-title {
            font-size: 12px;
            color: #fbbf24; /* Warna kuning untuk TEKNIK: RAW SQL */
            font-weight: bold;
            margin-bottom: 25px;
        }

        /* Mengatur posisi label dan input agar rapi ke bawah */
        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 14px;
            color: #94a3b8;
            margin-bottom: 5px;
        }

        /* Desain kolom input dan textarea */
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            background-color: #0f172a;
            border: 1px solid #334155;
            border-radius: 6px;
            color: #ffffff;
            font-size: 14px;
            box-sizing: border-box;
        }

        /* Efek garis biru menyala saat kolom diklik */
        input:focus, textarea:focus {
            outline: none;
            border-color: #06b6d4;
        }

        textarea {
            resize: none;
            height: 100px;
        }

        /* Mengatur posisi tombol berdampingan */
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            width: 48%;
            font-size: 14px;
        }

        /* Tombol Kembali (Abu-abu) */
        .btn-back {
            background-color: #334155;
            color: #ffffff;
        }

        /* Tombol Kirim Data (Cyan/Biru Muda) */
        .btn-submit {
            background-color: #06b6d4;
            color: #0f172a;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Kirim Aspirasi</h2>
        <div class="sub-title">TEKNIK: RAW SQL</div>

        <!-- Form Laravel -->
        <form action="{{ route('aspirasi.store') }}" method="POST">
            @csrf <!-- Wajib di Laravel agar tidak error 419 -->

            <!-- Input Nama Anggota -->
            <div class="form-group">
                <label for="nama_anggota">Nama Anggota</label>
                <input type="text" id="nama_anggota" name="nama_anggota" placeholder="Masukkan nama Anda..." required>
            </div>

            <!-- Input NIM -->
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" placeholder="Masukkan NIM Anda..." required>
            </div>

            <!-- Input Pesan Aspirasi -->
            <div class="form-group">
                <label for="pesan">Pesan Aspirasi</label>
                <textarea id="pesan" name="pesan" placeholder="Tulis aspirasi Anda di sini..." required></textarea>
            </div>

            <!-- Tombol Aksi -->
            <div class="button-group">
                <button type="button" class="btn btn-back" onclick="history.back()">Kembali</button>
                <button type="submit" class="btn btn-submit">Kirim Data</button>
            </div>
        </form>
    </div>

</body>
</html>