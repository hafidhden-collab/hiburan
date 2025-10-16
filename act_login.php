<?php
// require_once "login_form.php";
require_once "db.php";


$email    = $_POST['email'];
$password = $_POST['password'];


$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();ffftfrth


if ($result->num_rows >= 1) {

    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        echo "<script>
            alert('Login Berhasil');
            location.href = 'dasboarj.php';
        </script>";
    } else {
        echo "<script>
            alert('Password Salah');
            location.href = 'login.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Email tidak ditemukan');
        location.href = 'login.php';
    </script>";
}

$stmt->close();
$conn->close();