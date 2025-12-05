<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-default navbar-fixed-top navbar-inverse" style="box-shadow: 0px 3px 4px rgba(225, 225, 225, .6); font-family: 'Sora', sans-serif;">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#defaultNavbar1" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php" style="padding-left: 50px; font-size:25px; color:white;">
        <img src="img/jobsConnect.svg" style="width:25px; height:25px; margin-right:8px; display:inline-block;" alt="JobsConnect">
        JobsConnect
      </a>
    </div>

    <div class="collapse navbar-collapse" id="defaultNavbar1" style="padding-right:50px;">
      <ul class="nav navbar-nav navbar-right">
        <?php
        if (isset($_SESSION['login_user'])) {
          $myusername = htmlspecialchars($_SESSION['login_user']);
          echo '<li><a href="jobs.php">JOBS</a></li>
          <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">' . $myusername . '<span class="caret"></span></a>
          <ul class="dropdown-menu" role="menu">
            <li><a href="seekerAccount.php">My Profile</a></li>
            <li><a href="AppliedJobs.php">Jobs Applied</a></li>
            <li><a href="logout.php">Logout</a></li>
          </ul></li>';
        } elseif (isset($_SESSION['login_employer'])) {
          $myusername = htmlspecialchars($_SESSION['login_employer']);
          echo '<li><a href="postjob.php">Post a job</a></li>
          <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">' . $myusername . '<span class="caret"></span></a>
          <ul class="dropdown-menu" role="menu">
            <li><a href="employerAccount.php">My Account</a></li>
            <li><a href="ViewApplicants.php">View Applications</a></li>
            <li><a href="logout.php">Logout</a></li>
          </ul></li>';
        } elseif (isset($_SESSION['login_admin'])) {
          $myusername = htmlspecialchars($_SESSION['login_admin']);
          echo '<li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">' . $myusername . '<span class="caret"></span></a>
          <ul class="dropdown-menu" role="menu">
            <li><a href="adminAccount.php">My Account</a></li>
            <li><a href="ViewApplicantsAdmin.php">View All Applications</a></li>
            <li><a href="logout.php">Logout</a></li>
          </ul></li>';
        } else {
          echo '<li><a id="loginAnchor" href="#" data-toggle="modal" data-target="#myEmployerModal">SIGN IN</a></li>';
        }
        ?>
      </ul>
    </div>
  </div>
</nav>
