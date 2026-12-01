<?php
include 'koneksi.php';

// PROSES DELETE
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];

    $stmt = mysqli_prepare($koneksi, "DELETE FROM sija WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: select.php");
    exit;
}

// PROSES SELECT
$sql = "SELECT * FROM sija ORDER BY id DESC";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa SIJA</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffe6f2;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #d63384;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th {
            background-color: #ff69b4;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ffc0cb;
        }

        tr:nth-child(even) {
            background-color: #fff0f6;
        }

        img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }

        .hapus {
            background-color: #ff4d6d;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        .hapus:hover {
            background-color: #d6336c;
        }

        .tambah {
            display: inline-block;
            background-color: #ff69b4;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<h2>Data Siswa X SIJA 2 💗</h2>

<a href="index.php" class="tambah">+ Tambah Data</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Jurusan</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) { ?>

    <tr>
        <td><?php echo $data['id']; ?></td>

        <td><?php echo htmlspecialchars($data['nama']); ?></td>

        <td><?php echo htmlspecialchars($data['kelas']); ?></td>

        <td><?php echo htmlspecialchars($data['jurusan']); ?></td>

        <td>
            <?php if (!empty($data['foto'])) { ?>
                <img src="uploads/<?php echo htmlspecialchars($data['foto']); ?>">
            <?php } else { ?>
                Tidak ada foto
            <?php } ?>
        </td>

        <td>
            <form method="POST" action="select.php"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                <input type="hidden" name="id"
                       value="<?php echo $data['id']; ?>">

                <button type="submit" name="hapus" class="hapus">
                    Hapus
                </button>
            </form>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>