<?php
include("conn.php");
if (!empty($_SESSION["id"])) {
  $id = $_SESSION["id"];
  $result = mysqli_query($conn, "SELECT * FROM user_admin WHERE id = $id");
  $row = mysqli_fetch_assoc($result);
} else {
  header("location:admin.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Access</title>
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
            <h1 class="m-0 text-center"><B> STAFF DETAILS</B></h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Staff Details</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-success" onclick="window.location.href='staff.php'">Add New Name</button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                    <th>Serial No.</th>
                    <th>Name</th>
                      <th>Position</th>
                      <th>Action</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
    <?php
    // Fetch data from the staff_db table
    $eventResult = mysqli_query($conn, "SELECT * FROM staff_db");

    while ($staff = mysqli_fetch_assoc($eventResult)) {
        $id = $staff['id']; 
        $num = $staff['number'];
        $name = $staff['name'];
        $position = $staff['position'];
        ?>
        <tr> <!-- Display the ID -->
            <td><?php echo $num; ?></td> <!-- Display the number -->
            <td><?php echo $name; ?></td> <!-- Display the name -->
            <td><?php echo $position; ?></td> <!-- Display the position -->
            <td>
                <a href='staff_update.php?id=<?php echo $id;?>' class='btn btn-primary btn-sm'>Update</a>
                <a href='delete_staff.php?id=<?php echo $id;?>' class='btn btn-danger btn-sm' onclick='return confirm("Are you sure you want to delete this file?");'>Delete</a>
            </td>
            <td> <?php
                                    if ($staff['is_active'] == '0') { ?>
                                        <a class="btn btn-danger btn-rounded" href="#">Inactive</a>
                                    <?php } if ($staff['is_active'] == '1') { ?>
                                        <a class="btn btn-info text-white btn-rounded" href="#">Active</a>
                                    <?php } ?></td>
        </tr>
    <?php } ?>
</tbody>

                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include("footer.php"); ?>
</div>
<!-- ./wrapper -->
<?php include("alljs.php");?>
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>
</body>
</html>
