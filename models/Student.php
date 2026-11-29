<?php
class Student
{
    public $name;
    public $address;
    public $phone;
    public $email;

    function __construct($name, $address, $phone, $email)
    {
        $this->name= $name;
        $this->address= $address;
        $this->phone= $phone;
        $this->email= $email;
    }

   function save(){
     global $db;
     $stmt = $db->query("insert into students(name, address, phone, email)
     values('$this->name', '$this->address', '$this->phone', '$this->email');
    ");
    return $stmt;
   }

   static function all()
    {
        global $db;
        $stmt = $db->query("select * from students");
        $students = $stmt->fetch_all(MYSQLI_ASSOC);
        return $students;
    }

    static function delete($id){
         global $db;
         $del= $db->query("delete from students where id=  $id");
         return $del;
    }

    static function find($id){
        global $db;
        $student= $db->query("SELECT * from students where id= $id");
        return $student->fetch_object();
    }
    function update($id){
        global $db;
        $student= $db->query("update students set 
        name='$this->name', 
        address='$this->address',
        phone='$this->phone',
        email= '$this->email'
        where id=$id
        ");
       return  $student;
    }
}
