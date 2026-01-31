<?php
include 'admin/db.php';
$boys = $conn->query("SELECT * FROM boys_hostels");
$girls = $conn->query("SELECT * FROM girls_hostels");
$rentals = $conn->query("SELECT * FROM rental_homes");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Hostel Finder</title>
  <link rel="stylesheet" href="style.css">
  <style>
  body { font-family: Arial, sans-serif; margin:0; background:#f9f9fc; }

  .cards-wrapper { 
    display:flex; 
    flex-wrap:wrap; 
    gap:20px; 
    justify-content:center; 
    padding:20px; 
  }

  .card { 
    background:white; 
    border-radius:12px; 
    width:300px; 
    padding:15px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1); 
    text-align:left; 
  }

  .card img { 
    width:100%; 
    height:160px; 
    object-fit:cover; 
    border-radius:10px; 
  }

  .card h3 { margin:10px 0; color:#2d2aa5; }

  .card p { color:#555; font-size:14px; margin-bottom:10px; }

  .card button { 
    background:#4a60d0; 
    color:white; 
    border:none; 
    padding:8px 14px;
    border-radius:6px; 
    cursor:pointer; 
  }

  /* Filter buttons */
  .filters button { 
    background:#eee; 
    border:none; 
    padding:8px 16px; 
    margin:0 5px;
    border-radius:20px; 
    cursor:pointer; 
  }
  .filters button.active { 
    background:#4a60d0; 
    color:white; 
  }

  /* Side panel (desktop) */
  .side-panel { 
    width:0; 
    transition:0.3s; 
    background:#fff; 
    position:fixed; 
    right:0; top:0;
    height:100%; 
    overflow-y:auto; 
    box-shadow:-2px 0 6px rgba(0,0,0,0.2); 
    padding:20px; 
  }
  .side-panel.open { width:400px; }
  .side-panel img { 
    width:100%; 
    border-radius:10px; 
    margin-bottom:10px; 
  }

  /* Modal (mobile) */
  .modal { 
    display:none; 
    position:fixed; 
    top:0; left:0; 
    width:100%; height:100%;
    background:rgba(0,0,0,0.5); 
    z-index:1000; 

    /* Center content */
    display:flex; 
    align-items:center; 
    justify-content:center;
  }

  .modal-content { 
    background:#fff; 
    padding:20px; 
    width:90%; 
    max-width:400px;
    border-radius:10px; 
    animation: fadeIn 0.3s ease-in-out;
  }

  .close { 
    float:right; 
    font-size:20px; 
    cursor:pointer; 
  }

  /* Fade-in animation */
  @keyframes fadeIn {
    from { transform:scale(0.8); opacity:0; }
    to   { transform:scale(1); opacity:1; }
  }

  /* Responsive */
  @media(max-width:768px){
    .cards-wrapper { 
      flex-direction:column !important; 
      align-items:center !important; 
    }
    .card { 
      width:100% !important; 
      max-width:95% !important; 
    }
    .side-panel { display:none; }
  }

  @media(min-width:769px){ 
    .modal { display:none !important; } 
  }
</style>

</head>
<body>

<header style="text-align:center; padding:30px; background:#f0f2ff;">
  <h1 style="color:#2d2aa5;">🏨 Student Hostel Finder</h1>
  <p>Discover the best hostels and rooms near your campus</p>
  <div style="margin-top:15px;">
    <input type="text" id="searchBox" placeholder="Search hostels..."
      style="padding:8px;width:60%;border-radius:6px;border:1px solid #ccc;">
    <div class="filters" style="margin-top:10px;">
  <button class="active" onclick="filterCards('all', this)">All</button>
  <button onclick="filterCards('boys', this)">Boys Hostels</button>
  <button onclick="filterCards('girls', this)">Girls Hostels</button>
  <button onclick="filterCards('rental', this)">Private Rooms</button>
</div>

<!-- Extra filter only for rentals -->
<div id="rental-filters" style="display:none; margin-top:10px;" class="filters">
  <button onclick="filterRentals('all')">All</button>
  <button onclick="filterRentals('boys')">Boys</button>
  <button onclick="filterRentals('girls')">Girls</button>
</div>

  </div>
</header>

<div class="cards-wrapper" id="cardsWrapper">
  <?php while($row = $boys->fetch_assoc()) { 
    $data = [
      'name'=>$row['name'], 'info'=>$row['facilities'], 'price'=>$row['price'],
      'location'=>$row['location'], 'phone'=>$row['phone'],
      'image'=>"uploads/boys_hostels/".$row['image']
    ]; ?>
    <div class="card category-boys">
      <img src="uploads/boys_hostels/<?php echo $row['image']; ?>" alt="Boys Hostel">
      <h3><?php echo $row['name']; ?> (Boys Hostel)</h3>
       <p><b> Price</b>:<?php echo nl2br($row['price']); ?>/-</p>
      <p><b>Facilities</b>:<br><?php echo nl2br($row['facilities']); ?></p>
      <button onclick='showDetails(<?php echo json_encode($data); ?>)'>Read More</button>
    </div>
  <?php } ?>

  <?php while($row = $girls->fetch_assoc()) { 
    $data = [
      'name'=>$row['name'], 'info'=>$row['facilities'], 'price'=>$row['price'],
      'location'=>$row['location'], 'phone'=>$row['phone'],
      'image'=>"uploads/girls_hostels/".$row['image']
    ]; ?>
    <div class="card category-girls">
      <img src="uploads/girls_hostels/<?php echo $row['image']; ?>" alt="Girls Hostel">
      <h3><?php echo $row['name']; ?> (Girls Hostel)</h3>
      <p><b> Price</b>:<?php echo nl2br($row['price']); ?>/-</p>
      <p><b>Facilities</b>:<br> <?php echo nl2br($row['facilities']); ?></p>
      <button onclick='showDetails(<?php echo json_encode($data); ?>)'>Read More</button>
    </div>
  <?php } ?>

    <?php while($row = $rentals->fetch_assoc()) { 
        $data = [
            'name'=>$row['home_name'], 
            'info'=>$row['address'], 
            'price'=>$row['price'],
            'location'=>$row['location'], 
            'phone'=>$row['phone'],
            'image'=>"uploads/rental_homes/".$row['image']
        ]; 
        ?>
        <div class="card category-rental gender-<?php echo strtolower($row['gender']); ?>">
            <img src="uploads/rental_homes/<?php echo $row['image']; ?>" alt="Rental Home">
            <h3><?php echo $row['home_name']; ?> (Rental Home)</h3>
            <p><b> Price</b>: <?php echo $row['price']; ?>/-</p>
            <p><b> Gender</b>: <?php echo ucfirst($row['gender']); ?></p>
            <p><b>Address</b>:<br><?php echo nl2br($row['address']); ?></p>
            <button onclick='showDetails(<?php echo json_encode($data); ?>)'>Read More</button>
        </div>
    <?php } ?>

</div>

<!-- Side panel (desktop) -->
<div id="sidePanel" class="side-panel">
  <span class="close" onclick="closePanel()">✖</span>
  <div id="sideContent"></div>
</div>

<!-- Modal (mobile) -->
<div id="myModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">✖</span>
    <div id="modalContent"></div>
  </div>
</div>

<script>

function showDetails(data){
  const details = `
    <h2>${data.name}</h2>
    <img src="${data.image}" style="width:100%;border-radius:10px;margin-bottom:10px;">
    <p><b>Price:</b> ₹${data.price}</p>
    <p><b>Details:</b><br>${data.info.replace(/\n/g,'<br>')}</p>
    <p><b>Phone:</b> <a href="tel:${data.phone}">${data.phone}</a></p>
    <p><a href="${data.location}" target="_blank">📍 View Location</a></p>
  `;

  if(window.innerWidth <= 768){
    // Mobile → show modal popup
    document.getElementById('modalContent').innerHTML = details;
    document.getElementById('myModal').style.display = "flex";  // flex center
  } else {
    // Desktop → show side panel
    document.getElementById('sideContent').innerHTML = details;
    document.getElementById('sidePanel').classList.add("open");
  }
}

let activeFilter = 'all'; // store current filter

/* Filter buttons */
function filterCards(type, btn){
  activeFilter = type; // update active filter

  document.querySelectorAll('.card').forEach(card=>{
    card.style.display = (type==='all' || card.classList.contains('category-'+type)) ? 'block':'none';
  });

  document.querySelectorAll('.filters button').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');

  // Show rental sub-filter only if "rental" is selected
  document.getElementById('rental-filters').style.display = (type==='rental') ? 'block' : 'none';

  // re-run search so both filter + search apply
  applySearch();
}

/* Search */
document.getElementById('searchBox').addEventListener('keyup', applySearch);

function applySearch(){
  let val = document.getElementById('searchBox').value.toLowerCase();

  document.querySelectorAll('.card').forEach(card=>{
    // must match both filter + search
    let matchFilter = (activeFilter==='all' || card.classList.contains('category-'+activeFilter));
    let matchSearch = card.innerText.toLowerCase().includes(val);

    card.style.display = (matchFilter && matchSearch) ? 'block':'none';
  });
}

/* Rental gender filter */
function filterRentals(gender){
  document.querySelectorAll('.category-rental').forEach(card=>{
    card.style.display = (gender==='all' || card.classList.contains('gender-'+gender)) ? 'block':'none';
  });
}

function closePanel(){
  document.getElementById('sidePanel').classList.remove("open");
}

function closeModal(){
  document.getElementById('myModal').classList.remove("open");
}

</script>

</body>
</html>
