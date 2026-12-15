<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>物件導向</title>
</head>
<body>
<?php
//宣告類別
class Animal{
    protected $name;
    public $type;
    protected $age;
    protected $color;


    function run(){
         echo $this->name . "跑了起來";
    }

    function bark($bark){
        echo $bark . $bark . $bark;
    }

    private function emotion(){
        echo $this->name . "顯得開心";
    }

    function setName($name){
        $this->name=$name;
    }
    function getName(){

        return $this->name;
    }
}

$dog=new Animal;
$dog->type="狗";
echo $dog->type;
$dog->setName("小傑");
echo $dog->getName();

?>
</body>
</html>