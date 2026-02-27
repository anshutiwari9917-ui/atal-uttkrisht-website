<!doctype html>
<html lang="en">

<head>
      <meta charset="utf-8">
    <title>Staff Profile | Atal Utkrisht Government Intermediate College Agastyamuni</title>
</head>
<?php
include("conn.php");
include("database.php");
?>
<?php include("header.php"); ?>
<!--/.header-area-->
<?php include("nav.php"); ?>
<!-- Subscription Start -->
<section class="main">
  <h2 class="main1">Staff Details </h2>
</section>
<section class="text-center">
  <div class="row">
    <div class="col-sm-10 staff">
      <table class="teacher-table">
        <thead>
          <tr>
            <th>क्र0 सं0</th>
            <th>समस्त कर्मचारियों के नाम</th>
            <th>पदनाम</th>
          </tr>
        </thead>
        <tbody>
          <?php
          // Fetch staff details from the database
          $query = "SELECT * FROM staff_db ORDER BY id ASC";
          $result = mysqli_query($conn, $query);
          if (mysqli_num_rows($result) > 0) {
            $count = 1;
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$count}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['position']}</td>
                    </tr>";
              $count++;
            }
          } else {
            echo "<tr><td colspan='3'>कोई डेटा उपलब्ध नहीं है</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

    <div class="col-sm-2 text-start">
      <?php include("quicklink.php"); ?>
    </div>
  </div>
</section>
<!-- Subscription End -->

<!-- Footer Start -->
<?php include("footer.php"); ?>
</body>
</html>
