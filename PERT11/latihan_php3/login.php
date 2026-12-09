<?php
session_start();
include "koneksi.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (isset($_SESSION["username"])) {
    header("Location: admin.php");
    exit;
}

$pesan = "";
$userInput = "";
$passInput = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userInput = trim($_POST["user"] ?? "");
    $passInput = $_POST["pass"] ?? "";

    if ($userInput == "" || $passInput == "") {
        $pesan = "Username dan Password tidak boleh kosong!";
    } else {
        $pw = md5($passInput);

        $stmt = $conn->prepare("SELECT username FROM user WHERE username=? AND password=?");
        $stmt->bind_param("ss", $userInput, $pw);
        $stmt->execute();

        $hasil = $stmt->get_result();
        $row = $hasil->fetch_array(MYSQLI_ASSOC);

        $stmt->close();
        $conn->close();

        if (!empty($row)) {
            $_SESSION["username"] = $row["username"];
            header("Location: admin.php");
            exit;
        } else {
            $pesan = "Username atau Password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Page</title>
  <link rel="icon" href="assets/images/logo.png" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-danger-subtle min-vh-100 d-flex align-items-center justify-content-center p-3">
  <form id="loginForm" method="post" action="login.php" autocomplete="off" class="card border-0 shadow rounded-5 col-12 col-sm-8 col-md-6 col-lg-4 p-4 p-sm-5" novalidate>
    <i class="bi bi-person-circle display-4 text-center"></i>
    <p class="text-center mb-0">Login Page</p>
    <hr />

    <div id="alertBox" class="<?php echo $pesan != "" ? "alert alert-danger rounded-4 py-2 small" : "d-none"; ?>" role="alert"><?php echo $pesan; ?></div>

    <input type="text" name="user" id="user" value="<?php echo htmlspecialchars($userInput); ?>" autocomplete="off" class="form-control my-3 py-2 rounded-4" placeholder="Username" maxlength="50" autofocus />
    <input type="password" name="pass" id="pass" value="<?php echo htmlspecialchars($passInput); ?>" autocomplete="new-password" class="form-control mb-4 py-2 rounded-4" placeholder="Password" maxlength="50" />
    <button type="submit" class="btn btn-danger w-100 rounded-4 py-2">Login</button>
  </form>

  <script>
    const form = document.getElementById("loginForm");
    const userEl = document.getElementById("user");
    const passEl = document.getElementById("pass");
    const alertBox = document.getElementById("alertBox");

    const notif = (type, msg, fokus) => {
      alertBox.className = `alert alert-${type} rounded-4 py-2 small`;
      alertBox.textContent = msg;
      if (fokus) fokus.focus();
    };

    window.addEventListener("pageshow", (e) => {
      const nav = performance.getEntriesByType("navigation")[0];
      if (e.persisted || (nav && nav.type === "back_forward")) {
        userEl.value = "";
        passEl.value = "";
        alertBox.className = "d-none";
      }
    });

    form.onsubmit = (e) => {
      const u = userEl.value.trim();
      const p = passEl.value;

      if (!u && !p.trim()) {
        e.preventDefault();
        return notif("warning", "Username dan Password tidak boleh kosong!", userEl);
      }
      if (!u) {
        e.preventDefault();
        return notif("warning", "Username wajib diisi!", userEl);
      }
      if (!p.trim()) {
        e.preventDefault();
        return notif("warning", "Password wajib diisi!", passEl);
      }
    };
  </script>
</body>

</html>
