// /js/main.js

$(document).ready(function(){

  // Registration AJAX
  $("#registerForm").submit(function(e){
    e.preventDefault();
    $.ajax({
      url:"register.php",
      type:"POST",
      data: $(this).serialize(),
      dataType:"json",
      success:function(resp){
        if(resp.success){
          $("#regMsg").html(resp.success + " <a href='login.html'>Login Here</a>");
        } else {
          $("#regMsg").html(resp.error);
        }
      }
    });
  });

  // Login AJAX
  $("#loginForm").submit(function(e){
    e.preventDefault();
    $.ajax({
      url:"login.php",
      type:"POST",
      data: $(this).serialize(),
      dataType:"json",
      success:function(resp){
        if(resp.success){
          localStorage.setItem("token", resp.token);
          window.location = "profile.html";
        } else {
          $("#loginMsg").html(resp.error || resp.message);
        }
      }
    });
  });

  // Profile: Fetch details
  if(window.location.pathname.endsWith("profile.html")){
    let token = localStorage.getItem("token");
    if(token){
      $.ajax({
        url:"profile.php",
        type:"POST",
        data:{ token:token, fetch:1 },
        dataType:"json",
        success:function(data){
          if(data.error){
            $("#profileMsg").html(data.error);
          } else {
            $("#username").val(data.username);
            $("#phone").val(data.phone);
            $("#dob").val(data.dob);
            $("#email").val(data.email);
            $("#location").val(data.location);
          }
        }
      });
    }else{
      window.location = "login.html";
    }

    // Profile: Update details
    $("#profileForm").submit(function(e){
      e.preventDefault();
      let token = localStorage.getItem("token");
      $.ajax({
        url:"profile.php",
        type:"POST",
        data: $(this).serialize() + "&token=" + token,
        dataType:"json",
        success:function(resp){
          if(resp.success){
            $("#profileMsg").html(resp.success);
          } else {
            $("#profileMsg").html(resp.error);
          }
        }
      });
    });

    // Logout (remove localStorage & notify server)
    $("#logoutBtn").click(function(){
      let token = localStorage.getItem("token");
      $.ajax({
        url:"session.php",
        type:"POST",
        data:{logout:1,token:token},
        dataType:"json",
        success:function(resp){
          if(resp.success){
            localStorage.removeItem("token");
            window.location="login.html";
          } else {
            $("#profileMsg").html(resp.error);
          }
        }
      });
    });
  }

});
