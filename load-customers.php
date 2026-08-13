<?php
include_once "connect.php";
?>
<!DOCTYPE html>
<html>
	<head>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
		<!-- Latest compiled and minified CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Latest compiled JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	</head>
	<body>
		<header align="center">
			<h2>Manage Profile</h2>
			<p>Submitted by:Estrella, Ella R. </p>
      <p>Submitted by: Micua, Sandy M. </p>
		</header>
		<div class="container" >
				
    <div id="list-customers"></div>

		</div>


<script type="text/javascript">
  $(document).ready(function(){
              $.ajax({
                  type:"POST", 
                  url: "fetch-customers.php",   
                  data:{},
                  cache:false,
                  success:function(data) {
                    $("#list-customers").html(data);
                  }
                });

  });
        // when the SAVE CHANGES button is clicked
        $('#profile-form').on("submit", function(event){
          event.preventDefault();

          var profile_form = $("#profile-form").serialize(); 
          //alert(profile_form);
        $.ajax({
          url:'saving-profile.php',
          type:'POST',
          data: profile_form,
          success: function(response){ 
            alert(response);
              $.ajax({
                  type:"POST", 
                  url: "fetch-profile.php",   
                  data:{},
                  cache:false,
                  success:function(data) {
                    $("#list-profile").html(data);
                  }
                });
              var cur_btn = $("#b-save").val();
              if (cur_btn == "Save") {
                $("#profile-form")[0].reset();
              }
          }
        });
        
      });


</script>
	</body>
</html>




