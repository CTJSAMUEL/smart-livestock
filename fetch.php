<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "livestock";

$conn = new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}
if(isset($_POST['tagId'])){
    $tagId = $_POST['tagId'];
    $stmt = $conn->prepare("SELECT a.*, h.startDate, h.endDate, h.nextEventDate, h.notes, h.vetName, h.vetContact 
                            FROM animals a
                            LEFT JOIN (
                                SELECT * FROM healthrecords WHERE id IN (
                                    SELECT MAX(id) FROM healthrecords GROUP BY tagId
                                )
                            ) h ON a.tagId = h.tagId
                            WHERE a.tagId=?");
    $stmt->bind_param("s",$tagId);
    $stmt->execute();
    $res = $stmt->get_result();
    $animal = $res->fetch_assoc();
    echo json_encode($animal);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fetch Animal Info</title>
    <style>
        body { font-family: Arial,sans-serif; background:#f9f9f9; margin:0; padding:20px;}
        .container { max-width:700px; margin:0 auto; background:#fff; padding:20px; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.1);}
        h1 { text-align:center; color:#333; margin-bottom:20px; }
        input { width:100%; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; }
        button { padding:10px 15px; background:#4CAF50; color:white; border:none; border-radius:4px; cursor:pointer; }
        button:hover { background:#45a049; }
        .animal-info { margin-top:20px; }
        table { width:100%; border-collapse:collapse; margin-top:10px; }
        th, td { border:1px solid #ccc; padding:8px; text-align:left; }
        th { background:#4CAF50; color:white; }
        tr:nth-child(even) { background:#f2f2f2; }
        .no-data { text-align:center; color:red; font-weight:bold; margin-top:10px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Fetch Animal Info</h1>
    <input type="text" id="tagId" placeholder="Enter Animal Tag ID">
    <button onclick="fetchAnimal()">Fetch</button>

    <div class="animal-info" id="animalInfo"></div>
</div>

<script>
function fetchAnimal(){
    const tagId = document.getElementById('tagId').value.trim();
    if(!tagId) return alert('Please enter a Tag ID');

    fetch('fetch.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`tagId=${tagId}`
    })
    .then(res=>res.json())
    .then(data=>{
        const container = document.getElementById('animalInfo');
        if(!data || Object.keys(data).length===0){
            container.innerHTML='<p class="no-data">No data found for this Tag ID</p>';
            return;
        }

        container.innerHTML = `
        <table>
            <tr><th>Tag ID</th><td>${data.tagId}</td></tr>
            <tr><th>Name</th><td>${data.name}</td></tr>
            <tr><th>Type</th><td>${data.animalType}</td></tr>
            <tr><th>Sex</th><td>${data.sex}</td></tr>
            <tr><th>Breed</th><td>${data.breed}</td></tr>
            <tr><th>Birthdate</th><td>${data.birthdate}</td></tr>
            <tr><th>Pregnant</th><td>${data.isPregnant==1?'Yes':'No'}</td></tr>
            <tr><th>Sick</th><td>${data.isSick==1?'Yes':'No'}</td></tr>
            <tr><th>Owner Contact</th><td>${data.ownerContact}</td></tr>
            <tr><th>Last Health Record Start</th><td>${data.startDate||'-'}</td></tr>
            <tr><th>End</th><td>${data.endDate||'-'}</td></tr>
            <tr><th>Next Event</th><td>${data.nextEventDate||'-'}</td></tr>
            <tr><th>Notes</th><td>${data.notes||'-'}</td></tr>
            <tr><th>Vet Name</th><td>${data.vetName||'-'}</td></tr>
            <tr><th>Vet Contact</th><td>${data.vetContact||'-'}</td></tr>
        </table>
        `;
    });
}
</script>
</body>
<button> onclick="window.location.href='dashboard.php'">Back to dashboard</button>
</html>