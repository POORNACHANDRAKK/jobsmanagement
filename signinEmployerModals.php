<style>
.sgn { color: white; text-align:right; padding-right:30px; cursor: context-menu; }
.lk { color: #e9c46a; text-decoration:none; }
.lk:hover { color: #e9c46a; text-decoration:none; cursor: pointer; }
.ba { color:#e9c46a; }

/* Mobile Modal Styles */
@media (max-width: 991.98px) {
    .modal-dialog {
        width: 95% !important;
        margin: 10px auto !important;
    }
    
    .modal-content {
        border-radius: 10px !important;
    }
    
    .nav-tabs {
        width: 100% !important;
        font-size: 12px !important;
    }
    
    .tab-content {
        width: 100% !important;
    }
    
    .tab-pane {
        width: 100% !important;
        padding: 15px !important;
    }
    
    .fieldset {
        padding-right: 15px !important;
        margin-bottom: 15px !important;
    }
    
    .full-width {
        width: 100% !important;
        padding: 12px !important;
        font-size: 16px !important; /* Prevents zoom on iOS */
        border-radius: 5px !important;
        color: black !important;
    }
    
    .sgn {
        text-align: center !important;
        padding: 10px !important;
        font-size: 14px !important;
    }
    
    .modal-title {
        font-size: 1.2rem !important;
    }
    
    h3 {
        font-size: 1.1rem !important;
        padding-left: 15px !important;
    }
}

@media (max-width: 480px) {
    .modal-dialog {
        width: 98% !important;
        margin: 5px auto !important;
    }
    
    .nav-tabs li {
        padding-left: 5px !important;
    }
    
    .nav-tabs a {
        font-size: 11px !important;
        padding: 8px 12px !important;
    }
    
    .fieldset {
        padding-right: 10px !important;
    }
    
    .full-width {
        padding: 10px !important;
        font-size: 14px !important;
        color: black !important;
    }
}
</style>

<div class="modal fade" id="myEmployerModal" tabindex="-1" role="dialog" aria-labelledby="myEmployerModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-image: url(img/1bck.jpg);">
            <div class="modal-header">
              <button id="empSignInCloseBtn" class="close" data-dismiss="modal" aria-label="Close" style="color:white;">
              <span aria-hidden="true">&times;</span>
              </button>
              <h4 class="modal-title" id="myEmployerModalLabel" style="color:white;">Sign In</h4>
            </div>
          <div class="modal-body"> 
            <div id="cd-login"> 
              <form class="cd-form" method="post" action="signin.php">
		<p class="fieldset">
			<label class="image-replace cd-email" for="eemail" style="color: white;">E-mail</label>
                        <input class="full-width has-padding has-border" id="email" name="email" type="email" placeholder="Enter Your E-mail" required>
		</p>
                <p class="fieldset">
			<label class="image-replace cd-password" for="epass" style="color: white;">Password</label>
                        <input class="full-width has-padding has-border" id="password" name="password" type="password"  placeholder="Enter Your Password" required>
			<div id="loginresult" style="display:none;color:white;">Error message here!</div>
                </p>
                        <input type="hidden" id="currentPage" name="currentPage" value="<?php echo $_SERVER['PHP_SELF']; ?>">
                <p class="fieldset">
                        <input id="loginsubmit" class="full-width" type="submit" name="loginsubmit" value="Login">
                </p>
	      </form>
                <p class="cd-form-bottom-message">
                  <p id="regNowBtn"  class="sgn" data-toggle="modal" data-target="#empsignup"> Don't have an account? <a class="lk">Register Now!</a> </p>
                  <p class="sgn" data-toggle="modal" data-target="#forgotPasswordModal"> <a class="lk">Forgot Password?</a> </p>
                </p>                
	    </div>
          </div>
          <div class="modal-footer"></div>           
      </div>
    </div>
</div>

<div class="modal fade" id="empsignup" tabindex="-1" role="dialog" aria-labelledby="myEmployerModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="background-image: url(img/1bck.jpg);">
      <div class="modal-header">
          <button id="signUpCloseBtn" class="close" data-dismiss="modal" aria-label="Close" style="color:white;">
              <span aria-hidden="true">&times;</span>
          </button>
          <h4 class="modal-title" id="myEmployerModalLabel">New Account</h4>
      </div>
      <div class="modal-body">
          <div id="cd-empsignup"> 
            <div id="result" style="display:none;"></div>
            <div class="container">
                <ul class="nav nav-tabs" style="width: 535px;">
                    <li class="active " style="padding-left: 30px;"><a data-toggle="tab" href="#home" class="ba">Employer Register</a></li>
                    <li><a data-toggle="tab" class="ba" href="#menu1">Jobseeker Register</a></li>
                </ul>
                <div class="tab-content">
      <div id="home" class="tab-pane fadein active" style="width: 50%;">
          <h3 style="color: white; padding-left: 30px;">Register as Employer</h3>
      <form class="cd-form" method="post" action="registerEmployer.php">
					<p class="fieldset" style="padding-right: 30px;">
						<label class="image-replace cd-username" for="empsignup-username" style="color: white;">Username</label>
                                                <input class="full-width has-padding has-border" id="emp-name" name="name" type="text" placeholder="Enter Username" required>
					</p>
					<p class="fieldset" style="padding-right: 30px;">
						<label class="image-replace cd-email" for="empsignup-email" style="color: white;">E-mail</label>
                                                <input class="full-width has-padding has-border" id="emp-email" name="email" type="email" placeholder="Enter E-mail" required>
					</p>
					<p class="fieldset" style="padding-right: 30px;">
						<label class="image-replace cd-password" for="empsignup-password" style="color: white;">Password</label>
                                                <input class="full-width has-padding has-border" id="emp-password" name="password" type="password"  placeholder="Enter Password" required>
					</p>
					<p class="form-group">
                                            <button id="emp-regsubmit" class="full-width has-padding btn-success"  style="padding:10px; background-color: #e9c46a;color:#1d3557;">Create account</button>
					</p>
				</form>
    </div>
    <div id="menu1" class="tab-pane fade"  style="width: 50%;">
      <h3 style="color: white; padding-left: 30px;">Register as Job Seeker</h3>
      <form class="cd-form" method="post" action="registerJobseeker.php" enctype="multipart/form-data">
				<p class="fieldset" style="padding-right: 30px;">
					<label class="image-replace cd-username" for="empsignup-username" style="color: white;">Username</label>
                                                <input class="full-width has-padding has-border" id="seeker-name" name="name" type="text" placeholder="Enter Username" required>
				</p>
				<p class="fieldset" style="padding-right: 30px;">
					<label class="image-replace cd-email" for="empsignup-email" style="color: white;">E-mail</label>
					<input class="full-width has-padding has-border" id="seeker-email" name="email" type="email" placeholder="Enter E-mail" required>
				</p>
				<p class="fieldset" style="padding-right: 30px;">
					<label class="image-replace cd-password" for="empsignup-password" style="color: white;">Password</label>
                                                <input class="full-width has-padding has-border" id="seeker-password" name="password" type="password"  placeholder="Enter Password" required>
				</p>
                                        <p class="fieldset" style="padding-right: 30px;">
                                            <label class=" image-replace cd-username" for="empsignup-username" style="color: white;">Date of Birth</label>
                                            <input class="full-width has-padding has-border" id="dob" name="dob" type="date" placeholder="date of birth" required>
				</p>
                                         <p class="fieldset" style="padding-right: 30px;">
					<label class="image-replace cd-username" for="resume" style="color: white;">Resume (PDF only)</label>
                                                <input class="full-width has-padding has-border" id="resume" name="resume" type="file" accept=".pdf" required>
				</p>
				<p class="form-group">
                                            <button id="seeker-regsubmit" class="full-width has-padding btn-success" style="padding:10px; background-color: #e9c46a;color:#1d3557;">Create account</button>
				</p>
			</form>
    </div>
  </div>
</div>
	</div>
     
    </div>
  </div>
</div></div>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" role="dialog" aria-labelledby="forgotPasswordModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background-image: url(img/1bck.jpg);">
            <div class="modal-header">
                <button class="close" data-dismiss="modal" aria-label="Close" style="color:white;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="forgotPasswordModalLabel" style="color:white;">Reset Password</h4>
            </div>
            <div class="modal-body">
                <div id="forgotPasswordResult" style="display:none;color:white;"></div>
                <form id="forgotPasswordForm">
                    <p class="fieldset">
                        <label style="color: white;">E-mail</label>
                        <input class="full-width has-padding has-border" name="email" type="email" placeholder="Enter Your E-mail" required>
                    </p>
                    <p class="fieldset">
                        <label style="color: white;">New Password</label>
                        <input class="full-width has-padding has-border" name="newPassword" type="password" placeholder="Enter New Password" required>
                    </p>
                    <p class="fieldset">
                        <input class="full-width" type="submit" value="Change Password">
                    </p>
                </form>
                <script>
                $('#forgotPasswordForm').on('submit', function(e) {
                    e.preventDefault();
                    $.post('forgotPassword.php', $(this).serialize(), function(data) {
                        var result = JSON.parse(data);
                        $('#forgotPasswordResult').show().text(result.message);
                    });
                });
                </script>
            </div>
        </div>
    </div>
</div>