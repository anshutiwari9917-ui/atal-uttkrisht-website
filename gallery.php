<!doctype html>
<html lang="en">

<head>
      <meta charset="utf-8">
    <title>Gallery | Atal Utkrisht Government Intermediate College Agastyamuni</title>
</head>
<?php
include("conn.php");
include("database.php");
?>
<?php include("header.php"); ?>
<?php include("nav.php"); ?> <!-- Include database connection -->

<!-- Page Title -->
<section class="main">
  <h2 class="main1">Gallery</h2>
</section>

<!-- Gallery Section -->
<section id="explore" class="explore">
  <div class="container">
    <div class="section-header">
      <h2>PHOTOS GALLERY</h2>
    </div>
    <div class="explore-content">
      <div class="row">
        <div class="gallery">
        
        <?php
// Fetch images from the database
$query = "SELECT imagename FROM fixed_db"; // Change 'fixed_db' to your actual table name
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $image = htmlspecialchars($row['imagename']);
        echo '<div class="col-lg-4 col-md-6 col-sm-6 mb-4">';
        echo '<img src="assets/images/' . $image . '" class="img-fluid" onclick="openPopup(this.src)">';
        echo '</div>';
    }
} else {
    echo "<p>No images found.</p>";
}
?>

        </div>

      </div>
    </div>
  </div>
</section>

<!-- Popup Container -->
<div class="popup" id="imagePopup">
    <span class="close-btn" onclick="closePopup()">&times;</span>
    <img id="popupImg">
</div>

<?php include("footer.php"); ?>

<!-- CSS for Popup -->
<!-- JavaScript for Popup -->
<script>
    function openPopup(src) {
        document.getElementById("popupImg").src = src;
        document.getElementById("imagePopup").style.display = "flex";
    }
    function closePopup() {
        document.getElementById("imagePopup").style.display = "none";
    }
</script>

</body>
</html>
