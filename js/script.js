$(document).ready(function () {

    // ---------- Animations ----------

    // heading fades in and grows a little (like the lab animate example)
    $("#heading").hide().fadeIn(1500).animate({ fontSize: "+=4px" }, 800);

    // form sections slide down one after another
    $(".form-section").hide();
    $(".form-section").each(function (i) {
        $(this).delay(300 * i).slideDown(600);
    });

    // show / hide instructions
    $("#btnInfo").click(function () {
        $("#instructions").slideToggle("slow");
        if ($(this).text() == "Show Instructions") {
            $(this).text("Hide Instructions");
        } else {
            $(this).text("Show Instructions");
        }
    });

    // count selected skills
    $("input[name='skills[]']").change(function () {
        var count = $("input[name='skills[]']:checked").length;
        $("#skillCount").text(count + " selected");
        $("#skillCount").fadeOut(100).fadeIn(300);
    });

    // character counter for the textarea
    $("#reason").keyup(function () {
        var len = $(this).val().length;
        $("#charCount").text(len + " / 500");
    });

    // remove the error of a field when the user changes it
    $("input, select, textarea").change(function () {
        var id = $(this).attr("id");
        $(this).removeClass("is-invalid");
        $("#" + id + "Error").fadeOut();
    });

    // clear errors on reset
    $("#btnReset").click(function () {
        $(".error").hide();
        $(".is-invalid").removeClass("is-invalid");
        $("#skillCount").text("0 selected");
        $("#charCount").text("0 / 500");
    });


    // ---------- Form Validation ----------

    function showError(id, message) {
        $("#" + id).addClass("is-invalid");
        $("#" + id + "Error").text(message).fadeIn();
    }

    $("#appForm").submit(function () {
        var valid = true;
        $(".error").hide();
        $(".is-invalid").removeClass("is-invalid");

        // name - only letters and spaces
        var name = $("#name").val().trim();
        if (name == "") {
            showError("name", "Please enter your name");
            valid = false;
        } else if (!/^[a-zA-Z ]+$/.test(name)) {
            showError("name", "Name should contain only letters");
            valid = false;
        }

        // USN - 10 characters
        var usn = $("#usn").val().trim();
        if (usn == "") {
            showError("usn", "Please enter your USN");
            valid = false;
        } else if (usn.length != 10) {
            showError("usn", "USN should be 10 characters");
            valid = false;
        }

        // email
        var email = $("#email").val().trim();
        var emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
        if (email == "") {
            showError("email", "Please enter your email");
            valid = false;
        } else if (!emailPattern.test(email)) {
            showError("email", "Please enter a valid email");
            valid = false;
        }

        // phone - 10 digits
        var phone = $("#phone").val().trim();
        if (phone == "") {
            showError("phone", "Please enter your phone number");
            valid = false;
        } else if (phone.length != 10 || isNaN(phone)) {
            showError("phone", "Phone number should have 10 digits");
            valid = false;
        }

        if ($("#dob").val() == "") {
            showError("dob", "Please select your date of birth");
            valid = false;
        }

        if ($("input[name='gender']:checked").length == 0) {
            showError("gender", "Please select your gender");
            valid = false;
        }

        if ($("#college").val().trim() == "") {
            showError("college", "Please enter your college name");
            valid = false;
        }

        if ($("#branch").val() == "") {
            showError("branch", "Please select your branch");
            valid = false;
        }

        if ($("#semester").val() == "") {
            showError("semester", "Please select your semester");
            valid = false;
        }

        // cgpa between 0 and 10
        var cgpa = $("#cgpa").val();
        if (cgpa == "") {
            showError("cgpa", "Please enter your CGPA");
            valid = false;
        } else if (cgpa < 0 || cgpa > 10) {
            showError("cgpa", "CGPA should be between 0 and 10");
            valid = false;
        }

        if ($("#domain").val() == "") {
            showError("domain", "Please select a domain");
            valid = false;
        }

        if ($("input[name='mode']:checked").length == 0) {
            showError("mode", "Please select the mode of internship");
            valid = false;
        }

        if ($("#duration").val() == "") {
            showError("duration", "Please select the duration");
            valid = false;
        }

        if ($("#start_date").val() == "") {
            showError("start_date", "Please select a start date");
            valid = false;
        }

        // at least 2 skills
        if ($("input[name='skills[]']:checked").length < 2) {
            showError("skills", "Please select at least 2 skills");
            valid = false;
        }

        // photo - jpg / png, max 1 MB
        var photo = $("#photo").val();
        if (photo == "") {
            showError("photo", "Please upload your photo");
            valid = false;
        } else {
            var ext = photo.split(".").pop().toLowerCase();
            if (ext != "jpg" && ext != "jpeg" && ext != "png") {
                showError("photo", "Photo should be JPG or PNG");
                valid = false;
            } else if ($("#photo")[0].files[0].size > 1024 * 1024) {
                showError("photo", "Photo should be less than 1 MB");
                valid = false;
            }
        }

        // resume - pdf / doc / docx, max 2 MB
        var resume = $("#resume").val();
        if (resume == "") {
            showError("resume", "Please upload your resume");
            valid = false;
        } else {
            var ext2 = resume.split(".").pop().toLowerCase();
            if (ext2 != "pdf" && ext2 != "doc" && ext2 != "docx") {
                showError("resume", "Resume should be PDF or DOC");
                valid = false;
            } else if ($("#resume")[0].files[0].size > 2 * 1024 * 1024) {
                showError("resume", "Resume should be less than 2 MB");
                valid = false;
            }
        }

        if ($("#reason").val().trim().length < 30) {
            showError("reason", "Please write at least 30 characters");
            valid = false;
        }

        if (!$("#agree").is(":checked")) {
            showError("agree", "Please accept the declaration");
            valid = false;
        }

        // scroll up to the first error
        if (valid == false) {
            var first = $(".error:visible").first();
            $("html, body").animate({ scrollTop: first.offset().top - 150 }, 600);
        }

        return valid;
    });
});
