// script.js - jQuery animations for my website

$(document).ready(function () {

    // fade in the main content when any page opens
    $("main").hide().fadeIn(1000);

    // home page: slide down my name and tagline
    $("#hero h1").hide().slideDown(800);
    $("#hero h3").hide().delay(500).fadeIn(1000);

    // skills page: show the skills one after another
    $(".skill").hide();
    $(".skill").each(function (i) {
        $(this).delay(i * 100).fadeIn(400);
    });

    // projects page: show / hide the details of a project
    $(".more-btn").click(function () {
        $(this).next(".details").slideToggle(400);
        if ($(this).text() == "Show more") {
            $(this).text("Show less");
        } else {
            $(this).text("Show more");
        }
    });

    // projects page: filter buttons
    $("#allBtn").click(function () {
        $(".project").fadeIn(500);
    });
    $("#aiBtn").click(function () {
        $(".project").hide();
        $(".ai").fadeIn(500);
    });
    $("#webBtn").click(function () {
        $(".project").hide();
        $(".web").fadeIn(500);
    });
    $("#mobileBtn").click(function () {
        $(".project").hide();
        $(".mobile").fadeIn(500);
    });
    $("#otherBtn").click(function () {
        $(".project").hide();
        $(".other").fadeIn(500);
    });

    // activities page: click a heading to open or close its list
    $(".toggle-body").hide();
    $(".toggle-body").first().show();
    $(".toggle-head").click(function () {
        $(this).next(".toggle-body").slideToggle(400);
    });

    // trophy box grows a little when the mouse is on it
    $(".trophy").hover(
        function () { $(this).animate({ paddingLeft: "35px" }, 300); },
        function () { $(this).animate({ paddingLeft: "20px" }, 300); }
    );

    // activities page: open a certificate in the big viewer
    $(".cert").click(function () {
        var src = $(this).find("img").attr("src");
        var text = $(this).find("figcaption").text();
        $("#bigImg").attr("src", src);
        $("#bigCaption").text(text);
        $("#viewer").fadeIn(400);
    });
    $("#viewer").click(function () {
        $(this).fadeOut(400);
    });

    // back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $("#topBtn").fadeIn();
        } else {
            $("#topBtn").fadeOut();
        }
    });
    $("#topBtn").click(function () {
        $("html, body").animate({ scrollTop: 0 }, 600);
    });

    // contact page: check the form before sending
    $("#contactForm").submit(function () {
        var ok = true;
        $(".error").text("");

        if ($("#name").val() == "") {
            $("#nameError").text("Please enter your name");
            ok = false;
        }
        if ($("#email").val().indexOf("@") == -1) {
            $("#emailError").text("Please enter a valid email");
            ok = false;
        }
        if ($("#message").val() == "") {
            $("#messageError").text("Please write a message");
            ok = false;
        }

        if (ok == false) {
            // shake the form left and right
            $("#contactForm").css("position", "relative")
                .animate({ left: "-10px" }, 80)
                .animate({ left: "10px" }, 80)
                .animate({ left: "-10px" }, 80)
                .animate({ left: "0px" }, 80);
        }
        return ok;
    });
});

// biodata page: work out my age from my date of birth (plain JavaScript)
function showAge() {
    var dob = new Date("2006-04-17");
    var today = new Date();
    var age = today.getFullYear() - dob.getFullYear();
    if (today.getMonth() < dob.getMonth() ||
        (today.getMonth() == dob.getMonth() && today.getDate() < dob.getDate())) {
        age = age - 1;
    }
    document.getElementById("age").innerHTML = age + " years";
}
