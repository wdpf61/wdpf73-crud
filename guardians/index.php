<?php
include_once "../config/db_config.php";
include_once "../models/Guardian.php";

// print_r(Guardian::all());

if(isset($_GET["delId"])){
   $id=$_GET["delId"]; 
   Guardian::delete($id);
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
                <div class="col-md-10"><h1>All Guardians</h1></div>
                <div class=" mt-3 col-md-2 float-md-end"><a class="btn  btn-primary" href="create.php">Create</a></div>
             </div>
             
            <table class="table table-striped">
               <thead>
                  <tr>
                     <th>Id</th>
                     <th>Name</th>
                     <th>Student</th>
                     <th>Relation</th>
                     <th>email</th>
                     <th>Phone</th>
                     <th>address</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                  $guardians = Guardian::all();
                  foreach ($guardians as $key=>$guardian) {
                     $key++;
                     echo "
                <tr>
                    <td>$key</td>
                    <td>$guardian->name</td>
                    <td>$guardian->studentname</td>
                    <td>$guardian->relationship</td>
                    <td>$guardian->email</td>
                    <td>$guardian->phone</td>
                    <td>$guardian->address</td>
                    
                    <td> 
                    <a class='btn btn-info' href='edit.php?editId=$guardian->id'>Edit</a>
                    |<a onclick=\"return confirm('are you sure')\" class='btn btn-danger' 
                     href='index.php?delId=$guardian->id'>Delete</a>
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