<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "livestock";

$conn = new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$message = '';

// Insert new health record
if(isset($_POST['addRecord'])){
    $tagId = $_POST['tagId'];
    $type = $_POST['type'];
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    $nextEventDate = $_POST['nextEventDate'];
    $notes = $_POST['notes'];
    $vetName = $_POST['vetName'];
    $vetContact = $_POST['vetContact'];

    $stmt = $conn->prepare("INSERT INTO healthrecords(tagId,type,startDate,endDate,nextEventDate,notes,vetName,vetContact) VALUES(?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssss",$tagId,$type,$startDate,$endDate,$nextEventDate,$notes,$vetName,$vetContact);
    if($stmt->execute()){
        $message = "Record added successfully!";
    } else {
        $message = "Error adding record.";
    }
}

// Delete record
if(isset($_GET['deleteId'])){
    $id = intval($_GET['deleteId']);
    $conn->query("DELETE FROM healthrecords WHERE id=$id");
    header("Location: healthrecords.php?tagId=".$_GET['tagId']);
    exit;
}

// Fetch records if tagId provided
$tagId = $_GET['tagId'] ?? '';
$records = [];
if($tagId){
    $stmt = $conn->prepare("SELECT * FROM healthrecords WHERE tagId=? ORDER BY startDate DESC");
    $stmt->bind_param("s",$tagId);
    $stmt->execute();
    $res = $stmt->get_result();
    $records = $res->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Health Records</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; padding:20px; }
        h1,h2 { text-align:center; color:#333; }
        .container { max-width:900px; margin:20px auto; background:#fff; padding:20px; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { border:1px solid #ccc; padding:8px; text-align:left; }
        th { background:#4CAF50; color:#fff; }
        tr:nth-child(even){ background:#f2f2f2; }
        .message { text-align:center; padding:10px; color:green; font-weight:bold; }
        input, select, textarea { width:100%; padding:8px; margin:5px 0 10px; border:1px solid #ccc; border-radius:4px; }
        button { background:#4CAF50; color:white; padding:10px 15px; border:none; border-radius:4px; cursor:pointer; }
        button:hover { background:#45a049; }
        a { color:#007BFF; text-decoration:none; }
        a:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="container">
    <h1>Health Records for Animal: <?= htmlspecialchars($tagId) ?></h1>

    <?php if($message): ?>
        <p class="message"><?= $message ?></p>
    <?php endif; ?>

    <h2>Add New Record</h2>
    <form method="POST">
        <input type="hidden" name="tagId" value="<?= htmlspecialchars($tagId) ?>">
        <label>Type:</label>
        <select name="type" required>
            <option value="">--Select Type--</option>
            <option value="Vaccination">Vaccination</option>
            <option value="Pregnancy">Pregnancy</option>
            <option value="Disease">Disease</option>
        </select>

        <label>Start Date:</label><input type="date" name="startDate" required>
        <label>End Date:</label><input type="date" name="endDate">
        <label>Next Event Date:</label><input type="date" name="nextEventDate">
        <label>Notes:</label><textarea name="notes"></textarea>
        <label>Vet Name:</label><input type="text" name="vetName">
        <label>Vet Contact:</label><input type="text" name="vetContact">
        <button type="submit" name="addRecord">Add Record</button>
    </form>

    <h2>All Records</h2>
    <?php if(count($records) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Start</th>
                <th>End</th>
                <th>Next Event</th>
                <th>Notes</th>
                <th>Vet</th>
                <th>Contact</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($records as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= htmlspecialchars($r['type']) ?></td>
                <td><?= $r['startDate'] ?></td>
                <td><?= $r['endDate'] ?></td>
                <td><?= $r['nextEventDate'] ?></td>
                <td><?= htmlspecialchars($r['notes']) ?></td>
                <td><?= htmlspecialchars($r['vetName']) ?></td>
                <td><?= htmlspecialchars($r['vetContact']) ?></td>
                <td>
                    <a href="healthrecords.php?tagId=<?= $tagId ?>&deleteId=<?= $r['id'] ?>" onclick="return confirm('Delete this record?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No health records found.</p>
    <?php endif; ?>

    <p><a href="view_animals.php">⬅ Back to Animals List</a></p>
</div>
</body>
</html>