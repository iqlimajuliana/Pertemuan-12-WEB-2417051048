<?php
session_start();
require 'koneksi.php';

// cek loginny
if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

// cek admin bkn
if ($_SESSION['nama'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

// ada id nya gk
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

// ambil data user dr id
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

// kl id gada
if ($result->num_rows == 0) {
    header("Location: dashboard.php");
    exit();
}

$user = $result->fetch_assoc();

// update
if (isset($_POST['update'])) {

    $nama = trim($_POST['nama']);
    $password = trim($_POST['password']);

    // hash password baru
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $update = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
    $update->bind_param("ssi", $nama, $hashed_password, $id);

    if ($update->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Gagal update data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>

    <h2>Edit Data User</h2>

    <form method="POST">

        <label>Nama:</label><br>
        <input type="text" name="nama"
            value="<?php echo htmlspecialchars($user['nama']); ?>" required>
        <br><br>

        <label>Password Baru:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit" name="update">Update</button>

    </form>

    <br>

    <a href="dashboard.php">
        <button>Kembali</button>
    </a>

</body>
</html>