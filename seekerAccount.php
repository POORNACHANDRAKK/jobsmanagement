<?php include 'authorizeSeeker.php'; ?>
<html>

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">
    <title> Account | Job Seeker</title>

    <link href="css/simpleGridTemplate.css" rel="stylesheet" type="text/css">
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="css/Animate.css" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link href="css/Animate.css" rel="stylesheet" type="text/css">
    <link href="css/animate.min.css" rel="stylesheet" type="text/css">

    <!--FONTS-->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="css/mobile.css" rel="stylesheet" type="text/css">
    <style>
        .tiltContain {
            margin-top: 0%;
        }

        .btnTilt {
            height: 75px;
            background: rgba(225, 225, 225, 0.2);
            color: white;
            font-family: Sora;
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
        
        /* Mobile Account Page Styles */
        @media (max-width: 991.98px) {
            .account-container {
                flex-direction: column !important;
                text-align: center !important;
            }
            
            .profile-image {
                margin: 20px auto !important;
                width: 150px !important;
            }
            
            .profile-info {
                padding: 20px !important;
                margin-top: 0 !important;
            }
            
            .info-section {
                margin-bottom: 20px !important;
                padding: 15px !important;
                background: rgba(255,255,255,0.1) !important;
                border-radius: 10px !important;
            }
        }
    </style>

<body style="font-family: 'Sora', sans-serif;">

    <?php
    include 'navBar.php';
    include 'signinEmployerModals.php';
    ?>
    <!-- Main Container -->
    <div class="container-fluid" style="background-color:#87CEEB; padding: 50px;">
        <?php
        include 'connect.php';
        $sid = $_SESSION["sid"];
        $sqlE = "select * from seeker where id = '$sid' ;";



        $resultE = $conn->query($sqlE);
        if ($resultE->num_rows > 0) {
            // output data of each row
            if ($rowE = $resultE->fetch_assoc()) {
                $name =  $rowE["name"];
                $email =  $rowE["email"];
                $resume =  $rowE["resume"];
            }
        }

        ?>


        <div class="hero" style="background: none;">
            <div class="row account-container" style="width: 100%; display: flex; align-items: center;">
                <div class="col-md-6">
                    <img src="img/5.jpg" class="img-circle pc profile-image" width="200" style="margin: 20%; box-shadow: 0px 0px 20px #1e1e1e;">
                </div>

                <div class="col-md-6 profile-info" style="height: 100vh; color: #333;">
                    <div class="info-section">
                        <h2 style="margin-top:100px; color: #333;">User Name</h2>
                        <h4 style="color: #333;"><?php echo $name; ?></h4>
                    </div>
                    
                    <div class="info-section">
                        <h2 style="color: #333;">Email</h2>
                        <h4 style="color: #333;"><?php echo $email; ?></h4>
                    </div>
                    
                    <div class="info-section">
                        <h2 style="color: #333;">Resume</h2>
                        <?php if($resume): ?>
                            <a href="uploads/resumes/<?php echo $resume; ?>" target="_blank" class="btn btn-primary">View Resume</a>
                        <?php else: ?>
                            <h4 style="color: #333;">No resume uploaded</h4>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--first row -->

    <script src="js/tilt.jquery.min.js"></script>
    <script src="js/signinModal.js"></script>
</body>

</html>