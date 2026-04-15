<?php
include 'db.php';

$sql = "SELECT a.tagId, a.name, a.animalType, a.sex, a.breed, a.birthdate, a.isPregnant, a.isSick, a.ownerContact,
        h.startDate, h.endDate, h.nextEventDate, h.notes, h.vetName, h.vetContact
        FROM animals a
        LEFT JOIN (SELECT * FROM healthrecords WHERE id IN (SELECT MAX(id) FROM healthrecords GROUP BY tagId)) h
        ON a.tagId = h.tagId ORDER BY a.name ASC";

$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Animals List</title>
    <style>
        body { font-family:Arial; background:#f5f6fa; padding:20px;}
        h1 { text-align:center; color:#2f3640; }
        table { width:100%; border-collapse:collapse; margin-top:20px;}
        th, td { padding:10px; border:1px solid #ddd; text-align:left;}
        th { background:#2f3640; color:white;}
        tr:nth-child(even){ background:#f2f2f2; }
        .yes { color:green; font-weight:bold; }
        .no { color:red; font-weight:bold; }
        .actions a { margin-right:10px; color:#0097e6; text-decoration:none;}
        .actions a:hover { text-decoration:underline; }
        .back { margin-top:20px; display:block; text-align:center; color:#2f3640; text-decoration:none; font-weight:bold;}
        .back:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <h1>Animals in Database</h1>
    <table>
        <thead>
            <tr>
                <th>Tag ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Sex</th>
                <th>Breed</th>
                <th>Birthdate</th>
                <th>Pregnant</th>
                <th>Sick</th>
                <th>Owner</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if($res->num_rows >0): while($row=$res->fetch_assoc()): ?>
            <tr>
                <td><?=htmlspecialchars($row['tagId'])?></td>
                <td><?=htmlspecialchars($row['name'])?></td>
                <td><?=htmlspecialchars($row['animalType'])?></td>
                <td><?=htmlspecialchars($row['sex'])?></td>
                <td><?=htmlspecialchars($row['breed'])?></td>
                <td><?=htmlspecialchars($row['birthdate'])?></td>
                <td class="<?= $row['isPregnant']?'yes':'no'?>"><?= $row['isPregnant']?'Yes':'No'?></td>
                <td class="<?= $row['isSick']?'yes':'no'?>"><?= $row['isSick']?'Yes':'No'?></td>
                <td><?=htmlspecialchars($row['ownerContact'])?></td>
                <td class="actions">
                    <a href="update.php?tagId=<?= $row['tagId']?>">Update</a>
                    <a href="delete.php?tagId=<?= $row['tagId']?>" onclick="return confirm('Delete this animal?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="10">No animals found in database.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    <a href="dashboard.php" class="back">➕ Register New Animal</a>
</body>
</html>