<?php
session_start();
//the isset function to check username is already loged in and stored on the session
if(!isset($_SESSION['user_id'])){
header('location:../index.php');    
}

require_once 'dbcon.php';


 date_default_timezone_set('Asia/Manila');
 

    if(isset($_POST['submit'])){
        $vtitle=$_POST['vtitle'];
        $files=$_FILES['image'];
               // echo "<pre>";
                //  print_r($files);
                $files=$_FILES['image']['name'];
                 move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$files);
                    $query ="INSERT INTO `videopanel`(`id`, `vname`, `vtitle`) VALUES  
                    ('','$files','$vtitle')";
                    mysqli_query($con,$query);
                    echo"<script>alert('VideoUpload Successefuly');</script>";                   

}       
      /*  if($_FILES["video"]["error"] === 4){
                    echo "<script>alert('Video can't exists');</script>";
        }
        else
        {
                $fileName = $_FILES["video"]["name"];
                $fileSize = $_FILES["video"]["size"];
                $tmpName = $_FILES["video"]["tmp_name"];
                $validImageExtension = ['mp4','mkv','png'];
                $imageExtension = explode('.',$fileName);
                $imageExtension = strtolower(end($imageExtension));
                if(!in_array($imageExtension,$validImageExtension)){
                
                    echo "<script>alert('Invalid Video Extension');</script>"     ;
                }
                else if($fileSize > 1000000000000000000000000000000){
                    echo 
                    "<script>alert('Video Size Is to LARGER');</script>"
                    ;
                }
                else{
                    $newImageName = uniqid();
                    $newImageName .= '.' .$imageExtension;
                    move_uploaded_file($tmpName, 'uploads/'. $newImageName);
                    $query ="INSERT INTO `videopanel`(`id`, `vname`, `vtitle`) VALUES  
                    ('','$fileName','$vtitle')";
                    
                }
        }
      */          //   }

?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Fitness hub System Admin</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="../css/bootstrap.min.css" />
<link rel="stylesheet" href="../css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="../css/fullcalendar.css" />
<link rel="stylesheet" href="../css/matrix-style.css" />
<link rel="stylesheet" href="../css/matrix-media.css" />
<link href="../font-awesome/css/fontawesome.css" rel="stylesheet" />
<link href="../font-awesome/css/all.css" rel="stylesheet" />
<link rel="stylesheet" href="../css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
<style>
body {
    font-family: Arial, sans-serif;
}
.video_title{
    display: flex;
    padding: 10px 10px;
    margin: 10px auto;
    font-family:sans-serif;
    font-size: 10rem;
}
.container {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    text-align: center;
}

input[type="text"], input[type="file"], textarea, button {
    display: block;
    margin: 10px auto;
    width: 100%;
    padding: 10px;
    box-sizing: border-box;
}

button {
    background-color: #007bff;
    color: #fff;
    border: none;
    cursor: pointer;
}

button:hover {
    background-color: #0056b3;
}

button:disabled {
    background-color: #ccc;
    cursor: not-allowed;
}
.video-panel {
    width: 80%;
    margin: 0 auto;
    padding: 20px;
    border: 1px solid #ccc;
}

#video-list {
    margin-top: 20px;
}

.video-item {
    margin-bottom: 10px;
}

.video-item video {
    width: 100%;
}

</style>
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="dashboard.html">Fitness hub Gym Admin</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<?php include 'includes/topheader.php'?>
<!--close-top-Header-menu-->
<!--start-top-serch-->
<!-- <div id="search">
  <input type="hidden" placeholder="Search here..."/>
  <button type="submit" class="tip-bottom" title="Search"><i class="icon-search icon-white"></i></button>
</div> -->
<!--close-top-serch-->

<!--sidebar-menu-->
<?php $page='member-status'; include 'includes/sidebar.php'?>
<!--sidebar-menu-->
    <div class="container">
        <h1>Video Upload</h1>
         <form method="POST" enctype="multipart/form-data" autocomplete="off" action="">
          
            <input type="text" name="vtitle" id="name" placeholder="Enter User_ID..." required>
            <input type="file" name="image" id="image" accept=".jpg,.png,.jpeg" value=""/>
          

            <button type="submit" name="submit">Upload</button>

        </form>
    </div>

    
    </script>

<!--end-main-container-part-->

<!--Footer-part-->

<style>
#footer {
  color: white;
}
</style>
<!--end-Footer-part-->

<script src="../js/excanvas.min.js"></script> 
<script src="../js/jquery.min.js"></script> 
<script src="../js/jquery.ui.custom.js"></script> 
<script src="../js/bootstrap.min.js"></script> 
<script src="../js/jquery.flot.min.js"></script> 
<script src="../js/jquery.flot.resize.min.js"></script> 
<script src="../js/jquery.peity.min.js"></script> 
<script src="../js/fullcalendar.min.js"></script> 
<script src="../js/matrix.js"></script> 
<script src="../js/matrix.dashboard.js"></script> 
<script src="../js/jquery.gritter.min.js"></script> 
<script src="../js/matrix.interface.js"></script> 
<script src="../js/matrix.chat.js"></script> 
<script src="../js/jquery.validate.js"></script> 
<script src="../js/matrix.form_validation.js"></script> 
<script src="../js/jquery.wizard.js"></script> 
<script src="../js/jquery.uniform.js"></script> 
<script src="../js/select2.min.js"></script> 
<script src="../js/matrix.popover.js"></script> 
<script src="../js/jquery.dataTables.min.js"></script> 
<script src="../js/matrix.tables.js"></script> 


<script type="text/javascript">
  // This function is called from the pop-up menus to transfer to
  // a different page. Ignore if the value returned is a null string:
  function goPage (newURL) {

      // if url is empty, skip the menu dividers and reset the menu selection to default
      if (newURL != "") {
      
          // if url is "-", it is this page -- reset the menu:
          if (newURL == "-" ) {
              resetMenu();            
          } 
          // else, send page to designated URL            
          else {  
            document.location.href = newURL;
          }
      }
  }


</script>

</body>
</html>
