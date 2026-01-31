<?php
include 'db.php';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_query = "DELETE FROM girls_hostels WHERE id = $id";
    mysqli_query($conn, $delete_query);
    header("Location: display_girls_hostel.php");
    exit();
}

// Handle update request
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $facilities = mysqli_real_escape_string($conn, $_POST['facilities']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $update_query = "UPDATE girls_hostels SET name='$name', price='$price', facilities='$facilities', location='$location', phone='$phone' WHERE id=$id";
    mysqli_query($conn, $update_query);
    header("Location: display_girls_hostel.php");
    exit();
}

// Fetch data
$query = "SELECT * FROM girls_hostels";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Display Girls Hostel</title>
    <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 20px;
    }
    h2 {
        text-align: center;
        color: #d63384;
        font-weight: 600;
        margin-bottom: 20px;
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
        text-align: left;
        border-bottom: 1px solid #f1f1f1;
    }
    th {
        background-color: #d63384;
        color: white;
        font-size: 15px;
        letter-spacing: 0.5px;
    }
    tr:hover {
        background-color: #fdf1f7;
    }
    img {
        max-width: 80px;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .btn {
        padding: 8px 16px;
        border: none;
        cursor: pointer;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    .edit-btn {
        background: linear-gradient(45deg, #e83e8c, #d63384);
        color: white;
    }
    .edit-btn:hover {
        background: linear-gradient(45deg, #d63384, #b82f6f);
        transform: translateY(-2px);
    }
    .delete-btn {
        background: linear-gradient(45deg, #ff4d4f, #d9363e);
        color: white;
    }
    .delete-btn:hover {
        background: linear-gradient(45deg, #d9363e, #b72b2f);
        transform: translateY(-2px);
    }
    a {
        color: #0077b6;
        font-weight: 500;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background: rgba(0, 0, 0, 0.45);
        animation: fadeIn 0.3s ease-in-out;
    }
    .modal-content {
        background: white;
        margin: 8% auto;
        padding: 25px;
        border-radius: 12px;
        width: 400px;
        box-shadow: 0px 4px 14px rgba(0,0,0,0.15);
        animation: slideDown 0.3s ease-in-out;
    }
    .close {
        float: right;
        font-size: 22px;
        cursor: pointer;
        color: #888;
    }
    .close:hover {
        color: #d63384;
    }
    input, textarea {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s ease;
    }
    input:focus, textarea:focus {
        border-color: #d63384;
        box-shadow: 0px 0px 5px rgba(214, 51, 132, 0.3);
    }
    .update-btn {
        background: linear-gradient(45deg, #e83e8c, #d63384);
        color: white;
        border: none;
        padding: 10px 14px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        width: 100%;
    }
    .update-btn:hover {
        background: linear-gradient(45deg, #d63384, #b82f6f);
        transform: translateY(-2px);
    }

    /* Animations */
    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }
    @keyframes slideDown {
        from {transform: translateY(-30px); opacity: 0;}
        to {transform: translateY(0); opacity: 1;}
    }
</style>

</head>
<body>
    <h2>Girls Hostel Details</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Home Name</th>
            <th>Price</th>
            <th>Facilities</th>
            <th>Location</th>
            <th>Phone</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['price']); ?></td>
            <td><?php echo htmlspecialchars($row['facilities']); ?></td>
            <td><a href="<?php echo htmlspecialchars($row['location']); ?>" target="_blank">View Map</a></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><img src="../uploads/girls_hostels/<?php echo htmlspecialchars($row['image']); ?>" alt="Hostel Image"></td>
            <td>
                <button 
                    class="btn edit-btn" 
                    onclick='openModal(
                        <?php echo json_encode($row["id"]); ?>, 
                        <?php echo json_encode($row["name"]); ?>, 
                        <?php echo json_encode($row["price"]); ?>, 
                        <?php echo json_encode($row["facilities"]); ?>, 
                        <?php echo json_encode($row["location"]); ?>, 
                        <?php echo json_encode($row["phone"]); ?>
                    )'>
                    Edit
                </button>
                <a href="?delete=<?php echo $row['id']; ?>" 
                class="btn delete-btn" 
                onclick="return confirm('Are you sure you want to delete this hostel?');">
                Delete
                </a>
            </td>

        </tr>
        <?php } ?>
    </table>

    <!-- Popup Edit Form -->
    <div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Edit Boys Hostel</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="editId">

            <label for="editName">Name:</label>
            <input type="text" name="name" id="editName" required>

            <label for="editPrice">Price:</label>
            <input type="text" name="price" id="editPrice" required>

            <label for="editFacilities">Facilities:</label>
            <textarea name="facilities" id="editFacilities" required></textarea>

            <label for="editLocation">Location (Google Maps Link):</label>
            <input type="text" name="location" id="editLocation" required>

            <label for="editPhone">Phone:</label>
            <input type="text" name="phone" id="editPhone" required>

            <label for="editImage">Image (Leave empty to keep old one):</label>
            <input type="file" name="image" id="editImage">

            <input type="submit" name="update" value="Update" class="update-btn">
        </form>
    </div>
</div>

    <script>
        function openModal(id, name, price, facilities, location, phone) {
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editPrice').value = price;
            document.getElementById('editFacilities').value = facilities;
            document.getElementById('editLocation').value = location;
            document.getElementById('editPhone').value = phone;
            document.getElementById('editModal').style.display = 'block';
        }
        window.onclick = function(event) {
            if (event.target == document.getElementById('editModal')) {
                document.getElementById('editModal').style.display = 'none';
            }
        }
    </script>
</body>
</html>
