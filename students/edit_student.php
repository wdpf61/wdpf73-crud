<?php 
include_once "../config/db_config.php";
include_once "../models/Student.php";

    if(isset($_GET["editId"])){
      $id= $_GET["editId"];
      $student= Student::find($id);
    //   print_r($student);
    }
  if(isset($_POST["btn_submit"])){
     $id=$_POST["id"];
     $name=$_POST["name"];
     $email=$_POST["email"];
     $phone=$_POST["phone"];
     $address=$_POST["address"];
     $student = new Student($name, $address, $phone, $email);
     $result=  $student->update($id);
     if($result){
        header("location:index.php");
     }
  }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Edit Student</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                 <h1>Edit Student</h1>
                <form action="" method="post">
                    <div>
                        <label class="form-label" for="name">Name</label>
                        <input class="form-control" type="text" name="name" value="<?php echo $student->name?>">
                         <input type="text" hidden name="id" value="<?php echo $student->id?>">
                    </div>
                    <div>
                        <label class="form-label" for="address">Address</label>
                        <input class="form-control" type="text" name="address" value="<?php echo $student->address?>">
                    </div>
                    <div>
                        <label class="form-label" for="phone">Phone</label>
                        <input class="form-control" type="text" name="phone" value="<?php echo $student->phone?>">
                    </div>
                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" type="text" name="email" value="<?php echo $student->email?>">
                    </div>
                    <div class="mt-3">
                        <input class="btn btn-primary" type="submit" name="btn_submit">
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>

</html>