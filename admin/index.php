

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Selamat Datang Di Aplikasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="rocklinux" >

    <!-- Le styles -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/template.css" rel="stylesheet">
    <link href="js/google-code-prettify/prettify.css" rel="stylesheet">

 <script type="text/javascript" >
function validasi(form){

  if (form.user.value == ""){

    alert("Anda belum mengisikan Username.    ");

    form.user.focus();

    return (false);

  }

  if (form.password.value == ""){

    alert("Anda belum mengisikan Password.    ");

    form.password.focus();

    return (false);

  }

  return (true);

}

</script>
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/ico/apple-touch-icon-144-.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/ico/apple-touch-icon-114-precomposed.png">
      <link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/ico/apple-touch-icon-72-precomposed.png">
                    <link rel="apple-touch-icon-precomposed" href="assets/ico/apple-touch-icon-57-precomposed.png">
                                   <link rel="shortcut icon" href="assets/ico/.png">

  </head>

  <body>

    <!-- Navbar
    ================================================== -->
<div class="bs-docs-social">
  <br></br>
   

 <h2>Selamat Datang Di Menu Admin</h2>
  	
    </ul>
  
</div>

<div class="container">
 
  <div class="bungkuslogin">
			    <div class='navbar'>
    <div class='navbar-inner'>
    
    <ul class='nav'>
    <li class='active' style="valign:center;"><a href='#'>Silahkan Login</a></li>

    </ul>
    </div>
    </div>
     <form class="form-inline" name="login" action="cek_login.php" method="POST" onSubmit="return validasi(this)">
    <tr>
   
    <td><center><input type="text" name="user" id="user"  class="input-small" placeholder="User Name" style="width:200px;margin-bottom:9px;"></center></td></tr>
    <tr>
    <td><center><input type="password" name="password" id="password" class="input-small" placeholder="Password" style="width:200px;margin-bottom:9px;"></center></td></tr>
  
    <td><center><button type="submit" class="btn btn-large">Login</button></center></td>
    </tr>
    </form>
  </div>
</div>



    <!-- Footer
    ================================================== -->
<footer class="footer">
      <div class="container">
        <p>© 2017 Diagnosa Alergi Anak . Copyright by Fitri Ramadhani. All rights reserved.</a>.</p>
        
         
        </ul>
      </div>
    </footer>


    <!-- Le javascript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script type="text/javascript" src="http://platform.twitter.com/widgets.js"></script>
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap-transition.js"></script>
    <script src="assets/js/bootstrap-alert.js"></script>
    <script src="assets/js/bootstrap-modal.js"></script>
    <script src="assets/js/bootstrap-dropdown.js"></script>
    <script src="assets/js/bootstrap-scrollspy.js"></script>
    <script src="assets/js/bootstrap-tab.js"></script>
    <script src="assets/js/bootstrap-tooltip.js"></script>
    <script src="assets/js/bootstrap-popover.js"></script>
    <script src="assets/js/bootstrap-button.js"></script>
    <script src="assets/js/bootstrap-collapse.js"></script>
    <script src="assets/js/bootstrap-carousel.js"></script>
    <script src="assets/js/bootstrap-typeahead.js"></script>
    <script src="assets/js/bootstrap-affix.js"></script>

    <script src="assets/js/holder/holder.js"></script>
    <script src="assets/js/google-code-prettify/prettify.js"></script>

    <script src="assets/js/application.js"></script>



  </body>
</html>