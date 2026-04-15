<?php
include 'db.php';
$message = "";

if(isset($_POST['insertAnimal'])){
    $tagId = $_POST['tagId'];
    $name = $_POST['name'];
    $animalType = $_POST['animalType'];
    $sex = $_POST['sex'];
    $breed = $_POST['breed'];
    $birthdate = $_POST['birthdate'];
    $isPregnant = isset($_POST['isPregnant']) ? 1 : 0;
    $isSick = isset($_POST['isSick']) ? 1 : 0;
    $ownerContact = $_POST['ownerContact'];

    $stmt = $conn->prepare("INSERT INTO animals(tagId,name,animalType,sex,breed,birthdate,isPregnant,isSick,ownerContact) VALUES(?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssiis",$tagId,$name,$animalType,$sex,$breed,$birthdate,$isPregnant,$isSick,$ownerContact);
    if($stmt->execute()){
        $message = "Animal $name inserted successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Animal</title>
    <style>
        body { font-family: Arial; background:#f5f6fa; margin:0; padding:0;}
        header { background:#2f3640; color:white; padding:15px; text-align:center; }
        .container { max-width:600px; margin:30px auto; background:white; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.2);}
        h2 { text-align:center; color:#2f3640; }
        form { display:flex; flex-direction:column; }
        label { margin-top:10px; font-weight:bold; }
        input[type=text], input[type=date], select { padding:8px; margin-top:5px; border-radius:4px; border:1px solid #ccc; }
        input[type=checkbox] { margin-right:5px; }
        button { margin-top:15px; padding:10px; background:#44bd32; color:white; border:none; border-radius:4px; cursor:pointer; font-weight:bold;}
        button:hover { background:#4cd137; }
        .success { color:green; text-align:center; font-weight:bold; margin-bottom:10px;}
        a { text-decoration:none; color:#0097e6; margin-top:10px; display:block; text-align:center; }
        a:hover { text-decoration:underline; }
    </style>
</head>
<body>
<header>
    <h1>Smart Livestock Dashboard</h1>
</header>
<div class="container">
    <?php if($message) echo "<p class='success'>$message</p>"; ?>
    <h2>Register New Animal</h2>
    <form method="POST">
        <label>Tag ID:</label>
        <input type="text" name="tagId" required>
        <label>Name:</label>
        <input type="text" name="name" required>
        <label>Animal Type:</label>
        <select name="animalType" id="animalType" required>
            <option value="">--Select Animal Type--</option>
            <option value="Cow">Cow</option>
            <option value="Sheep">Sheep</option>
            <option value="Goat">Goat</option>
        </select>
        <label>Sex:</label>
        <select name="sex" required>
            <option value="">--Select Sex--</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <label>Breed:</label>
        <select name="breed" id="breed" required>
            <option value="">--Select Breed--</option>
        </select>
        <label>Birthdate:</label>
        <input type="date" name="birthdate" required>
        <label><input type="checkbox" name="isPregnant"> Pregnant</label>
        <label><input type="checkbox" name="isSick"> Sick</label>
        <label>Owner Contact:</label>
        <input type="text" name="ownerContact" required>
        <button type="submit" name="insertAnimal">Register Animal</button>
    </form>
    <a href="view_animals.php">View All Animals</a>
</div>

<script>
    const breedOptions = { Cow:["Friesian","Ankole"], Sheep:["Merino","Dorper"], Goat:["Boer","Kalahari"]};
    document.getElementById("animalType").addEventListener("change", function(){
        const breedSelect = document.getElementById("breed");
        breedSelect.innerHTML = "<option value=''>--Select Breed--</option>";
        (breedOptions[this.value] || []).forEach(b => {
            const opt = document.createElement("option");
            opt.value = b; opt.textContent = b;
            breedSelect.appendChild(opt);
        });
    });
</script>
</body>
</html>