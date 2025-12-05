<?php include 'authorizeEmployer.php'; ?>
<html>

<head>


    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">
    <title> View Applicants | Employer</title>

    <link href="css/simpleGridTemplate.css" rel="stylesheet" type="text/css">
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="css/Animate.css" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>
    <link href="css/Animate.css" rel="stylesheet" type="text/css">
    <link href="css/animate.min.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css">
    <!--FONTS-->
    <link href="https://fonts.googleapis.com/css2?family=Kodchasan:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="css/mobile.css" rel="stylesheet" type="text/css">

    <style>
        .tiltContain {
            margin-top: 0%;
        }

        .btnTilt {
            height: 75px;
            background: rgba(45, 213, 222, 0.97);
            color: white;
            font-family: Comfortaa;
        }

        .textDarkShadow {
            text-shadow: 0px 0px 3px #000, 3px 3px 5px #41eaf3ff;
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

        .user-info {
            margin-bottom: 50px;
        }
        
        .dataTables_wrapper {
            background-color: #ADD8E6 !important;
        }
        
        .dataTables_info, .dataTables_paginate {
            background-color: #ADD8E6 !important;
            color: #000 !important;
        }
        
        .hero {
            background-color: #ADD8E6 !important;
        }
        
        .row {
            background-color: #ADD8E6 !important;
        }
        
        .col, .col-md-6, .col-md-12 {
            background-color: #ADD8E6 !important;
        }
        

        
        @media (max-width: 768px) {
            .container-fluid {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
            .row {
                padding-left: 0px !important;
                padding-right: 0px !important;
            }
            .col-md-6 {
                text-align: center;
                margin-bottom: 20px;
            }
            .pc {
                width: 150px !important;
                margin: 10% !important;
            }
            .user-info {
                padding-left: 0px !important;
                padding-top: 20px !important;
                text-align: center;
                position: static !important;
            }
            .table-responsive {
                font-size: 12px;
            }
        }
    </style>

<body style="font-family: 'Sora', sans-serif; background-color: #ADD8E6;">

    <?php
    include 'navBar.php';

    ?>
    <!-- Main Container -->
    <div class="container-fluid" style="padding-left: 0px; padding-right: 0px; color: #fff; background-color: #ADD8E6;">
        <?php
        include 'connect.php';

        $sql = "select * from employer where id = '$eid' ;";



        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            // output data of each row
            if ($row = $result->fetch_assoc()) {
                $name =  $row["name"];
                $email =  $row["email"];
            }
        }

        ?>


        <div class="hero" style="background-color: #ADD8E6;">


            <div style="width: 100%; padding-left: 50px; padding-right: 50px; " class="row">

                <div class="col" style="background-color: #ADD8E6;">
                    <div class="col-md-6" style="padding-top:0px;">
                        <img src="img/3.png" class=" pc" width="300" style="margin: 20%;">
                    </div>
                    <div style="padding-left: 500px; padding-top: 90px;" class="user-info">

                        <div>
                            <h4 style="margin-top:100px; color: #333;">User Name</h4>
                            <h3 style="color: #333;"><b><?php echo $name; ?></b></h3>
                        </div>

                        <div style="padding-top: 30px;">
                            <h4 style="color: #333;">Email</h4>
                            <h3 style="color: #333;"><strong><?php echo $email; ?></strong></h3>
                        </div>



                    </div>
                </div>

                <div style=" height: 100vh; margin-top:0px; background-color: #ADD8E6;" class="col-md-12">
                    <div>
                        <h3 style="padding-bottom:30px; color: #333;">Applications Received:</h3>
                    </div>
                    <table class="table table-hover table-responsive table-striped" id='jobappliedTable' style="background-color: #fff; color: #000;">
                        <thead>
                            <th>Post Id</th>
                            <th>Applicant's Name</th>
                            <th>Date Applied</th>
                            <th>Job Title</th>
                            <th>Resume</th>
                            <th>Application Status</th>
                        </thead>
                        <tbody>

                            <?php
                            $sql = "select id,sid,pid,(select name from seeker where id=j.sid)as sname,date,"
                                . "(select name from post where id=j.pid)as title,"
                                . "(select resume from seeker where id=j.sid)as resume,"
                                . "status from jobsapplied j where pid in (select id from post where eid=$eid);";

                            $appresult = $conn->query($sql);
                            if ($appresult->num_rows > 0) {
                                // output data of each row
                                while ($row = $appresult->fetch_assoc()) {
                                    $id = $row['id'];  //application id
                                    $pid = $row['pid'];
                                    $sname = $row['sname'];
                                    $title = $row['title'];
                                    $date = $row['date'];
                                    $resume = $row['resume'];
                                    $status = $row['status'];

                            ?>
                                    <tr>
                                        <td><?php echo $pid; ?></td>
                                        <td><?php echo $sname; ?></td>
                                        <td><?php echo $date; ?></td>
                                        <td><?php echo $title; ?></td>
                                        <td>
                                            <?php if($resume): ?>
                                                <a href="uploads/resumes/<?php echo $resume; ?>" target="_blank" class="btn btn-sm btn-primary">View Resume</a>
                                            <?php else: ?>
                                                No resume
                                            <?php endif; ?>
                                        </td>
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




    <!--first row -->

    <script src="js/tilt.jquery.min.js"></script>
    <script src="js/signinModal.js"></script>
    <script>
        $(document).ready(function() {
            $('#jobappliedTable').DataTable({
                "pageLength": 10,
                "lengthChange": false
            });
        });
    </script>
</body>

</html>