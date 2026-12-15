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
    protected $type;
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

/* $dog=new Animal;
$dog->type="狗";
echo $dog->type;
$dog->setName("小傑");
echo $dog->getName();
$dog->bark("汪"); */


class Dog extends Animal{
    protected $name="小莉";
    protected $type="狗";
    protected $age=5;
    protected $color;
    protected $result="";

    function getType(){
        return $this->type;
    }
    function getName(){
            $this->result .= $this->name;

        return $this;
    }

    function run(){
        $this->result .= "跑了起來";
      return    $this;
    }

    function bark($bark="汪"){
        $this->result .= $bark . $bark . $bark;
        return $this;
    }

    function emotion($emo="顯得開心"){
        $this->result .= $emo;
        return  $this;
    }

    function output(){

        return $this->result;

    }

}

$dog=new Dog;
/* echo $dog->getType(); */
echo $dog->getName()
         ->emotion()
         ->bark()
         ->run()
         ->output();



?>
</body>
</html>