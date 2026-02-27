<?php
include("conn.php");
include("database.php");
?>
<?php include("header.php"); ?>
<?php include("nav.php"); ?>
<!doctype html>
<html class="no-js" lang="en">

<!--welcome-hero start -->
<section id="home">
  <div class="swiper mySwiper">
    <div class="slider">
      <?php
        if ($result) {
            while ($data = mysqli_fetch_assoc($result)) {
                echo '<img src="admin/images/' . htmlspecialchars($data['filename']) . '" alt="Slider Image">'; // end swiper-slide
            }
        } else {
            echo '<p>No images found</p>';
        }
        ?>
    </div> <!-- end swiper-wrapper -->
  </div> <!-- end swiper -->

  </div> <!-- end swiper-wrapper -->
  </div> <!-- end swiper -->

  <!-- Navigation Buttons -->

  <!-- Pagination -->
  <div class="swiper-pagination"></div>
  </div>
</section>
<!--/.welcome-hero-->
<section class="notice">
  <div class="notice-content">
    <div class="marquee">
      <?php
            if ($notice->num_rows > 0) {
                while ($row = $notice->fetch_assoc()) {
                    echo '<span>📢 ' . htmlspecialchars($row["notice"]) . ' &nbsp;&nbsp;|&nbsp;&nbsp;</span>';
                }
            } else {
                echo '<span>📢 No notices available at the moment.</span>';
            }
            ?>
    </div>
  </div>
</section>

<section class="atal">
  <div class="row">
    <div class="col-sm-6">
      <h2>Welcome Atal Utkrist Government Inter College</h2>
    </div>
    <div class="col-sm-6">
      <p>Welcome to Atal Utkrisht Government Intermediate College Agastyamuni. It is a dream, a vision that every child deserves the opportunity to become the best version of
        themselves, and that is the aspiration we strive to actualize. </p>
    </div>
  </div>
</section>

<section class="container mt-4">
  <div class="row d-flex flex-wrap justify-content-center">
    <div class="col-md-2 col-sm-6 col-12 box box1">
      <img src="assets/images/students.png" alt="strength" class="img-fluid">
      <h2 class="info"><a href="#">Transfer Certificate</a></h2>
    </div>
    <div class="col-md-2 col-sm-6 col-12 box box2">
      <img src="assets/images/staff.png" alt="strength" class="img-fluid">
      <h2 class="info"><a href="#">Syllabus</a></h2>
    </div>
    <div class="col-md-2 col-sm-6 col-12 box box3">
      <img src="assets/images/staff-stdent.png" alt="strength" class="img-fluid">
      <h2 class="info"><a href="#">Academic Calendar</a></h2>
    </div>
    <div class="col-md-2 col-sm-6 col-12 box box4">
      <img src="assets/images/testimonial.png" alt="strength" class="img-fluid">
      <h2 class="info"><a href="#">Topper Student</a></h2>
    </div>
    <div class="col-md-2 col-sm-6 col-12 box box5">
      <img src="assets/images/testimonial.png" alt="strength" class="img-fluid">
      <h2 class="info"><a href="#">Result</a></h2>
    </div>
  </div>
</section>
<!--works end -->

<!--explore start -->
<section id="explore" class="explore">
  <div class="container">
    <div class="section-header">
      <h2>PHOTOS GALLERY</h2>
    </div>
    <div class="explore-content">
      <div class="row">
        <div class="gallery">

          <?php
if (mysqli_num_rows($fixed) > 0) {
    while ($row = mysqli_fetch_assoc($fixed)) {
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
<!-- Popup Container -->
<div class="popup" id="imagePopup">
  <span class="close-btn" onclick="closePopup()">&times;</span>
  <img id="popupImg">
</div>
<!-- pop end  -->

<!--/.container-->
</section>
<!--/.explore-->
<!--explore end -->
<!-- this section for principal info -->
<section class="container mt-4">
  <div class="row gov-info">
    <div class="col-12">
      <div class="row schoolinfo">
        <!-- Image Section -->
        <div class="col-md-5 col-sm-12 photo text-center">
          <img src="assets/images/user.jpg" alt="Principal Image" class="img-fluid">
        </div>

        <!-- Content Section -->
        <div class="col-md-7 col-12" style="margin-top: -30px;padding: 20px;">
          <h2 class="text-center header"> PRINCIPAL DESK</h2>
          <p>
            PM Shri Atal Utkrisht Govt. Inter College provides an academic environment blended with
            love and discipline conducive to overall development of a child's personality and helps them
            grow as enlightened and useful citizens, capable of adjusting to the requirements of life.
            We endeavor to impart the best possible qualitative education to students based on modern
            techniques through well-organized and fully equipped classrooms.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- end principal content -->
<!-- statistics strat -->
<section id="statistics" class="statistics">
  <div class="container">
    <div class="statistics-counter">
      <div class="col-md-3 col-sm-6">

      </div>
      <!--/.col-->
      <div class="col-md-3 col-sm-6">

      </div>
      <!--/.col-->
      <div class="col-md-3 col-sm-6">

      </div>
      <!--/.col-->
      <div class="col-md-3 col-sm-6">

      </div>
      <!--/.col-->
    </div>
    <!--/.statistics-counter-->
  </div>
  <!--/.container-->

</section>
<!--/.counter-->
<!-- statistics end -->

<!--subscription strat -->
<!--/subscription-->
<!--subscription end -->

<!--footer start-->
<?php
include("footer.php");
?>
<?php
include("home.js");
?>
</body>

</html>