$(document).ready(function () {
  $(".reveal").addClass("visible");

  // Subtle 3D tilt when hovering card edges
  const $card = $("#tiltCard");
  if ($card.length) {
    $card.on("mousemove", function (e) {
      if ($(e.target).is("input, select, textarea, button, label, span")) {
        $card.css("transform", "perspective(1200px) rotateX(0deg) rotateY(0deg)");
        return;
      }
      const r = this.getBoundingClientRect();
      const rx = ((e.clientY - r.top - r.height / 2) / (r.height / 2)) * -2;
      const ry = ((e.clientX - r.left - r.width / 2) / (r.width / 2)) * 2;
      $card.css("transform", "perspective(1200px) rotateX(" + rx.toFixed(2) + "deg) rotateY(" + ry.toFixed(2) + "deg)");
    });
    $card.on("mouseleave", function () {
      $card.css("transform", "perspective(1200px) rotateX(0deg) rotateY(0deg)");
    });
  }

  // Digits-only phone & CGPA sanitization
  $("#phone").on("input", function () {
    $(this).val($(this).val().replace(/\D/g, "").slice(0, 10));
  });
  $("#cgpa").on("input", function () {
    $(this).val($(this).val().replace(/[^0-9.]/g, ""));
  });
  $("#summary").on("input", function () {
    $("#charCount").text($(this).val().length + " / 300");
  });

  // Dynamic toggle for Experience details
  $('input[name="hasExp"]').on("change", function () {
    if ($(this).val() === "Experienced") {
      $("#expDetails").slideDown(200);
    } else {
      $("#expDetails").slideUp(180);
      $("#company").val("");
    }
  });

  // Live summary bar updates
  $("#role").on("change", function () {
    $("#previewRole").text($(this).val() || "No role selected");
  });
  $('input[name="skills[]"]').on("change", function () {
    $("#previewCount").text($('input[name="skills[]"]:checked').length);
    $("#err-skills").hide();
  });

  function setErr(id, msg) {
    $("#" + id).addClass("bad");
    $("#err-" + id).text(msg).slideDown(140);
  }
  function clearAll() {
    $(".bad").removeClass("bad");
    $(".err").text("").hide();
    $("#errBanner").text("").hide();
  }

  $("input, select, textarea").on("input change", function () {
    const id = $(this).attr("id");
    if (id) { $("#" + id).removeClass("bad"); $("#err-" + id).hide(); }
    if ($(this).attr("name") === "gender") $("#err-gender").hide();
    if (id === "declaration") $("#err-declaration").hide();
  });

  $("#resetBtn").on("click", function () {
    setTimeout(function () {
      clearAll();
      $("#expDetails").hide();
      $("#charCount").text("0 / 300");
      $("#previewRole").text("No role selected");
      $("#previewCount").text("0");
    }, 10);
  });

  // Full jQuery validation on submit
  $("#appForm").on("submit", function (e) {
    clearAll();
    let errs = 0;

    if ($.trim($("#fullName").val()).length < 3) { setErr("fullName", "Enter your full name."); errs++; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test($.trim($("#email").val()))) { setErr("email", "Enter a valid email address."); errs++; }
    if (!/^[6-9][0-9]{9}$/.test($.trim($("#phone").val()))) { setErr("phone", "Enter a valid 10-digit mobile number."); errs++; }
    if ($.trim($("#city").val()).length < 2) { setErr("city", "Enter your city."); errs++; }
    if (!$("#dob").val()) { setErr("dob", "Select your date of birth."); errs++; }
    if (!$('input[name="gender"]:checked').val()) { $("#err-gender").text("Select gender.").slideDown(140); errs++; }
    if ($.trim($("#college").val()).length < 3) { setErr("college", "Enter your college name."); errs++; }
    if ($.trim($("#degree").val()).length < 2) { setErr("degree", "Enter your degree & branch."); errs++; }
    if (!$("#gradYear").val()) { setErr("gradYear", "Select graduation year."); errs++; }

    const cgpaNum = parseFloat($("#cgpa").val());
    if (isNaN(cgpaNum) || cgpaNum < 0 || cgpaNum > 10) { setErr("cgpa", "Enter a valid CGPA between 0 and 10."); errs++; }

    if (!$("#role").val()) { setErr("role", "Choose a role to apply for."); errs++; }
    if ($('input[name="skills[]"]:checked').length === 0) { $("#err-skills").text("Select at least one skill.").slideDown(140); errs++; }
    if ($.trim($("#summary").val()).length < 10) { setErr("summary", "Write a short pitch (at least 10 characters)."); errs++; }
    if (!$("#declaration").is(":checked")) { $("#err-declaration").text("Confirm the declaration before submitting.").slideDown(140); errs++; }

    if (errs > 0) {
      e.preventDefault();
      $("#errBanner").text("Please fix the " + errs + " highlighted field(s) before submitting.").slideDown(180);
      $("html, body").animate({ scrollTop: $("#errBanner").offset().top - 20 }, 280);
    }
  });
});
