<?php
require_once 'config.php';
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if($u && password_verify($pass, $u['password_hash'])){
        unset($u['password_hash']);
        $_SESSION['user'] = $u;
        header('Location: index.php');
        exit;
    } else $err = 'Invalid credentials';
}
require_once 'header.php';
?>
<div class="container">
  <h2>Sign in</h2>
  <?php if($err) echo '<div class="error">'.htmlspecialchars($err).'</div>'; ?>
  <form method="post">
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <button class="btn">Login</button>
  </form>
</div>
<?php require_once 'footer.php'; ?>
