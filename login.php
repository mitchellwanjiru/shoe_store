<!-- <?php
// login.php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.html");
    exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header("Location: login.html?error=1");
    exit;
}

// prepared statement to avoid SQL injection
$stmt = mysqli_prepare($conn, "SELECT id, password FROM users WHERE username = ?");
if (!$stmt) {
    // fallback
    header("Location: login.html?error=1");
    exit;
}
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) !== 1) {
    // user not found
    mysqli_stmt_close($stmt);
    header("Location: login.html?error=1");
    exit;
}

mysqli_stmt_bind_result($stmt, $id, $hash);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (password_verify($password, $hash)) {
    // Successful login: clear attempts on client by redirecting to home where JS clears localStorage
    header("Location: home.html");
    exit;
} else {
    // Wrong password
    header("Location: login.html?error=1");
    exit;
}
?>
