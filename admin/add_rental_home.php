<?php
include 'db.php';

$successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $home_name = mysqli_real_escape_string($conn, $_POST['home_name'] ?? '');
    $gender    = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $price     = mysqli_real_escape_string($conn, $_POST['price'] ?? '');
    $address   = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    $location  = mysqli_real_escape_string($conn, $_POST['location'] ?? '');
    $phone     = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');

    // Upload folder
    $targetDir = "../uploads/rental_homes/";

    // Sanitize image name
    $imageName = time() . '_' . preg_replace("/[^a-zA-Z0-9\._-]/", "_", basename($_FILES["image"]["name"]));
    $targetFilePath = $targetDir . $imageName;

    // Validate image type
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            $sql = "INSERT INTO rental_homes (home_name, gender, price, address, location, phone, image) 
                    VALUES ('$home_name', '$gender', '$price', '$address', '$location', '$phone', '$imageName')";

            if ($conn->query($sql) === TRUE) {
                // Redirect with success message
                header("Location: ".$_SERVER['PHP_SELF']."?success=1");
                exit();
            } else {
                $successMsg = "Database Error: " . $conn->error;
            }
        } else {
            $successMsg = "Error uploading the image.";
        }
    } else {
        $successMsg = "Invalid image type. Allowed: JPG, JPEG, PNG, GIF.";
    }
}

if (isset($_GET['success']) && $_GET['success'] == 1) {
    $successMsg = "✅ New rental home added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Rental Home</title>
    <link rel="stylesheet" href="css/home.css">
</head>
<body>
    <main>
        <div class="container">
            <h2 class="page-title">Add Rental Home</h2>

            <?php if ($successMsg): ?>
                <p style="color: lightgreen; font-weight: bold;"><?= $successMsg ?></p>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="home_name">Home Name:</label>
                    <input type="text" id="home_name" name="home_name" required>
                </div>

                <div class="form-group">
                    <label for="gender">Gender:</label>
                    <select id="gender" name="gender" class="styled-select" required>
                        <option value="">--Select--</option>
                        <option value="Boys">Only for Boys</option>
                        <option value="Girls">Only for Girls</option>
                    </select>
                </div>


                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="text" id="price" name="price" required>
                </div>

                <div class="form-group">
                    <label for="address">Address:</label>
                    <textarea id="address" name="address" required></textarea>
                </div>

                <div class="form-group">
                    <label for="location">Location (Map URL):</label>
                    <input type="text" id="location" name="location" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" required>
                </div>

                <div class="form-group">
                    <label for="image">Main Image:</label>
                    <input type="file" id="image" name="image" required>
                </div>

                <input type="submit" value="Add Rental Home">
            </form>
        </div>
    </main>
</body>
</html>
