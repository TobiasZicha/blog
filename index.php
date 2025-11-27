<?php
require_once "posts.php";
require_once "functions.php";
include "header.php";
?>

<h1>Přehled příspěvků</h1>
<hr>



<?php foreach ($posts as $post): ?>
    <div class="post-preview">
        <h3><?= htmlspecialchars($post["title"]) ?></h3>
        <p><?= shortText($post["content"], 120) ?></p>
        <a href="post.php?id=<?= $post["id"] ?>" class="btn">Číst dál</a>
    </div>
<?php endforeach; ?>

<?php include "footer.php"; ?>
