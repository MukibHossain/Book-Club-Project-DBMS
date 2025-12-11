<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "<p class='error'>Invalid book ID.</p>";
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    echo "<p class='error'>Book not found.</p>";
    exit;
}

require_once 'header.php';
?>

<div class="container">
  <div class="header">
    <h1><?=htmlspecialchars($book['title'])?></h1>
    <div class="nav">
      <a href="index.php">Home</a>
      <?php if(isset($_SESSION['user'])): ?>
        <a href="profile.php">Profile</a>
        <?php if(is_admin()): ?><a href="admin/">Admin</a><?php endif; ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="register.php">Sign up</a> <a href="login.php">Sign in</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="card" style="max-width:600px; margin:auto;">
    <div class="cover" style="padding-top:150%; position:relative;">
      <?php if($book['cover_image']): ?>
        <img src="<?=htmlspecialchars($book['cover_image'])?>" alt="<?=htmlspecialchars($book['title'])?>" style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:contain;">
      <?php else: ?>
        <img src="https://via.placeholder.com/300x450?text=No+Cover" alt="no cover" style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:contain;">
      <?php endif; ?>
    </div>
    <div class="content" style="padding:16px;">
      <p><strong>Author:</strong> <?=htmlspecialchars($book['author'])?></p>
      <p><strong>Genre:</strong> <?=htmlspecialchars($book['genre'])?></p>
      <p><strong>Published:</strong> <?=htmlspecialchars($book['publication_date'])?></p>
      <p><strong>Synopsis:</strong><br><?=nl2br(htmlspecialchars($book['synopsis']))?></p>
    </div>
  </div>

  <div style="text-align:center; margin-top:24px;">
    <a href="index.php" class="btn">← Back to Home</a>
  </div>
</div>

<?php require_once 'footer.php'; ?>
