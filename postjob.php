<?php
include 'authorizeEmployer.php';
$id = 0;
$name = $category = $minexp = $salary = $industry = $desc = $role = $eType = $status = $msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' || $_SERVER['REQUEST_METHOD'] == 'GET') {
    include 'connect.php';
    if (isset($_GET['update']) && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM post WHERE eid = ? AND id = ?");
        $stmt->bind_param("ii", $eid, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $name = $row['name'];
            $category = $row['category'];
            $minexp = $row['minexp'];
            $salary = $row['salary'];
            $industry = $row['industry'];
            $desc = $row['desc'];
            $role = $row['role'];
            $eType = $row['eType'];
            $status = $row['status'];
        }
    }

    if (isset($_POST['submitPost'])) {

        $id = intval($_POST['id']);
        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        $category = $_POST['category'] === 'Other' ? filter_var($_POST['other_category'], FILTER_SANITIZE_STRING) : filter_var($_POST['category'], FILTER_SANITIZE_STRING);
        $minexp = filter_var($_POST['minexp'], FILTER_SANITIZE_STRING);
        $salary = filter_var($_POST['salary'], FILTER_SANITIZE_STRING);
        $industry = $_POST['industry'] === 'Other' ? filter_var($_POST['other_industry'], FILTER_SANITIZE_STRING) : filter_var($_POST['industry'], FILTER_SANITIZE_STRING);
        $desc = filter_var($_POST['desc'], FILTER_SANITIZE_STRING);
        $role = filter_var($_POST['role'], FILTER_SANITIZE_STRING);
        $eType = filter_var($_POST['eType'], FILTER_SANITIZE_STRING);
        $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);

        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE post SET date = CURRENT_DATE(), name = ?, category = ?, minexp = ?, `desc` = ?, salary = ?, industry = ?, role = ?, employmentType = ?, status = ? WHERE id = ? AND eid = ?");
            $stmt->bind_param("sssssssssii", $name, $category, $minexp, $desc, $salary, $industry, $role, $eType, $status, $id, $eid);
        } else {
            $stmt = $conn->prepare("INSERT INTO post (date, eid, name, category, minexp, `desc`, salary, industry, role, employmentType, status) VALUES (CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssssssss", $eid, $name, $category, $minexp, $desc, $salary, $industry, $role, $eType, $status);
        }

        if ($stmt->execute()) {
            if (isset($_GET['update'])) {
                header('location: employerAccount.php');
            } else {
                $msg = "New Post has been created successfully";
            }
        } else {
            $msg = "Error: Registration failed. Please try again.";
        }
    }
}
?>


<html>

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">
    <title> Post A Job | Employer</title>

    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/Animate.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>


    <link href="css/mobile.css" rel="stylesheet" type="text/css">
    <style>
        .pc { animation: pc 3s infinite ease-in-out; margin-left: 30px; margin-top: 5px; }
        @keyframes pc { 0% { transform: translate(0, 0px); } 50% { transform: translate(0, 15px); } 100% { transform: translate(0, 0px); } }
        .bbb { padding-top: 30px; }
        
        /* Mobile Post Job Styles */
        @media (max-width: 991.98px) {
            .post-job-title {
                font-size: 2.5rem !important;
                text-align: center !important;
                padding: 20px !important;
            }
            
            .job-form-container {
                width: 95% !important;
                min-height: auto !important;
                margin: 10px auto !important;
                padding: 20px !important;
            }
            
            .form-group {
                margin-bottom: 20px !important;
            }
            
            .form-control {
                height: 45px !important;
                font-size: 16px !important;
                padding: 12px !important;
            }
            
            .submit-btn {
                width: 100% !important;
                height: 50px !important;
                font-size: 16px !important;
                margin-top: 20px !important;
            }
        }
    </style>

