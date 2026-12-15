<?php
require 'db.php';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM classes WHERE id = ?")->execute([$_GET['delete']]);
    header('Location: classes.php'); exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
    $pdo->prepare("INSERT INTO classes (emri,trainer_id,dita,ora,kapaciteti) VALUES (?,?,?,?,?)")
        ->execute([$_POST['emri'],$_POST['trainer_id'],$_POST['dita'],$_POST['ora'],$_POST['kapaciteti']]);
    header('Location: classes.php'); exit;
}

$trainers = $pdo->query("SELECT * FROM trainers")->fetchAll();
$classes  = $pdo->query("SELECT c.*, t.emri AS t_emri, t.mbiemri AS t_mbiemri FROM classes c LEFT JOIN trainers t ON c.trainer_id=t.id ORDER BY c.id DESC")->fetchAll();
include 'header.php';
?>

<h1>Klasat</h1>

<div class="form-box">
    <h3>Shto Klasë</h3>
    <form method="POST">
        <input type="text" name="emri" placeholder="Emri i klasës" required>
        <select name="trainer_id">
            <option value="">-- Zgjidh trajnerin --</option>
            <?php foreach ($trainers as $t): ?>
                <option value="<?= $t['id'] ?>"><?= $t['emri'].' '.$t['mbiemri'] ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="dita" placeholder="Dita (p.sh. E Hënë)">
        <input type="text" name="ora" placeholder="Ora (p.sh. 18:00)">
        <input type="number" name="kapaciteti" placeholder="Kapaciteti" value="10">
        <button type="submit" name="add">Shto</button>
    </form>
</div>

<table>
    <thead><tr><th>ID</th><th>Klasa</th><th>Trajneri</th><th>Dita</th><th>Ora</th><th>Kapaciteti</th><th>Veprime</th></tr></thead>
    <tbody>
    <?php foreach ($classes as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['emri']) ?></td>
            <td><?= htmlspecialchars($c['t_emri'].' '.$c['t_mbiemri']) ?></td>
            <td><?= htmlspecialchars($c['dita']) ?></td>
            <td><?= htmlspecialchars($c['ora']) ?></td>
            <td><?= $c['kapaciteti'] ?></td>
            <td><a href="classes.php?delete=<?= $c['id'] ?>" class="btn-delete" onclick="return confirm('Fshij?')">🗑️</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>