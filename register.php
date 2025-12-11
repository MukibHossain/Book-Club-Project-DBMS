<?php
require_once 'config.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $genres = trim($_POST['favorite_genres'] ?? '');
    if(!$name || !$email || !$pass) $errors[]='Fill required fields';
    if(empty($errors)){
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash,favorite_genres) VALUES (?,?,?,?)');
        $stmt->execute([$name,$email,$hash,$genres]);
        header('Location: login.php');
        exit;
    }
}
require_once 'header.php';
?>
<div class="container">
  <h2>Sign up</h2>
  <?php if($errors) foreach($errors as $e) echo '<div class="error">'.htmlspecialchars($e).'</div>'; ?>
  <form method="post">
    <input name="name" placeholder="Full name" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <input name="favorite_genres" placeholder="Favorite genres (comma separated)">
    <button class="btn">Register</button>
  </form>
</div>
<?php require_once 'footer.php'; ?>
