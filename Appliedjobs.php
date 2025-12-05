<?php include 'authorizeSeeker.php'; ?>
<html>

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">

    <title> Jobs Applied | Job Seeker</title>

    <link href="css/simpleGridTemplate.css" rel="stylesheet" type="text/css">
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="css/Animate.css" rel="stylesheet" type="text/css">

    <link type="text/css" rel="css/bootstrap.min.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <script type="text/javascript" src="js/jquery-3.3.1.js"></script>
    <script type="text/javascript" src="js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="js/dataTables.bootstrap.min.js"></script>
    <link href="css/Animate.css" rel="stylesheet" type="text/css">
    <link href="css/animate.min.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="css/kodchasan.css" rel="stylesheet">
    <link href="css/mobile.css" rel="stylesheet" type="text/css">

    <!--FONTS-->
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">


    <style>
        .tiltContain {
            margin-top: 0%;
        }

        .btnTilt {
            height: 75px;
            background: rgba(225, 225, 225, 0.2);
            color: white;
            font-family: Comfortaa;
        }

        .textDarkShadow {
            text-shadow: 0px 0px 3px #000, 3px 3px 5px #003333;
        }

        .pc {
            animation-name: pc;
            animation-duration: 3s;
            animation-iteration-count: infinite;
            animation-timing-function: ease-in-out;
            margin-left: 30px;
            margin-top: 5px;
        }

        @keyframes pc {
            0% {
                transform: translate(0, 0px);
            }

            50% {
                transform: translate(0, 15px);
            }

            100% {
                transform: translate(0, -0px);
            }
        }
        
        /* Mobile Applied Jobs Styles */
        @media (max-width: 991.98px) {
            .applied-jobs-profile {
                flex-direction: column !important;
                text-align: center !important;
            }
            
            .user-info-mobile {
                position: static !important;
                padding: 20px !important;
                margin-top: 0 !important;
            }
            
            .jobs-table-mobile {
                padding: 15px !important;
                overflow-x: auto !important;
            }
        }
    </style>

<body style="font-family: 'Sora', sans-serif;">

    <?php
    include 'navBar.php';

    ?>
    <!-- Main Container -->
    <div class="container-fluid" style="background-color: #87CEEB; padding: 50px;">

        <?php
        include 'connect.php';

        $sql = "select * from seeker where id = '$sid' ;";



        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            // output data of each row
            if ($row = $result->fetch_assoc()) {
                $name =  $row["name"];
                $email =  $row["email"];
            }
        }
        ?>


        <div class="hero" style="background: none;">


            <div class="row applied-jobs-profile" style="width: 100%; padding-left: 50px; padding-right: 50px;">
                <div class="col-md-6" style="padding-top:50px;">
                    <img src="img/5.jpg" class="img-circle pc" width="200" style="margin: 20%; box-shadow: 0px 0px 20px #1e1e1e;">
                </div>

                <div class="col-md-6 user-info-mobile" style="padding-top: 150px;">
                    <div style="margin-bottom: 20px; padding: 15px; background: rgba(255,255,255,0.1); border-radius: 10px;">
                        <h4 style="color: #333;">User Name</h4>
                        <h2 style="color: #333;"><?php echo $name; ?></h2>
                    </div>
                    <div style="padding: 15px; background: rgba(255,255,255,0.1); border-radius: 10px;">
                        <h4 style="color: #333;">Email</h4>
                        <h2 style="color: #333;"><?php echo $email; ?></h2>
                    </div>
                </div>
            </div>

            <div class="row" style="width: 100%; padding-left: 50px; padding-right: 50px; margin-top: 50px;">
                <div class="col-md-12 jobs-table-mobile">
                    <div>
                        <h3 style="padding-bottom: 30px; color: #333;">Jobs Applied by you:</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped" id='jobappliedTable' style="background-color: #fff; color: #000;">
                        <thead>
                            <th>Post Id</th>
                            <th>Company Name</th>
                            <th>Job Title</th>
                            <th>Date Applied</th>
                            <th>Min Experiance</th>
                            <th>Salary</th>
                            <th>Job Description</th>
                            <th>Status</th>

                        </thead>
                        <tbody>

                            <?php
                            $sql = "select id,(select name from employer where id=post.eid)as ename,name,minexp,salary,`desc`,(select date from jobsapplied where pid=post.id and sid=$sid)as date,(select status from jobsapplied where pid=post.id and sid=$sid)as appstatus  from post where id in (select pid from jobsapplied where sid=$sid);";
                            $appresult = $conn->query($sql);
                            if ($appresult->num_rows > 0) {
                                // output data of each row
                                while ($row = $appresult->fetch_assoc()) {
                                    $ename = $row['ename'];
                                    $id = $row['id'];
                                    $title = $row['name'];
                                    $date = $row['date'];
                                    $minexp = $row['minexp'];
                                    $salary = $row['salary'];
                                    $desc = $row['desc'];
                                    $status = $row['appstatus'];

                            ?>
                                    <tr>
                                        <td><?php echo $id; ?></td>
                                        <td><?php echo $ename; ?></td>
                                        <td><?php echo $title; ?></td>
                                        <td><?php echo $date; ?></td>
                                        <td><?php echo $minexp; ?></td>
                                        <td><?php echo $salary; ?></td>
                                        <td><?php echo $desc; ?></td>
                                        <td><?php echo $status; ?></td>


                                    </tr>
                            <?php
                                }
                            }
                            ?>

                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
            </div>






        </div>



    </div>




    <!--first row -->

    <script src="js/tilt.jquery.min.js"></script>
    <script src="js/signinModal.js"></script>
    <script>
        $(document).ready(function() {
            $('#jobappliedTable').DataTable();
        });
    </script>
</body>

</html>