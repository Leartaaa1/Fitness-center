<?php
require 'db.php';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM trainers WHERE id = ?")->execute([$_GET['delete']]);
    header('Location: trainers.php'); exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
    $pdo->prepare("INSERT INTO trainers (emri,mbiemri,specialiteti,telefoni) VALUES (?,?,?,?)")
        ->execute([$_POST['emri'],$_POST['mbiemri'],$_POST['specialiteti'],$_POST['telefoni']]);
    header('Location: trainers.php'); exit;
}

$trainers = $pdo->query("SELECT * FROM trainers ORDER BY id DESC")->fetchAll();
include 'header.php';
?>

<h1>Trajnerët</h1>

<div class="form-box">
    <h3>Shto Trajner</h3>
    <form method="POST">
        <input type="text" name="emri" placeholder="Emri" required>
        <input type="text" name="mbiemri" placeholder="Mbiemri" required>
        <input type="text" name="specialiteti" placeholder="Specialiteti">
        <input type="text" name="telefoni" placeholder="Telefoni">
        <button type="submit" name="add">Shto</button>
    </form>
</div>

<table>
    <thead><tr><th>ID</th><th>Emri</th><th>Mbiemri</th><th>Specialiteti</th><th>Telefoni</th><th>Veprime</th></tr></thead>
    <tbody>
    <?php foreach ($trainers as $t): ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= htmlspecialchars($t['emri']) ?></td>
            <td><?= htmlspecialchars($t['mbiemri']) ?></td>
            <td><?= htmlspecialchars($t['specialiteti']) ?></td>
            <td><?= htmlspecialchars($t['telefoni']) ?></td>
            <td><a href="trainers.php?delete=<?= $t['id'] ?>" class="btn-delete" onclick="return confirm('Fshij?')">🗑️</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>