<body style="font-family: 'Sora', sans-serif;">

    <?php
    include 'navBar.php';

    ?>
    <!-- Main Container -->
    <div class="container-fluid" style="background-color: #e9c46a;">
        <?php
        include 'connect.php';
        $eid = intval($_SESSION["eid"]);
        $stmt = $conn->prepare("SELECT * FROM employer WHERE id = ?");
        $stmt->bind_param("i", $eid);
        $stmt->execute();
        $resultE = $stmt->get_result();
        if ($resultE->num_rows > 0) {
            if ($rowE = $resultE->fetch_assoc()) {
                $ename = $rowE["name"];
                $email = $rowE["email"];
            }
        }


        ?>


        <div class="hero">

            <h3 class="pc post-job-title" style="padding-top: 120px; font-size: 90px; text-align: center;"><b>POST A JOB</b></h3>

            <div class="container contact-form job-form-container" style="background-color: #2a9d8f; width: 700px; min-height: 1100px; box-shadow: 0px 0px 25px #1e1e1e; align-items: center; justify-content: center; display: flex; padding: 0px;">
                <form method="post">

                    <div class="row">

                        <div class="col">


                            <input type='hidden' value="<?php echo $id; ?>" name='id' />

                            <div class="form-group">
                                <label for="name">Job Title:</label>
                                <input type="text" name="name" class="form-control" style="border-radius:0px; height: 50px;" placeholder="Enter Job Title" value="<?php echo $name; ?>" />
                            </div>

                            <div class="form-group">
                                <label for="category">Job Category</label>
                                <select type="text" name="category" id="category" class="form-control" style="border-radius:0px; height: 50px;" onchange="toggleOtherInput('category')">
                                    <?php include 'categoryOptions.php'; ?>
                                    <option value="Other">Other</option>
                                </select>
                                <input type="text" name="other_category" id="other_category" class="form-control" style="border-radius:0px; height: 50px; margin-top: 10px; display: none;" placeholder="Please specify category">
                            </div>

                            <div class="form-group">
                                <label for="minexp">Minimum Experiance</label>
                                <input type="text" name="minexp" class="form-control" style="border-radius:0px; height: 50px;" placeholder="Enter Minimum Expireince" value="<?php echo $minexp; ?>" />
                            </div>

                            <div class="form-group">
                                <label for="salary">Salary Budget</label>
                                <input type="text" name="salary" class="form-control" style="border-radius:0px; height: 50px;" placeholder="Enter Salary" value="<?php echo $salary; ?>" />
                            </div>

                            <div class="form-group">
                                <label for="industry">Job industry</label>
                                <select type="text" name="industry" id="industry" class="form-control" style="border-radius:0px; height: 50px;" onchange="toggleOtherInput('industry')">
                                    <?php include 'industryOptions.php'; ?>
                                    <option value="Other">Other</option>
                                </select>
                                <input type="text" name="other_industry" id="other_industry" class="form-control" style="border-radius:0px; height: 50px; margin-top: 10px; display: none;" placeholder="Please specify industry">
                            </div>


                            <div class="form-group">
                                <label for="desc">Job requirements</label>
                                <input type="text" name="desc" class="form-control" style="border-radius:0px; height: 50px;" placeholder="Description" value="<?php echo $desc; ?>" />
                            </div>

                            <div class="form-group">
                                <label for="role">Role</label>
                                <input type="text" name="role" class="form-control" style="border-radius:0px; height: 50px;" placeholder="Enter Role" value="<?php echo $role; ?>" />
                            </div>

                            <div class="form-group">
                                <label for="eType">Employment Type</label>
                                <select type="text" name="eType" class="form-control" style="border-radius:0px; height: 50px;">
                                    <option>Permanent</option>
                                    <option>Part-Time</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="eType">Status</label>
                                <select type="text" name="status" class="form-control" style="border-radius:0px; height: 50px;">
                                    <option>Open <?php if ($status == 'open') {
                                                        echo "checked='true'";
                                                    } ?> </option>
                                    <option>Close <?php if ($status == 'closed') {
                                                        echo "checked='true'";
                                                    } ?> </option>
                                </select>
                            </div>

                            <div class="form-group bbb">

                                <button type="submit" name="submitPost" class="btn submit-btn" style="background-color: #001219; color: #e9d8a6;
                            box-shadow: none; border-radius: 0px; height: 50px; width: 500px;"> <b> POST A JOB </b> </button>

                                <div style="font-family: Sora; font-size: 15px; color: #ffd6a5; padding-top: 15px;">
                                    <b><?php echo $msg; ?></b>
                                </div>

                            </div>

                        </div>
                    </div>
                </form>
            </div>






        </div>



    </div>




    <script src="js/signinModal.js"></script>
    <script>
        function toggleOtherInput(type) {
            const select = document.getElementById(type);
            const otherInput = document.getElementById('other_' + type);
            
            if (select.value === 'Other') {
                otherInput.style.display = 'block';
                otherInput.required = true;
            } else {
                otherInput.style.display = 'none';
                otherInput.required = false;
                otherInput.value = '';
            }
        }
    </script>
</body>

</html>