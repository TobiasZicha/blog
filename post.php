<?php
require_once "posts.php";
require_once "functions.php";
include "header.php";

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

$post = getPostById($posts, $id);

if (!$post) {
    echo "<h2>Příspěvek nenalezen</h2>";
    include "footer.php";
    exit;
}
?>

<h1><?= htmlspecialchars($post["title"]) ?></h1>
<p><?= nl2br(htmlspecialchars($post["content"])) ?></p>

<a href="index.php" class="btn">← Zpět na přehled</a>

<?php include "footer.php"; ?>
