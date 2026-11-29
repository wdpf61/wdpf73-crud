<?php 
include_once "../config/db_config.php";
include_once "../models/Guardian.php";
include_once "../models/Student.php";


   if(isset($_GET["editId"])){
     $id= $_GET["editId"];
     $guardian= Guardian::find($id);


   }




  if(isset($_POST["btn_submit"])){
     $id=$_POST["id"];
     $name=$_POST["name"];
     $student_id=$_POST["student_id"];
     $relationship=$_POST["relationship"];
     $email=$_POST["email"];
     $phone=$_POST["phone"];
     $address=$_POST["address"];
     $abc = new Guardian($student_id, $name,  $relationship,  $phone,$email,  $address);
     $result=  $abc->update($id);

     if($result){
        header("location:index.php");
     }
    // print_r($_POST);
  }

?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Create Guardian</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Edit Guardian</h1>
                <form action="" method="post">
                    <div>
                        <label class="form-label" for="name">Name</label>
                        <input class="form-control" type="text" name="name" value="<?php echo  $guardian->name ?>">
                        <input hidden  type="text" name="id" value="<?php echo  $guardian->id ?>">
                    </div>
                    <div>
                        <label class="form-label" for="name">Student</label>
                         <select  class="form-select" name="student_id" id="" >
                           <?php 
                            $students= Student::all();
                            
                            foreach($students as $student){
                                $selected = ($guardian->student_id == $student["id"]) ? "selected" : "";

                              echo "<option $selected value='{$student["id"]}'>{$student["name"]}</option>";
                            }
                           ?>
                         </select>
                    </div>
                   
                    <div>
                        <label class="form-label" for="relationship">Relationship</label>
                        <input class="form-control" type="text" name="relationship" value="<?php echo  $guardian->relationship ?>">
                    </div>
                    <div>
                        <label class="form-label" for="phone">Phone</label>
                        <input class="form-control" type="text" name="phone" value="<?php echo  $guardian->phone ?>">
                    </div>
                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" type="text" name="email" value="<?php echo  $guardian->email ?>">
                    </div>
                     <div>
                        <label class="form-label" for="address">Address</label>
                        <input class="form-control" type="text" name="address" value="<?php echo  $guardian->address ?>">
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