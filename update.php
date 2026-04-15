<?php
include 'db.php';
$message = "";

if(!isset($_GET['tagId'])) die("No tagId provided");
$tagId = $_GET['tagId'];

// Fetch animal info
$stmt = $conn->prepare("SELECT * FROM animals WHERE tagId=?");
$stmt->bind_param("s",$tagId);
$stmt->execute();
$res = $stmt->get_result();
$animal = $res->fetch_assoc();

if(isset($_POST['updateAnimal'])){
    $name = $_POST['name'];
    $animalType = $_POST['animalType'];
    $sex = $_POST['sex'];
    $breed = $_POST['breed'];
    $birthdate = $_POST['birthdate'];
    $isPregnant = isset($_POST['isPregnant'])?1:0;
    $isSick = isset($_POST['isSick'])?1:0;
    $ownerContact = $_POST['ownerContact'];

    $stmt = $conn->prepare("UPDATE animals SET name=?, animalType=?, sex=?, breed=?, birthdate=?, isPregnant=?, isSick=?, ownerContact=? WHERE tagId=?");
    $stmt->bind_param("sssssiiss",$name,$animalType,$sex,$breed,$birthdate,$isPregnant,$isSick,$ownerContact,$tagId);
    if($stmt->execute()){
        header("Location:view_animals.php?updated=1");
        exit;
    } else {
        $message = "Error updating animal: ".$stmt->error;
    }
}

// Breeds mapping for JavaScript
$breeds = [
    "Cow" => ["Holstein","Jersey","Angus","Hereford"],
    "Sheep" => ["Merino","Suffolk","Dorper"],
    "Goat" => ["Boer","Saanen","Nubian"]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Animal</title>
    <style>
        body{ font-family:Arial,sans-serif; background:#f5f6fa; padding:20px;}
        .container{ max-width:500px; margin:20px auto; background:white; padding:25px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.2);}
        h1{text-align:center; color:#2f3640;}
        label{display:block; margin-top:15px; font-weight:bold;}
        input[type=text], input[type=date], select{ width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc; font-size:14px;}
        input[type=checkbox]{ margin-right:5px; }
        button{ padding:12px; margin-top:15px; width:100%; background:#44bd32; color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold; font-size:16px;}
        button:hover{ background:#4cd137; }
        .error{ color:red; font-weight:bold; text-align:center; margin-bottom:10px;}
        .back{ display:block; margin-top:15px; text-align:center; color:#2f3640; font-weight:bold; text-decoration:none;}
        .back:hover{text-decoration:underline;}
    </style>
    <script>
        const breeds = <?php echo json_encode($breeds); ?>;
        function updateBreeds(){
            const typeSelect = document.getElementById('animalType');
            const breedSelect = document.getElementById('breed');
            const selectedType = typeSelect.value;
            breedSelect.innerHTML = "";
            if(breeds[selectedType]){
                breeds[selectedType].forEach(b=>{
                    const opt = document.createElement('option');
                    opt.value = b;
                    opt.text = b;
                    breedSelect.add(opt);
                });
                // Preselect current breed if it matches
                const currentBreed = "<?= $animal['breed'] ?>";
                breedSelect.value = currentBreed;
            }
        }
        window.onload = updateBreeds;
    </script>
</head>
<body>
<div class="container">
    <h1>Update Animal</h1>
    <?php if($message) echo "<p class='error'>$message</p>"; ?>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?=htmlspecialchars($animal['name'])?>" required>

        <label>Animal Type:</label>
        <select name="animalType" id="animalType" onchange="updateBreeds()" required>
            <option value="">--Select--</option>
            <?php
            foreach($breeds as $type=>$bList){
                $selected = ($animal['animalType']==$type)?"selected":"";
                echo "<option value='$type' $selected>$type</option>";
            }
            ?>
        </select>

        <label>Breed:</label>
        <select name="breed" id="breed" required></select>

        <label>Sex:</label>
        <select name="sex" required>
            <option value="Male" <?= $animal['sex']=="Male"?"selected":"" ?>>Male</option>
            <option value="Female" <?= $animal['sex']=="Female"?"selected":"" ?>>Female</option>
        </select>

        <label>Birthdate:</label>
        <input type="date" name="birthdate" value="<?=htmlspecialchars($animal['birthdate'])?>" required>

        <label><input type="checkbox" name="isPregnant" <?= $animal['isPregnant']?"checked":"" ?>> Pregnant</label>
        <label><input type="checkbox" name="isSick" <?= $animal['isSick']?"checked":"" ?>> Sick</label>

        <label>Owner Contact:</label>
        <input type="text" name="ownerContact" value="<?=htmlspecialchars($animal['ownerContact'])?>" required>

        <button type="submit" name="updateAnimal">Update Animal</button>
    </form>
    <a href="animals_list.php" class="back">⬅ Back to Animals List</a>
</div>
</body>
</html>