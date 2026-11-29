<?php
include_once "../config/db_config.php";
include_once "../models/Student.php";

//  $students=$stmt->fetch_array();
//  $students=$stmt->fetch_assoc();
//  $students=$stmt->fetch_object();
//  $students=$stmt->fetch_row();
//  echo "<pre>";
//  print_r($students);
//  echo "</pre>";

if(isset($_GET["delId"])){
   $id=$_GET["delId"]; 
   Student::delete($id);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
   <title>Document</title>
</head>

<body>
   <div class="container">
      <div class="row">
         <div class="col-md-12">
             <div class="row">
                <div class="col-md-10"><h1>All Student</h1></div>
                <div class=" mt-3 col-md-2 float-md-end"><a class="btn  btn-primary" href="create_student.php">Create</a></div>
             </div>
             
            <table class="table table-striped">
               <thead>
                  <tr>
                     <th>Id</th>
                     <th>Name</th>
                     <th>Address</th>
                     <th>Phone</th>
                     <th>Email</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                  $students = Student::all();
                  foreach ($students as $key=>$student) {
                     $key++;
                     echo "
                <tr>
                    <td>$key</td>
                    <td>{$student["name"]}</td>
                    <td>{$student["address"]}</td>
                    <td>{$student["phone"]}</td>
                    <td>{$student["email"]}</td>
                    <td> 
                    <a class='btn btn-info' href='edit_student.php?editId={$student["id"]}'>Edit</a>
                    |<a onclick=\"return confirm('are you sure')\" class='btn btn-danger' 
                     href='index.php?delId={$student["id"]}'>Delete</a>
                    </td>
                 </tr>
              ";
                  }
                  ?>
               </tbody>
            </table>
         </div>
      </div>
   </div>


   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>