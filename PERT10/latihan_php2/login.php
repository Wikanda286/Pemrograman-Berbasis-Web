<?php
session_start();
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usn = trim($_POST["user"] ?? "");
    $pass = $_POST["pass"] ?? "";

    if ($usn == "" || $pass == "") {
        $_SESSION["error"] = "Username dan Password tidak boleh kosong!";
        $_SESSION["old_user"] = $usn;
        $_SESSION["old_pass"] = $pass;
        header("Location: index.php");
        exit;
    }

    $pw = md5($pass);

    $stmt = $conn->prepare("SELECT username FROM user WHERE username=? AND password=?");
    $stmt->bind_param("ss", $usn, $pw);
    $stmt->execute();

    $hasil = $stmt->get_result();
    $row = $hasil->fetch_array(MYSQLI_ASSOC);

    $stmt->close();
    $conn->close();

    if (!empty($row)) {
        $_SESSION["username"] = $row["username"];
        echo "<script>sessionStorage.setItem('login', '1'); window.location.replace('home.html');</script>";
        exit;
    } else {
        $_SESSION["error"] = "Username atau Password salah!";
        $_SESSION["old_user"] = $usn;
        $_SESSION["old_pass"] = $pass;
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
