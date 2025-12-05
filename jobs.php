<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">
  <title>JobsConnect | Job Listings</title>
  <link href="css/bootstrap.css" rel="stylesheet">
  <link href="css/Animate.css" rel="stylesheet">
  <link href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" rel="stylesheet">
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="css/mobile.css" rel="stylesheet" type="text/css">
  <link href="css/mobile-enhanced.css" rel="stylesheet" type="text/css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

  <style>
    .btn { cursor: pointer; transition: 0.8s; }
    .btn:hover { transform: scale(1.1); }
    .dm { padding-top: 100px; }
    .mbbtn { width: 120px; height: 40px; background-color: #e9c46a; color: black; transition: 0.4s; }
    .mbbtn:hover { transform: scale(1.08); }
    .floating { animation: floating 3s infinite ease-in-out; margin-left: 30px; margin-top: 5px; }
    @keyframes floating { 0% { transform: translate(0, 0px); } 50% { transform: translate(0, 15px); } 100% { transform: translate(0, 0px); } }
    .crd { height: 320px; width: 460px; border-radius: 20px; cursor: pointer; transition: 0.8s; }
    .crd:hover { transform: scale(1.05); }
    
    /* Mobile-specific styles */
    @media (max-width: 991.98px) {
      .search-container {
        padding: 15px !important;
        text-align: center !important;
      }
      
      .search-form {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        gap: 10px !important;
      }
      
      .search-input {
        width: 100% !important;
        max-width: 300px !important;
        border-radius: 25px !important;
      }
      
      .search-btn {
        width: 100% !important;
        max-width: 300px !important;
        border-radius: 25px !important;
      }
      
      .sidebar-mobile {
        order: -1 !important;
        margin-bottom: 30px !important;
      }
      
      .jobs-container {
        padding: 15px !important;
      }
      
      .job-card {
        margin: 10px 0 !important;
        width: 100% !important;
        height: auto !important;
      }
    }
  </style>

</head>

<body style="font-family: 'Sora', sans-serif;">

  <?php
  include 'navBar.php';
  include 'signinEmployerModals.php';
  ?>

  <!-- Main Container -->
  <div class="container-fluid" style="background-color: #18303B;">

    <div class="hero" style="color:whitesmoke; min-height: 100vh;">
      <br>
      <br>

      <div style="width: 100%" class="row">
        <div class="col-md-9">
          <div class="search-container" style="margin-top: 30px; padding-left: 50px;">
            <h1 id="jbs">Find jobs</h1>
            <form class="search-form example" action="jobs.php">
              <input class="search-input" style="color:#000; height:45px; width:800px; border-radius:30px 0px 0px 30px;" type="text" placeholder="Search For Jobs.." name="q">
              <button class="search-btn" type="submit" style="height:45px; width:160px; border-radius:0px 30px 30px 0px; background-color: #257059; "><i class="fa fa-search bb"></i></button>
            </form>
          </div>

          <div class="container jobs-container" style="padding-left:50px; padding-top:50px; padding-bottom:50px;">


            <?php
            include 'connect.php';
            $sql = "SELECT COUNT(*) as total FROM post";
            $totalresult = $conn->query($sql);
            $row = $totalresult->fetch_assoc();
            $numberofposts = $row['total'];
            ?>
                <h3 style="font-family: 'Schoolbell', cursive; font-family: 'Vollkorn', serif; color: #f2cc8f; padding-left:4px;"> Total Job Posts Available: <?php echo $numberofposts; ?> </h3>



            <div class="row" style="display: flex; flex-wrap: wrap;">
              <?php $name = $category = $minexp = $salary = $industry = $desc = $role = $eType = $status = "";

              include 'connect.php';
              if (isset($_GET['q'])) {
                $searchTerm = '%' . filter_var($_GET['q'], FILTER_SANITIZE_STRING) . '%';
                $stmt = $conn->prepare("SELECT *, (SELECT name FROM employer WHERE id=post.eid) as ename FROM post WHERE name LIKE ? ORDER BY date");
                $stmt->bind_param("s", $searchTerm);
              } elseif (isset($_GET['industry'])) {
                $industry = filter_var($_GET['industry'], FILTER_SANITIZE_STRING);
                $stmt = $conn->prepare("SELECT *, (SELECT name FROM employer WHERE id=post.eid) as ename FROM post WHERE industry = ? ORDER BY date");
                $stmt->bind_param("s", $industry);
              } elseif (isset($_GET['category'])) {
                $category = filter_var($_GET['category'], FILTER_SANITIZE_STRING);
                $stmt = $conn->prepare("SELECT *, (SELECT name FROM employer WHERE id=post.eid) as ename FROM post WHERE category = ? ORDER BY date");
                $stmt->bind_param("s", $category);
              } else {
                $stmt = $conn->prepare("SELECT *, (SELECT name FROM employer WHERE id=post.eid) as ename FROM post ORDER BY date");
              }

              $stmt->execute();
              $result = $stmt->get_result();
              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  $pid = $row['id'];
                  $jobtitle = $row['name'];
                  $category = $row['category'];
                  $minexp = $row['minexp'];
                  $salary = $row['salary'];
                  $industry = $row['industry'];
                  $desc = $row['desc'];
                  $role = $row['role'];
                  $ename = $row['ename'];
                  $status = $row['status'];
              ?>

                  <div class="col-md-4 crd job-card" style="margin: 20px; background-color:#257059; padding: 20px; color: white;">

                    <h3 style="color: #e9c46a"> <b> <?php echo $jobtitle; ?> <b> </h3>
                    <!-- ------------------------------------------------------------------ -->
                    <h5 style="color:#99D98C">By <?php echo $ename; ?> </h5> <br>
                    <!-- ------------------------------------------------------------------ -->
                    <h5> <b style="color:#F8D4A7">Job Description:</b> <br> </h5>
                    <h5 style="color: white;"><?php echo $desc; ?></h5>
                    <!-- ------------------------------------------------------------------ -->
                    <h5><b style="color:#F8D4A7">Experience Required:</b>
                      <?php echo $minexp; ?> years </h5>
                    <!-- ------------------------------------------------------------------ -->
                    <h5><b style="color:#F8D4A7">Salary:</b>
                      <?php echo $salary; ?> </h5> <br>
                    <!-- ------------------------------------------------------------------ -->
                    <a href="applyJob.php?id=<?php echo $pid; ?>" class="pull-right" style="font-family: 'Sora', sans-serif; color:#e9c46a;">
                      <h3><strong>Apply</strong></h3>
                    </a>
                  </div>



              <?php }
              } else {
                echo '<div class="" style="justify-content:center;">';
                echo ' <img src="img/err.svg" width=600px /> ';
                echo '</div>';
              } ?>

            </div>
          </div>
        </div>

        <div class="col-md-3 sidebar-mobile" style="height: 100vh;">

          <br><br>
          <div class="animated slideInRight dm">
            <img class="floating" src="img/rytsrc.svg" style="width:300px; height: 300px;" />
          </div>

          <br><br>
          <div style="padding-top:10px; padding-right:30px;">
            <h3>Jobs By Category</h3>
            <form>
              <div>
                <select class="form-control" name='category' style="border-radius:0px; margin-bottom: 10px;">
                  <?php include "categoryOptions.php"; ?>
                </select>
                <input class="btn btn-success mbbtn" type="submit" value="Search" style="border-radius:0px; width: 100%;" />
              </div>
            </form>
          </div><br><br>

          <br><br>
          <div style="padding-top:10px; padding-right:30px;">
            <h3>Jobs By Industry</h3>
            <form>
              <select class="form-control" name='industry' style="border-radius:0px; margin-bottom: 10px;">
                <?php include "industryOptions.php"; ?>
              </select>
              <input class="btn btn-success mbbtn" type="submit" value="Search" style="border-radius:0px; width: 100%;" />
            </form>
          </div>

        </div>
      </div>
    </div>

  </div>

  <!--first row -->
  <script src="js/tilt.jquery.min.js"></script>
  <script src="js/signinModal.js"></script>



  <button style="display:none;" type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#msgModal" id="msgModalBtn">Open Modal</button>

  <!-- Modal -->
  <div id="msgModal" class="modal fade" role="dialog">

    <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <?php if (isset($_GET['msg'])) {
            $msg = $_GET['msg'];
            if ($msg == 'success') {
              echo  "<h4 class='modal-title'>Job Applied Successfully!</h4>";
            } else if ($msg == 'error') {
              echo  "<h4 class='modal-title'>Some Error occured Pls try again later!</h4>";
            } else if ($msg == 'dup') {
              echo "<h4 class='modal-title'>You have already applied for this job.\n "
                . "Check your application status in 'Jobs Applied' section</h4>";
            }
          } ?>
        </div>
      </div>
    </div>
  </div>

  <?php
  if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'login') {
  ?>

      <script>
        $('#loginAnchor').trigger("click");
      </script>
    <?php } else {
    ?>
      <script>
        $('#msgModalBtn').trigger("click");
      </script>
  <?php
    }
  } ?>
</body>

</html>
