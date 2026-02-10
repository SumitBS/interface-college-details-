<?php

interface faculty_details
{
 public function displayfaculty();

}

class college
{
    public $college_name;
    public $college_address;

    function __construct($n,$a)
    {
        $this->college_name=$n;
        $this->college_address=$a;
    }
}

    class department extends college
    {
      public $deptname;

       public function __construct($n,$a,$d) {
        parent:: __construct(  $n,$a);
         $this->deptname=$d;
      }
    }

class faculty extends department implements faculty_details
{
  public $faculty_name;
  public $faculty_subject;

  function __construct($n, $a, $d, $fn, $fs)
  {
     parent::__construct($n, $a, $d);
     $this->faculty_name=$fn;
     $this->faculty_subject=$fs;
  }

  public function displayfaculty()
  {
    echo"College name : {$this->college_name}<br>";
    echo"College address : {$this->college_address}<br>";
    echo"College department : {$this->deptname}<br>";
    echo"College faculty name : {$this->faculty_name}<br>";
    echo"College faculty subject : {$this->faculty_subject}<br>";
  }
}

$faculty = new faculty(
    "abc",
    "sun",
    "Computer Sciencee",
    "akjdg lhduhf",
    "php"
);
$faculty->displayfaculty();
?>