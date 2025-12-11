<?php
require_once 'config.php';

$bg = $pdo->prepare("SELECT value FROM settings WHERE `key` = 'catalog_bg' LIMIT 1");
$bg->execute();
$bgv = $bg->fetchColumn();

// Search & filters
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$genre = isset($_GET['genre']) ? trim($_GET['genre']) : '';

$sql = 'SELECT * FROM books WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (title LIKE :q OR author LIKE :q)';
    $params[':q'] = "%$q%";
}
if ($genre !== '') {
    $sql .= ' AND genre = :genre';
    $params[':genre'] = $genre;
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

require_once 'header.php';
?>



<div class="container">
  <div class="header">
    <h1>Paperback Riders</h1>
    <div class="nav">
      <?php if(isset($_SESSION['user'])): ?>
        Hello, <?=htmlspecialchars($_SESSION['user']['name'])?> |
        <a href="profile.php">Profile</a>
        <?php if(is_admin()): ?><a href="admin/">Admin</a><?php endif; ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="register.php">Sign up</a> <a href="login.php">Sign in</a>
      <?php endif; ?>
    </div>
  </div>

  <form method="get" style="display:flex; gap:8px;">
    <input type="text" name="q" placeholder="Search by title or author" value="<?=htmlspecialchars($q)?>">
    <input type="text" name="genre" placeholder="Filter by genre" value="<?=htmlspecialchars($genre)?>">
    <button class="btn">Search</button>
  </form>

  <div class="grid">
    <?php foreach($books as $b): ?>
      <a href="book.php?id=<?= $b['id'] ?>" style="text-decoration:none; color:inherit;">
        <div class="card">
          <div class="cover">
            <?php if($b['cover_image']): ?>
              <img src="<?=htmlspecialchars($b['cover_image'])?>" alt="<?=htmlspecialchars($b['title'])?>">
            <?php else: ?>
              <img src="https://via.placeholder.com/300x450?text=No+Cover" alt="no cover">
            <?php endif; ?>
          </div>
          <div class="content">
            <h3><?=htmlspecialchars($b['title'])?></h3>
            <p><strong>Author:</strong> <?=htmlspecialchars($b['author'])?></p>
            <p><?=nl2br(htmlspecialchars(substr($b['synopsis'],0,200)))?>...</p>
          </div>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?php require_once 'footer.php'; ?>
