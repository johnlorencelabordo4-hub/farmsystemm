$(document).ready(function() {
    $('#signupForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            fname: $('#fname').val(),
            lname: $('#lname').val(),
            address: $('#address').val(),
            bday: $('#bday').val(),
            contact: $('#contact').val()
        };

        $.ajax({
            url: 'farmers_singup.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    window.location.href = response.redirect;
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Connection error. Please try again.');
            }
        });
    });
});
