$(document).ready(function() {
    // Handle login form submission
    $('#loginsubmit').click(function(e) {
        e.preventDefault();
        
        var email = $('#email').val();
        var password = $('#password').val();
        
        if (!email || !password) {
            $('#loginresult').html('Please fill in all fields').show();
            return;
        }
        
        $.ajax({
            url: 'signin.php',
            type: 'POST',
            data: {
                email: email,
                password: password
            },
            success: function(response) {
                var result = JSON.parse(response);
                if (result.type === 'success') {
                    window.location.reload();
                } else {
                    $('#loginresult').html(result.text).show();
                }
            },
            error: function() {
                $('#loginresult').html('An error occurred. Please try again.').show();
            }
        });
    });
    
    // Close modal when clicking register now
    $('#regNowBtn').click(function() {
        $('#myEmployerModal').modal('hide');
    });
    
    // Handle forgot password form submission
    $('#forgotPasswordForm').submit(function(e) {
        e.preventDefault();
        
        var email = $('#forgotEmail').val();
        
        if (!email) {
            $('#forgotPasswordResult').html('Please enter your email').show();
            return;
        }
        
        $.ajax({
            url: 'forgotPassword.php',
            type: 'POST',
            data: { email: email },
            success: function(response) {
                var result = JSON.parse(response);
                if (result.success) {
                    $('#forgotPasswordResult').html(result.message).css('color', '#4CAF50').show();
                    $('#forgotPasswordForm')[0].reset();
                } else {
                    $('#forgotPasswordResult').html(result.message).css('color', '#f44336').show();
                }
            },
            error: function() {
                $('#forgotPasswordResult').html('An error occurred. Please try again.').css('color', '#f44336').show();
            }
        });
    });
    
    // Close forgot password modal when clicking forgot password link
    $('[data-target="#forgotPasswordModal"]').click(function() {
        $('#myEmployerModal').modal('hide');
    });
    
    // Show/hide password functionality
    $('.hide-password').click(function(e) {
        e.preventDefault();
        var passwordField = $(this).siblings('input[type="password"], input[type="text"]');
        if (passwordField.attr('type') === 'password') {
            passwordField.attr('type', 'text');
            $(this).text('Hide');
        } else {
            passwordField.attr('type', 'password');
            $(this).text('Show');
        }
    });
});