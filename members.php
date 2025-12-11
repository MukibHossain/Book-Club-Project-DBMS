<?php
require_once __DIR__ . '/../config.php';
if(!is_admin()){ header('Location: ../index.php'); exit; }

$members = $pdo->query('SELECT id,name,email,role,join_date,favorite_genres FROM users ORDER BY join_date DESC')->fetchAll();

if(isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $pdo->prepare('DELETE FROM users WHERE id=?')->execute([(int)$_GET['remove']]);
    header('Location: members.php'); exit;
}

require_once __DIR__ . '/../header.php';
?>
<h2>Members</h2>
<table style="width:100%; border-collapse:collapse;">
<tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Genres</th><th>Action</th></tr>
<?php foreach($members as $m): ?>
  <tr>
    <td><?=htmlspecialchars($m['name'])?></td>
    <td><?=htmlspecialchars($m['email'])?></td>
    <td><?=htmlspecialchars($m['role'])?></td>
    <td><?=htmlspecialchars($m['join_date'])?></td>
    <td><?=htmlspecialchars($m['favorite_genres'])?></td>
    <td><a href="members.php?remove=<?=$m['id']?>" onclick="return confirm('Remove member?')">Remove</a></td>
  </tr>
<?php endforeach; ?>
</table>
<?php require_once __DIR__ . '/../footer.php'; ?>
