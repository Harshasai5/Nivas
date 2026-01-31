<?php
include 'admin/db.php';
$boys = $conn->query("SELECT * FROM boys_hostels");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Boys Hostels</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header style="text-align:center; padding:30px; background:#f0f2ff;">
    <h1 style="color:#2d2aa5;">🏨 Boys Hostels</h1>
    <p>Find the best boys hostels near your campus</p>
    <div class="filters" style="margin-top:10px;">
      <a href="index.php">All</a>
      <a href="boys.php" class="active">Boys Hostels</a>
      <a href="girls.php">Girls Hostels</a>
      <a href="rentals.php">Private Rooms</a>
    </div>
  </header>

  <div class="cards-wrapper">
    <?php while($row = $boys->fetch_assoc()) { 
      $data = [
        'name'=>$row['name'], 'info'=>$row['facilities'], 'price'=>$row['price'],
        'location'=>$row['location'], 'phone'=>$row['phone'],
        'image'=>"uploads/boys_hostels/".$row['image']
      ]; ?>
      <div class="card category-boys">
        <img src="uploads/boys_hostels/<?php echo $row['image']; ?>" alt="Boys Hostel">
        <h3><?php echo $row['name']; ?> (Boys Hostel)</h3>
        <p><b> Price</b>:<?php echo $row['price']; ?>/-</p>
        <p><b>Facilities</b>:<br><?php echo nl2br($row['facilities']); ?></p>
        <button onclick='showDetails(<?php echo json_encode($data); ?>)'>Read More</button>
      </div>
    <?php } ?>
  </div>
</body>
</html>
