
$(document).ready(function () {

    $(".container").hide().fadeIn(700);

    $("#registrationForm").on("submit", function (event) {

        let mobile = $("input[name='mobile']").val();

        if (!/^[0-9]{10}$/.test(mobile)) {
            alert("Please enter a valid 10-digit mobile number.");
            event.preventDefault();
            return;
        }

        let email = $("input[name='email']").val();

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
            return;
        }

        if (!confirm("Are you sure you want to submit your application?")) {
            event.preventDefault();
        }
    });

    $(".reset-btn").on("click", function () {
        alert("The form has been reset.");
    });

});
