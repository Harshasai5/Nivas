<?php
include 'db.php';

// Handle update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $facilities = $_POST['facilities'];
    $location = $_POST['location'];
    $phone = $_POST['phone'];

    // If new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/boys_hostels/" . $image);
        $conn->query("UPDATE boys_hostels SET name='$name', price='$price', facilities='$facilities', location='$location', phone='$phone', image='$image' WHERE id=$id");
    } else {
        $conn->query("UPDATE boys_hostels SET name='$name', price='$price', facilities='$facilities', location='$location', phone='$phone' WHERE id=$id");
    }
    header("Location: display_boys_hostel.php");
    exit();
}

// Delete record
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM boys_hostels WHERE id=$id");
    header("Location: display_boys_hostel.php");
    exit();
}

// Fetch all data
$result = $conn->query("SELECT * FROM boys_hostels");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Display Boys Hostel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        h2 { text-align: center; color: #333; }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
            background: #fff;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th { background: #4CAF50; color: white; }
        tr:hover { background: #f1f1f1; }
        img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
            transition: all 0.3s ease-in-out;
        }
        .edit-btn { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .delete-btn { background: linear-gradient(135deg, #f85032, #e73827); }
        .edit-btn:hover, .delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            padding-top: 80px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.6);
        }
        .modal-content {
            background: white;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
            width: 40%;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.3);
        }
        .close {
            color: red;
            float: right;
            font-size: 22px;
            font-weight: bold;
            cursor: pointer;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background: #4CAF50;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>🏢 Boys Hostel List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Facilities</th>
        <th>Location</th>
        <th>Phone</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= $row['facilities'] ?></td>
            <td><a href="<?= $row['location'] ?>" target="_blank">View Map</a></td>
            <td><?= $row['phone'] ?></td>
            <td><img src="../uploads/boys_hostels/<?= $row['image'] ?>" alt="Image"></td>
            <td>
                <button class="btn edit-btn" onclick='openEditModal(<?= json_encode($row) ?>)'>Edit</button>
                <a href="?delete=<?= $row['id'] ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this hostel?');">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

<!-- Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Edit Boys Hostel</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="editId">
            <label>Name:</label>
            <input type="text" name="name" id="editName" required>
            <label>Price:</label>
            <input type="text" name="price" id="editPrice" required>
            <label>Facilities:</label>
            <textarea name="facilities" id="editFacilities" required></textarea>
            <label>Location (Google Maps Link):</label>
            <input type="text" name="location" id="editLocation" required>
            <label>Phone:</label>
            <input type="text" name="phone" id="editPhone" required>
            <label>Image (Leave empty to keep old one):</label>
            <input type="file" name="image">
            <input type="submit" name="update" value="Update">
        </form>
    </div>
</div>

<script>
    function openEditModal(data) {
        document.getElementById("editId").value = data.id;
        document.getElementById("editName").value = data.name;
        document.getElementById("editPrice").value = data.price;
        document.getElementById("editFacilities").value = data.facilities;
        document.getElementById("editLocation").value = data.location;
        document.getElementById("editPhone").value = data.phone;
        document.getElementById("editModal").style.display = "block";
    }
    function closeModal() {
        document.getElementById("editModal").style.display = "none";
    }
    window.onclick = function(event) {
        if (event.target == document.getElementById("editModal")) {
            closeModal();
        }
    }
</script>

</body>
</html>
