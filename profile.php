<?php
require_once 'config.php';
if(!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$_SESSION['user']['id']]);
$user = $stmt->fetch();
require_once 'header.php';
?>
<div class="container">
  <h2>Profile</h2>
  <p><strong>Name:</strong> <?=htmlspecialchars($user['name'])?></p>
  <p><strong>Email:</strong> <?=htmlspecialchars($user['email'])?></p>
  <p><strong>Favorite genres:</strong> <?=htmlspecialchars($user['favorite_genres'])?></p>
  <p><strong>Joined:</strong> <?=htmlspecialchars($user['join_date'])?></p>
</div>
<?php require_once 'footer.php'; ?>
