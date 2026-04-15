<?php
$host="localhost";$user="root";$pass="";$dbname="livestock";
$conn=new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if(!isset($_GET['tagId'])){header("Location:view_animals.php"); exit;}
$tagId=$_GET['tagId'];

if(isset($_POST['addHealth'])){
    $type=$_POST['type']; $start=$_POST['startDate']; $end=$_POST['endDate']; $next=$_POST['nextEventDate'];
    $notes=$_POST['notes']; $vetName=$_POST['vetName']; $vetContact=$_POST['vetContact'];
    $stmt=$conn->prepare("INSERT INTO healthrecords(tagId,type,startDate,endDate,nextEventDate,notes,vetName,vetContact) VALUES(?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssss",$tagId,$type,$start,$end,$next,$notes,$vetName,$vetContact);
    $stmt->execute(); $message="Health record added!";
}

$records=$conn->query("SELECT * FROM healthrecords WHERE tagId='$tagId' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Health Records</title>
<style>
body{font-family:sans-serif;background:#f0f4f8;margin:0;padding:0;}
header{background:#3498db;color:white;padding:20px;text-align:center;}
.container{max-width:700px;margin:30px auto;padding:20px;background:white;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
h2{text-align:center;color:#2c3e50;margin-top:0;}
label{display:block;margin-top:10px;font-weight:bold;color:#555;}
input,select,textarea{width:100%;padding:8px;margin-top:5px;border-radius:6px;border:1px solid #ccc;}
textarea{resize:vertical;}
button{margin-top:15px;padding:10px 15px;background:#2ecc71;color:white;border:none;border-radius:6px;cursor:pointer;}
button:hover{background:#27ae60;}
.success{color:green;text-align:center;font-weight:bold;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:10px;text-align:left;border-bottom:1px solid #eee;}
th{background:#3498db;color:white;}
.actions a{margin-right:10px;color:#2980b9;text-decoration:none;}
.actions a:hover{color:#1abc9c;}
a.back{text-align:center;display:block;margin-top:20px;color:#2980b9;text-decoration:none;}
a.back:hover{text-decoration:underline;}
</style>
</head>
<body>
<header><h1>Health Records - <?= htmlspecialchars($tagId) ?></h1></header>
<div class="container">
<?php if(isset($message)) echo "<p class='success'>$message</p>"; ?>
<form method="POST">
<label>Type:</label>
<select name="type" required>
<option value="">--Select--</option>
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
<button type="submit" name="addHealth">Add Record</button>
</form>

<table>
<thead>
<tr><th>Type</th><th>Start</th><th>End</th><th>Next</th><th>Vet</th><th>Contact</th></tr>
</thead>
<tbody>
<?php while($r=$records->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['type']) ?></td>
<td><?= $r['startDate'] ?></td>
<td><?= $r['endDate'] ?></td>
<td><?= $r['nextEventDate'] ?></td>
<td><?= htmlspecialchars($r['vetName']) ?></td>
<td><?= htmlspecialchars($r['vetContact']) ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<a href="view_animals.php" class="back">⬅ Back to Dashboard</a>
</div>
</body>
</html>