<?php
include("conn.php");

// Ensure user is authenticated
if (!empty($_SESSION["id"])) {
  $id = $_SESSION["id"];
  $result = mysqli_query($conn, "SELECT * FROM user_admin WHERE id = $id");
  $row = mysqli_fetch_assoc($result);
} else {
  header("location:admin.php");
  exit;
}
// Fetch existing staff details
if (isset($_GET['id'])) {
    $staff_id = intval($_GET['id']);
    $query = "SELECT * FROM staff_db WHERE id = $staff_id";
    $staff_result = mysqli_query($conn, $query);

    if ($staff_result && mysqli_num_rows($staff_result) > 0) {
        $staff_data = mysqli_fetch_assoc($staff_result);
    } else {
        echo "<script>alert('Staff not found!'); window.location.href='stafftable.php';</script>";
        exit;
    }
} else {
    header("location:stafftable.php");
    exit;
}

// Update staff details
if (isset($_POST["submit"])) { // Ensure ID is passed correctly
    
    // Sanitize and retrieve input values
    $num = mysqli_real_escape_string($conn, $_POST['number']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);

    $update_query = "UPDATE staff_db SET number = '$num', name = '$name', position = '$position' WHERE id = $staff_id";
    echo $update_query; // Debugging output
    
    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Staff details updated successfully!'); window.location.href='stafftable.php';</script>";
    } else {
        die("Error updating staff details: " . mysqli_error($conn)); 
    }
  }    
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Update Staff Details</title>
  <?php include("allcss.php"); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <?php include("header.php"); ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <?php include("sidebar.php"); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0 text-center"><b>UPDATE STAFF DETAILS</b></h1>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-1"></div>
          <div class="col-md-10">
            <!-- Update Event Form -->
            <div class="card card-info">
              <div class="card-header">
                <h2 class=text-center>Staff Details</h2>
              </div>
              <form class="form-horizontal" method="POST" action="">
                <!-- Card Body -->
                <div class="card-body">
                  <div class="form-group ">
                    <div class="row">
                  <div class="col-sm-6">
                    <label for="number" class="col-sm-3 col-form-label">Serial Number :- </label>
                    <input type="text" name="number" class="form-control" id="text1" placeholder="Enter number..." value="<?= htmlspecialchars($staff_data['number']); ?>" required>
</div>
                    <div class="col-sm-6">
                    <label for="name" class="col-sm-2 col-form-label"> Name :-</label>
                    <input type="text" name="name" class="form-control" id="text2" placeholder="Enter name ...." value="<?= htmlspecialchars($staff_data['name']); ?>" required>
                    </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-3"></div>
                    <div class="col-sm-6">
                    <label for="position" class="col-sm-2 col-form-label">Position :-</label>
                    <input type="text" name="position" class="form-control" id="text3" placeholder="Enter position...." value="<?= htmlspecialchars($staff_data['position']); ?>" required>
                    </div>
                    <div class="col-sm-3"></div>
                  </div>
                </div>
                <!-- /.card-body -->

                <!-- Card Footer -->
                <div class="card-footer" style="text-align:center;">
                  <button type="submit" name="submit" class="btn btn-info">Update</button>
                  <a href="stafftable.php" class="btn btn-secondary">Cancel</a>
                </div>
                <!-- /.card-footer -->
              </form>
            </div>
            <!-- /.card -->
          </div>
        </div>
      </div>
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include("footer.php"); ?>
</div>
<!-- ./wrapper -->
<?php include("alljs.php"); ?>
</body>
</html>
