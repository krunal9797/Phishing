
<?php
session_start();
include "config.php";

// Soft delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'delete') {

    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = $conn->prepare(
            "UPDATE login_records SET deleted_at = NOW()
             WHERE id = ? AND deleted_at IS NULL"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: view.php");
    exit;
}

// Get unique types from database
$typeQuery = mysqli_query($conn,
    "SELECT DISTINCT type FROM login_records
     WHERE deleted_at IS NULL
     ORDER BY type ASC"
);

$types = [];
while ($t = mysqli_fetch_assoc($typeQuery)) {
    $types[] = $t['type'];
}

// Get records
$result = mysqli_query($conn,
    "SELECT id, type, email, timestamp, action
     FROM login_records
     WHERE deleted_at IS NULL
     ORDER BY id DESC"
);

$records = [];
while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Records</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet"
href="https://www.w3schools.com/w3css/4/w3.css">

<style>
body {
    background: #f1f1f1;
    font-family: Arial;
}

.main {
    padding: 20px;
}

.box {
    background: white;
    padding: 15px;
    border-radius: 8px;
}

.search {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    margin-bottom: 15px;
}

.type-btn {
    margin: 4px;
}

.delete-btn {
    background: #e53935;
    color: white;
    border: none;
    padding: 7px 12px;
    cursor: pointer;
    border-radius: 4px;
}

table {
    width: 100%;
    white-space: nowrap;
}

.count {
    background: #eee;
    padding: 3px 8px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="main">

    <h2>Login Records</h2>

    <div class="box">

        <input type="text" id="search"
        class="search" placeholder="Search records..."
        onkeyup="filterRecords()">

        <div class="w3-bar w3-margin-bottom">

            <button class="w3-button w3-black type-btn"
            onclick="filterType('all',this)">
                All (<?= count($records) ?>)
            </button>

            <?php foreach ($types as $type):
                $count = 0;
                foreach ($records as $r) {
                    if ($r['type'] === $type) $count++;
                }
            ?>
                <button class="w3-button w3-light-grey type-btn"
                onclick="filterType(<?= htmlspecialchars(json_encode($type), ENT_QUOTES, 'UTF-8') ?>,this)">
                    <?= htmlspecialchars($type) ?>
                    <span class="count"><?= $count ?></span>
                </button>
            <?php endforeach; ?>

        </div>

        <div class="w3-responsive">

            <table class="w3-table-all w3-hoverable"
            id="recordTable">

                <thead>
                    <tr class="w3-blue">
                        <th>ID</th>
                        <th>Type</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Timestamp</th>
                        <th>Action</th>
                        <th>Manage</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($records as $row): ?>

                    <tr data-type="<?= htmlspecialchars($row['type'], ENT_QUOTES, 'UTF-8') ?>">

                        <td><?= (int)$row['id'] ?></td>

                        <td><?= htmlspecialchars($row['type']) ?></td>

                        <td><?= htmlspecialchars($row['email']) ?></td>

                        <td>
                            <span class="w3-text-grey">Hidden</span>
                        </td>

                        <td><?= htmlspecialchars($row['timestamp']) ?></td>

                        <td><?= htmlspecialchars($row['action']) ?></td>

                        <td>
                            <form method="POST"
                            onsubmit="return confirm('Delete this record?')">

                                <input type="hidden"
                                name="action" value="delete">

                                <input type="hidden"
                                name="id"
                                value="<?= (int)$row['id'] ?>">

                                <button type="submit"
                                class="delete-btn">
                                    Delete
                                </button>

                            </form>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
let selectedType = 'all';

function filterType(type, btn) {
    selectedType = type;

    document.querySelectorAll('.type-btn').forEach(b => {
        b.classList.remove('w3-black');
        b.classList.add('w3-light-grey');
    });

    btn.classList.remove('w3-light-grey');
    btn.classList.add('w3-black');

    filterRecords();
}

function filterRecords() {
    let search = document.getElementById('search')
        .value.toLowerCase();

    document.querySelectorAll('#recordTable tbody tr')
        .forEach(row => {

            let type = row.getAttribute('data-type');
            let text = row.innerText.toLowerCase();

            let typeMatch =
                selectedType === 'all' || type === selectedType;

            let searchMatch = text.includes(search);

            row.style.display =
                typeMatch && searchMatch ? '' : 'none';
        });
}
</script>

</body>
</html>
