<?php
session_start();
require 'koneksi.php';

// Cek login
if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

// Hapus user
if ($_SESSION['nama'] == 'admin' && isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    $hapus = $conn->prepare("DELETE FROM users WHERE id = ?");
    $hapus->bind_param("i", $id);

    $hapus->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h2>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h2>

<a href="logout.php">
    <button>Logout</button>
</a>

<hr>

<?php if ($_SESSION['nama'] == 'admin') : ?>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM users");

        while ($row = $result->fetch_assoc()) :
        ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['nama']; ?></td>

            <td>

                <a href="edit.php?id=<?php echo $row['id']; ?>">
                    <button>Edit</button>
                </a>

                <a href="dashboard.php?hapus=<?php echo $row['id']; ?>">
                    <button>Hapus</button>
                </a>

            </td>

        </tr>

        <?php endwhile; ?>

    </table>

<?php else : ?>
<?php endif; ?>

</body>
</html>