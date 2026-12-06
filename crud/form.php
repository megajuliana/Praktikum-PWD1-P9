<?php
require_once __DIR__ . "/../controller/buku.php";
$buku = new Buku();

$id = isset($_GET['id']) ? $_GET['id'] : null;
$isEdit = !empty($id);
$dataBuku = null;

if ($isEdit) {
    $result = $buku->getBukuById($id);
    $dataBuku = $result[0] ?? null;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Edit Buku & Stok' : 'Tambah Buku Baru' ?> - Perpustakaan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #333;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        h1 {
            margin-top: 0;
            font-size: 24px;
            color: #1e293b;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #1e293b;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button,
        .kembali {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }

        .simpan {
            background-color: #1e293b;
            color: white;
        }

        .simpan:hover {
            background-color: #334155;
        }

        .kembali {
            background-color: #e2e8f0;
            color: #334155;
        }

        .kembali:hover {
            background-color: #cbd5e1;
        }

        .poster-preview {
            width: 110px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1><?= $isEdit ? 'Perbarui Data / Stok / Edisi Buku' : 'Tambah Buku Baru' ?></h1>

        <p class="subtitle">
            <?= $isEdit
                ? 'Ubah informasi buku, perbarui edisi terbaru, atau sesuaikan jumlah stok yang tersedia.'
                : 'Lengkapi formulir di bawah ini untuk menambahkan koleksi buku baru ke perpustakaan.' ?>
        </p>

        <form method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul"
                    placeholder="Contoh: Algoritma dan Pemrograman"
                    value="<?= htmlspecialchars($dataBuku['judul'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="penulis">Nama Penulis</label>
                <input type="text" id="penulis" name="penulis"
                    placeholder="Contoh: Rinaldi Munir"
                    value="<?= htmlspecialchars($dataBuku['penulis'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="edisi">Edisi Buku</label>
                <input type="text" id="edisi" name="edisi"
                    placeholder="Contoh: Edisi Ke-1 / Edisi Revisi 2026"
                    value="<?= htmlspecialchars($dataBuku['edisi'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="stok">Jumlah Stok (Eksemplar)</label>
                <input type="number" id="stok" name="stok" min="0"
                    placeholder="Masukkan jumlah stok buku"
                    value="<?= htmlspecialchars($dataBuku['stok'] ?? '0') ?>" required>
            </div>

            <div class="form-group">
                <label for="cover">Cover Buku</label>

                <?php if ($isEdit && !empty($dataBuku['cover'])): ?>
                    <p style="font-size: 13px; margin: 5px 0;">Cover saat ini:</p>
                    <img src="../images/<?= htmlspecialchars($dataBuku['cover']) ?>"
                        alt="Cover Buku"
                        class="poster-preview">
                    <p class="subtitle" style="margin-bottom: 8px;">Biarkan kosong jika tidak ingin mengganti gambar cover.</p>
                <?php endif; ?>

                <input type="file" id="cover" name="cover" accept="image/*" <?= $isEdit ? '' : 'required' ?>>
            </div>

            <div class="button-group">
                <button type="submit"
                    name="<?= $isEdit ? 'update' : 'submit' ?>"
                    class="simpan">
                    <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Buku' ?>
                </button>

                <a href="../index.php" class="kembali">Kembali</a>
            </div>

        </form>

        <?php
        if (isset($_POST['submit'])) {
            $judul   = $_POST['judul'];
            $penulis = $_POST['penulis'];
            $edisi   = $_POST['edisi'];
            $stok    = (int) $_POST['stok'];

            $cover = $_FILES['cover']['name'];
            $path  = "../images/" . basename($cover);
            move_uploaded_file($_FILES['cover']['tmp_name'], $path);

            $data = [
                'judul'   => $judul,
                'penulis' => $penulis,
                'edisi'   => $edisi,
                'stok'    => $stok,
                'cover'   => $cover
            ];

            if ($buku->addBuku($data)) {
                echo "<script>alert('Buku baru berhasil ditambahkan!'); window.location.href='../index.php';</script>";
            }
        }

        if (isset($_POST['update'])) {
            $judul   = $_POST['judul'];
            $penulis = $_POST['penulis'];
            $edisi   = $_POST['edisi'];
            $stok    = (int) $_POST['stok'];

            $cover = $dataBuku['cover'];

            if (!empty($_FILES['cover']['name'])) {
                $cover = $_FILES['cover']['name'];
                $path  = "../images/" . basename($cover);
                move_uploaded_file($_FILES['cover']['tmp_name'], $path);
            }

            $data = [
                'judul'   => $judul,
                'penulis' => $penulis,
                'edisi'   => $edisi,
                'stok'    => $stok,
                'cover'   => $cover
            ];

            if ($buku->updateBuku($id, $data)) {
                echo "<script>alert('Data, stok, dan edisi buku berhasil diperbarui!'); window.location.href='../index.php';</script>";
            }
        }
        ?>

    </div>

</body>

</html>