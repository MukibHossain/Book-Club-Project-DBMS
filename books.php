<?php
require_once __DIR__ . '/../config.php';
if(!is_admin()){ header('Location: ../index.php'); exit; }

$action = $_GET['action'] ?? '';
if($action === 'delete' && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $pdo->prepare('DELETE FROM books WHERE id = ?')->execute([$id]);
    header('Location: books.php'); exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title']; 
    $author = $_POST['author']; 
    $genre = $_POST['genre']; 
    $syn = $_POST['synopsis']; 
    $pub = $_POST['publication_date'];

    $cover_path = '';
    if(isset($_FILES['cover']) && $_FILES['cover']['tmp_name']){
        $updir = __DIR__ . '/../uploads/';
        if(!is_dir($updir)) mkdir($updir, 0755, true);
        $fn = basename($_FILES['cover']['name']);
        $target = $updir . $fn;
        move_uploaded_file($_FILES['cover']['tmp_name'], $target);
        $cover_path = 'uploads/' . $fn;
    }

    if(!empty($_POST['id'])) {
        $pdo->prepare('UPDATE books SET title=?,author=?,genre=?,synopsis=?,cover_image=?,publication_date=? WHERE id=?')
            ->execute([$title,$author,$genre,$syn,$cover_path,$pub,(int)$_POST['id']]);
    } else {
        $pdo->prepare('INSERT INTO books (title,author,genre,synopsis,cover_image,publication_date) VALUES (?,?,?,?,?,?)')
            ->execute([$title,$author,$genre,$syn,$cover_path,$pub]);
    }
    header('Location: books.php'); exit;
}

// List books
$books = $pdo->query('SELECT * FROM books ORDER BY created_at DESC')->fetchAll();

require_once __DIR__ . '/../header.php';
?>
<h2>Books</h2>
<a href="books.php?action=new" class="btn">Add Book</a>

<?php if($action==='new' || $action==='edit'): 
    $edit = ['id'=>'','title'=>'','author'=>'','genre'=>'','synopsis'=>'','publication_date'=>''];
    if($action==='edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare('SELECT * FROM books WHERE id=? LIMIT 1');
        $stmt->execute([$_GET['id']]);
        $edit = $stmt->fetch();
    }
?>
<form method="post" enctype="multipart/form-data">
  <input name="id" type="hidden" value="<?=htmlspecialchars($edit['id'])?>">
  <input name="title" placeholder="Title" value="<?=htmlspecialchars($edit['title'])?>" required>
  <input name="author" placeholder="Author" value="<?=htmlspecialchars($edit['author'])?>" required>
  <input name="genre" placeholder="Genre" value="<?=htmlspecialchars($edit['genre'])?>">
  <input name="publication_date" placeholder="YYYY-MM-DD" value="<?=htmlspecialchars($edit['publication_date'])?>">
  <textarea name="synopsis" placeholder="Synopsis"><?=htmlspecialchars($edit['synopsis'])?></textarea>
  <input type="file" name="cover" accept="image/*">
  <button class="btn">Save</button>
</form>
<?php else: ?>
  <table style="width:100%; border-collapse:collapse;">
    <tr><th>Title</th><th>Author</th><th>Genre</th><th>Actions</th></tr>
    <?php foreach($books as $b): ?>
      <tr>
        <td><?=htmlspecialchars($b['title'])?></td>
        <td><?=htmlspecialchars($b['author'])?></td>
        <td><?=htmlspecialchars($b['genre'])?></td>
        <td>
          <a href="books.php?action=edit&id=<?=$b['id']?>">Edit</a> | 
          <a href="books.php?action=delete&id=<?=$b['id']?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../footer.php'; ?>
