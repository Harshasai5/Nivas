<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $facilities = $_POST['facilities'];
    $location = $_POST['location'];
    $phone = $_POST['phone'];
    
    $targetDir = "../uploads/girls_hostels/";
    $imageName = basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $imageName;
    
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        $sql = "INSERT INTO girls_hostels (name, price, facilities, location, phone, image) 
                VALUES ('$name', '$price', '$facilities', '$location', '$phone', '$imageName')";
        
        if ($conn->query($sql) === TRUE) {
            echo "New girls hostel added successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
     <meta charset="UTF-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1" />
     <title>Add Girls Hostel</title>
    <link rel="stylesheet" href="css/hostel.css">
</head>
<body>
    
    <h2 class="page-title">Add Girls Hostel</h2>
    <div class="form-container">
        <form method="post" enctype="multipart/form-data">
            <label>Hostel Name:</label>
            <input type="text" name="name" required>

            <label>Price:</label>
            <input type="text" name="price" required>

            <label>Facilities:</label>
            <textarea name="facilities" required></textarea>

            <label>Location (Map URL or Address):</label>
            <input type="text" name="location" required>

            <label>Phone:</label>
            <input type="text" name="phone" required>

            <label>Main Image:</label>
            <input type="file" name="image" required>

            <input type="submit" value="Add Hostel">
        </form>
    </div>
</body>
</html>
