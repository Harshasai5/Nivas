<?php
include 'db.php';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_query = "DELETE FROM rental_homes WHERE id = $id";
    mysqli_query($conn, $delete_query);
    header("Location: display_rental_home.php");
    exit();
}

// Handle update request
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $home_name = mysqli_real_escape_string($conn, $_POST['home_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    if (!empty($_FILES["image"]["name"])) {
        $targetDir = "../uploads/rental_homes/";
        $imageName = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $imageName;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);

        $update_query = "UPDATE rental_homes 
                         SET home_name='$home_name', gender='$gender', price='$price', address='$address', location='$location', phone='$phone', image='$imageName'
                         WHERE id=$id";
    } else {
        $update_query = "UPDATE rental_homes 
                         SET home_name='$home_name', gender='$gender', price='$price', address='$address', location='$location', phone='$phone'
                         WHERE id=$id";
    }

    mysqli_query($conn, $update_query);
    header("Location: display_rental_home.php");
    exit();
}

// Fetch data
$query = "SELECT * FROM rental_homes";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Display Rental Homes</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #0077b6;
        }
        table {
            width: 95%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.08);
        }
        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #f1f1f1;
        }
        th {
            background-color: #0077b6;
            color: white;
        }
        tr:hover {
            background-color: #eaf4fc;
        }
        img {
            max-width: 80px;
            border-radius: 6px;
        }
        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }
        .edit-btn {
            background: #0077b6;
            color: white;
        }
        .delete-btn {
            background: #d9363e;
            color: white;
        }
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.45);
        }
        .modal-content {
            background: #fff;
            margin: 5% auto;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .close {
            float: right;
            font-size: 22px;
            cursor: pointer;
            color: #888;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        select {
            background-color: #fff;
            transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        select:focus {
            border-color: #80bdff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
        }
        .update-btn {
            background-color: #27ae60;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
            position: sticky;
            bottom: 0;
        }
    </style>
</head>
<body>
    <h2>Rental Home Details</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Home Name</th>
            <th>Gender</th>
            <th>Price</th>
            <th>Address</th>
            <th>Location</th>
            <th>Phone</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['home_name']) ?></td>
            <td><?= htmlspecialchars($row['gender']) ?></td>
            <td><?= htmlspecialchars($row['price']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><a href="<?= htmlspecialchars($row['location']) ?>" target="_blank">View Map</a></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><img src="../uploads/rental_homes/<?= htmlspecialchars($row['image']) ?>" alt="Rental Image"></td>
            <td>
                <button class="btn edit-btn" onclick='openModal(
                    <?= json_encode($row["id"]) ?>,
                    <?= json_encode($row["home_name"]) ?>,
                    <?= json_encode($row["gender"]) ?>,
                    <?= json_encode($row["price"]) ?>,
                    <?= json_encode($row["address"]) ?>,
                    <?= json_encode($row["location"]) ?>,
                    <?= json_encode($row["phone"]) ?>
                )'>Edit</button>
                <a href="?delete=<?= $row['id'] ?>" class="btn delete-btn" onclick="return confirm('Delete this home?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Edit Rental Home</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="editId">

                <label for="editName">Home Name:</label>
                <input type="text" name="home_name" id="editName" required>

                <label for="editGender">Gender:</label>
                <select name="gender" id="editGender" required>
                    <option value="">-- Select --</option>
                    <option value="Boys">Only for Boys</option>
                    <option value="Girls">Only for Girls</option>
                </select>

                <label for="editPrice">Price:</label>
                <input type="text" name="price" id="editPrice" required>

                <label for="editAddress">Address:</label>
                <textarea name="address" id="editAddress" required></textarea>

                <label for="editLocation">Location (Google Maps Link):</label>
                <input type="text" name="location" id="editLocation" required>

                <label for="editPhone">Phone:</label>
                <input type="text" name="phone" id="editPhone" required>

                <label for="image">Image (Leave empty to keep old one):</label>
                <input type="file" name="image">

                <input type="submit" name="update" value="Update" class="update-btn">
            </form>
        </div>
    </div>

<script>
function openModal(id, home_name, gender, price, address, location, phone) {
    document.getElementById('editId').value = id;
    document.getElementById('editName').value = home_name;
    document.getElementById('editGender').value = gender;
    document.getElementById('editPrice').value = price;
    document.getElementById('editAddress').value = address;
    document.getElementById('editLocation').value = location;
    document.getElementById('editPhone').value = phone;
    document.getElementById('editModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

window.onclick = function(event) {
    if (event.target == document.getElementById('editModal')) {
        closeModal();
    }
}
</script>
</body>
</html>
