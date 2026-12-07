<?php
$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id" => (int) $user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];
            header("Location: /lab11_php_oop/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
<p class="error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="post" class="auth">
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <br>
    <button type="submit">Login</button>
</form>
<p class="auth-link"><a href="/lab11_php_oop/auth/register">Belum punya akun? Registrasi</a></p>
