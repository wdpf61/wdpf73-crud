<?php
class Guardian
{
    public $student_id;
    public $name;
    public $relationship;
    public $phone;
    public $email;
    public $address;

    function __construct($student_id,$name,$relationship,$phone, $email, $address)
    {
        $this->student_id= $student_id;
        $this->name= $name;
        $this->relationship= $relationship;
        $this->phone= $phone;
        $this->email= $email;
        $this->address= $address;
    }

   function save(){
     global $db;
     $stmt = $db->query("insert into guardians(student_id,name, relationship,phone,email, address)
     values($this->student_id,'$this->name','$this->relationship',  '$this->phone', '$this->email', '$this->address');
    ");
    return $stmt;
   }

   static function all()
    {
        global $db;
        $stmt = $db->query("select guardians.*, students.name studentname from guardians
         join students on  guardians.student_id = students.id
        ");
        $data = $stmt->fetch_all(MYSQLI_ASSOC);
        $guaridans=[];
        foreach ($data as $guaridan) {
            array_push($guaridans, (object)$guaridan);
        }
        return $guaridans;
    }

    static function delete($id){
         global $db;
         $del= $db->query("delete from guardians where id=  $id");
         return $del;
    }

    static function find($id){
        global $db;
        $data= $db->query("SELECT * from guardians where id= $id");
        return $data->fetch_object();
    }
    function update($id){
        global $db;
        $data= $db->query("update guardians set 
        student_id= $this->student_id,
         name='$this->name',
         relationship='$this->relationship',  
         phone='$this->phone', 
         email='$this->email', 
         address='$this->address'
         where id=$id
        ");
       return  $data;
    }
}
