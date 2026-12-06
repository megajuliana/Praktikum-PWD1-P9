<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Perpustakaan - Manajemen Buku</title>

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
      max-width: 1100px;
      margin: auto;
    }

    .header {
      margin-bottom: 25px;
    }

    h1 {
      margin-bottom: 8px;
      font-size: 28px;
      color: #1e293b;
    }

    .header p {
      color: #64748b;
      font-size: 14px;
      line-height: 1.6;
    }

    .tambah {
      display: inline-block;
      background-color: #1e293b;
      color: white;
      text-decoration: none;
      padding: 10px 16px;
      border-radius: 5px;
      font-size: 14px;
      margin-top: 10px;
      font-weight: bold;
    }

    .tambah:hover {
      background-color: #334155;
    }

    .table-container {
      background-color: white;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      overflow-x: auto;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 750px;
    }

    th {
      background-color: #f8fafc;
      font-size: 14px;
      font-weight: 600;
      color: #334155;
    }

    th,
    td {
      padding: 14px;
      border-bottom: 1px solid #eee;
      text-align: center;
    }

    td {
      font-size: 14px;
    }

    tr:last-child td {
      border-bottom: none;
    }

    img {
      width: 60px;
      height: 85px;
      object-fit: cover;
      border-radius: 4px;
      border: 1px solid #ddd;
    }

    .judul-buku {
      text-align: left;
      font-weight: bold;
      color: #0f172a;
    }

    .badge-edisi {
      background-color: #e0f2fe;
      color: #0369a1;
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: bold;
    }

    .badge-stok {
      background-color: #dcfce7;
      color: #15803d;
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: bold;
    }

    .badge-habis {
      background-color: #fee2e2;
      color: #b91c1c;
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: bold;
    }

    .aksi {
      white-space: nowrap;
    }

    button {
      padding: 7px 12px;
      border: none;
      border-radius: 4px;
      font-size: 13px;
      cursor: pointer;
    }

    .edit {
      background-color: #fef3c7;
      color: #b45309;
      font-weight: bold;
    }

    .edit:hover {
      background-color: #fde68a;
    }

    .hapus {
      background-color: #fee2e2;
      color: #b91c1c;
      font-weight: bold;
    }

    .hapus:hover {
      background-color: #fecaca;
    }

    form {
      display: inline;
    }
  </style>
</head>

<body>

  <div class="container">

    <div class="header">
      <h1>Katalog Buku Perpustakaan</h1>
      <p>Sistem manajemen koleksi buku perpustakaan. Tambahkan buku baru, perbarui stok maupun edisi buku, atau hapus buku dari daftar.</p>

      <a href="crud/form.php" class="tambah">+ Tambah Buku Baru</a>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Cover</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Edisi</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php
          require_once "controller/buku.php";
          $buku = new Buku();
          $datas = $buku->getAllBuku();
          $i = 1;

          if (count($datas) > 0) {
            foreach ($datas as $data) {
          ?>
              <tr>
                <td><?= $i++ ?></td>
                <td>
                  <img src="images/<?= htmlspecialchars($data['cover']) ?>" alt="Cover Buku">
                </td>
                <td class="judul-buku"><?= htmlspecialchars($data['judul']) ?></td>
                <td><?= htmlspecialchars($data['penulis']) ?></td>
                <td>
                  <span class="badge-edisi"><?= htmlspecialchars($data['edisi']) ?></span>
                </td>
                <td>
                  <?php if ($data['stok'] > 0): ?>
                    <span class="badge-stok"><?= $data['stok'] ?> Eks</span>
                  <?php else: ?>
                    <span class="badge-habis">Habis (0)</span>
                  <?php endif; ?>
                </td>
                <td class="aksi">
                  <!-- Tombol Edit untuk Update Stok / Edisi / Data Buku -->
                  <a href="crud/form.php?id=<?= $data['id'] ?>">
                    <button type="button" class="edit">Edit / Stok</button>
                  </a>

                  <!-- Form Delete -->
                  <form action="crud/delete.php" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku <?= htmlspecialchars($data['judul']) ?>?')">
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">
                    <button type="submit" class="hapus">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php
            }
          } else {
            ?>
            <tr>
              <td colspan="7" style="padding: 25px; color: #64748b;">Belum ada data buku di perpustakaan.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

  </div>

</body>

</html>