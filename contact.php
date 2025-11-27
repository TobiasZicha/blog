<?php
include "header.php";
require_once "functions.php";
?>

<h1>Kontakt</h1>
<hr>

<form method="post">

    <label>Jméno</label>
    <input type="text" name="name" required>

    <label>E-mail</label>
    <input type="email" name="email" required>

    <label>Zpráva</label>
    <textarea name="message" required></textarea>

    <button type="submit">Odeslat</button>
</form>

<?php
printFormData();
include "footer.php";
?>
