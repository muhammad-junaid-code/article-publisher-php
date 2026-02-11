<?php
// No output, whitespace, or HTML before this point
if (!isset($_SESSION)) {
    session_start();
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Article</title>
    <link rel="stylesheet" href="/Article/css/Index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/Article/css/Login.js"></script>
</head>
<body>
<!-- Header -->
<?php 
require("Header.php")
?>

<!-- Main Content -->
<main>
<?php
        $defaultPage = 'Home'; // Set default page here
        $page = isset($_GET['page']) ? $_GET['page'] : $defaultPage;

        switch ($page) {
            case 'login':
                if (!isset($_SESSION["Email"])) {
                    require("Login.php");
                } else {
                    session_destroy();
                    require("Home.php");
                }
                break;            
          case 'email_verification':
                require("Signup_Email_Verification.php");
                break; 
          case 'successful':
                require("popup/successfulpopup.php");
                break;
          case 'EnterEmail':
                require("forgotpassword/Enter_Email.php");
                break;
          case 'EnterCode':
                  require("forgotpassword/Enter_Code.php");
                  break;
          case 'EnterPassword':
                    require("forgotpassword/Enter_Password.php");
                    break;
          case 'Admin':
            if (!isset($_SESSION["Email"])) {
                require("Admin_Dashboard/Login.php");
            } else {
                session_destroy();
                require("Home.php");
            }
              break;
                    

           case 'about':
                require("Additional/AboutUs.php");
                break;
           case 'services':
               require("Additional/Services.php");
               break;
           case 'contact':
            require("Additional/Contactus.php");
            break;
           case 'privacy':
               require("Additional/Privacypolices.php");
               break;
           case 'Termofservices':
            require("Additional/Termofservicess.php");
            break;
           case 'Developer':
               require("Additional/Developer.php");
               break;
           case 'version':
            require("phpinfo.php");
            break;
    
            
              
          case 'allcandidates':
              require("Show_users.php");
              break;
          default:
              require("Home.php");
              break;
      }
        ?>
</main>

<!-- Footer -->
<?php require("Footer.php")?>

</body>
</html>
