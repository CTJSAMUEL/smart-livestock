<?php
$host="localhost"; $user="root"; $pass=""; $dbname="livestock";
$conn = new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if(isset($_POST['insertAnimal'])){
    $tagId = $_POST['tagId']; $name = $_POST['name']; $animalType = $_POST['animalType'];
    $sex = $_POST['sex']; $breed = $_POST['breed']; $birthdate = $_POST['birthdate'];
    $isPregnant = isset($_POST['isPregnant'])?1:0; $isSick = isset($_POST['isSick'])?1:0;
    $ownerContact = $_POST['ownerContact'];

    $stmt=$conn->prepare("INSERT INTO animals(tagId,name,animalType,sex,breed,birthdate,isPregnant,isSick,ownerContact) VALUES(?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssiis",$tagId,$name,$animalType,$sex,$breed,$birthdate,$isPregnant,$isSick,$ownerContact);
    $stmt->execute();
    $message="Animal $name registered successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register Animal</title>
<style>
body{
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #f0f4f7, #d9e2ec);
    margin:0; padding:0;
}
.container{
    max-width: 550px;
    margin: 50px auto;
    background: #fff;
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
h2{
    text-align:center;
    color:#333;
    margin-bottom:25px;
}
label{
    font-weight:600;
    color:#555;
}
input[type="text"], input[type="date"], select{
    width:100%;
    padding:10px 12px;
    margin:8px 0 20px 0;
    border:1px solid #ccc;
    border-radius:6px;
    transition: 0.3s;
}
input[type="text"]:focus, input[type="date"]:focus, select:focus{
    border-color:#4CAF50;
    outline:none;
}
button{
    width:100%;
    padding:12px;
    background:#4CAF50;
    color:white;
    font-size:16px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    transition: 0.3s;
}
button:hover{
    background:#45a049;
}
.success{
    color:green;
    font-weight:bold;
    text-align:center;
    margin-bottom:15px;
}
a.back{
    display:block;
    margin-top:20px;
    text-align:center;
    font-weight:bold;
    color:#007BFF;
    text-decoration:none;
}
a.back:hover{text-decoration:underline;}
.checkbox-label{
    display:flex; align-items:center; gap:10px; margin-bottom:10px;
}
</style>
</head>
<body>
<div class="container">
    <h2>Register Animal</h2>
    <?php if(isset($message)) echo "<p class='success'>$message</p>"; ?>
    <form method="POST">
        <label>Tag ID</label>
        <input type="text" name="tagId" required>

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Animal Type</label>
        <select name="animalType" id="animalType" required>
            <option value="">--Select--</option>
            <option value="Cow">Cow</option>
            <option value="Sheep">Sheep</option>
            <option value="Goat">Goat</option>
        </select>

        <label>Breed</label>
        <select name="breed" id="breed" required>
            <option value="">--Select Breed--</option>
        </select>

        <label>Sex</label>
        <select name="sex" required>
            <option value="">--Select--</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <label>Birthdate</label>
        <input type="date" name="birthdate" required>

        <label class="checkbox-label"><input type="checkbox" name="isPregnant"> Pregnant</label>
        <label class="checkbox-label"><input type="checkbox" name="isSick"> Sick</label>

        <label>Owner Contact</label>
        <input type="text" name="ownerContact" required>

        <button type="submit" name="insertAnimal">Register</button>
    </form>
    <a class="back" href="dashboard.php">⬅ Back to Dashboard</a>
</div>

<script>
const breedOptions = {
    Cow: ["Friesian","Ankole","Holstein"],
    Sheep: ["Merino","Dorper","Suffolk"],
    Goat: ["Boer","Kalahari","Nubian"]
};

const animalSelect = document.getElementById("animalType");
const breedSelect = document.getElementById("breed");

animalSelect.addEventListener("change", function(){
    const selectedType = this.value;
    breedSelect.innerHTML = "<option value=''>--Select Breed--</option>";
    if(breedOptions[selectedType]){
        breedOptions[selectedType].forEach(function(b){
            const option = document.createElement("option");
            option.value = b;
            option.textContent = b;
            breedSelect.appendChild(option);
        });
    }
});
</script>
</body>
</html>