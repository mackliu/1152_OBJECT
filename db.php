<?php 


class DB{
    protected $dsn="mysql:host=localhost;charset=utf8;dbname=money";
    protected $user='root';
    protected $password='';
    protected $pdo;
    protected $table;

    function __construct($table)
    {
        $this->table=$table;
        $this->pdo=new PDO($this->dsn,$this->user,$this->password);
    }
    function all(...$arg){

        $sql="SELECT * FROM $this->table ";
        if(isset($arg[0])){
            if(is_array($arg[0])){
                foreach($arg[0] as $key => $value){
                       $tmp[]="`$key`='$value'";
                }
                $sql .= " WHERE " . join(" AND ",$tmp);

            }else{
                //假設where 不是陣列,那就必然是字串
                $sql .= $arg[0];
            }
        }
        
        if(isset($arg[1])){
            $sql .= $arg[1];
        }
     //echo $sql;
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }


    //從指定的單一資料表中,依條件組合SQL語法字串,撈取單筆資料
function find(...$arg){
    $sql="SELECT * FROM $this->table ";
    if(isset($arg[0])){
        if(is_array($arg[0])){
            foreach($arg[0] as $key => $value){
                   $tmp[]="`$key`='$value'";
            }
            $sql .= " WHERE " . join(" AND ",$tmp);
    
        }else{
            //假設where 不是陣列,那就必然是字串
            $sql .= " WHERE `id`='$arg[0]'";
        }
    }
        
    if(isset($arg[1])){
        $sql .= $arg[1];
    }

    //echo $sql;
   return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
}

//從指定的單一資料表中,依條件組合SQL語法字串,更新單筆資料
//從指定的單一資料表中,依條件組合SQL語法字串,更新多筆資料
function update(...$arg){
    $sql="UPDATE $this->table SET ";
    if(is_array($arg[0])){
        $id=$arg[0]['id'];
        unset($arg[0]['id']);
        foreach($arg[0] as $key => $value){
            $tmp[]="`$key` = '$value'";
        }
        $sql .= join(", ",$tmp);
    }

    $sql .= " WHERE `id`='$id'";
    //echo $sql;

    return $this->pdo->exec($sql);
}

//從指定的單一資料表中,依條件組合SQL語法字串,刪除單筆資料
//從指定的單一資料表中,依條件組合SQL語法字串,刪除多筆資料
function del(...$arg){
    $sql="DELETE FROM $this->table ";
    if(isset($arg[0])){
        if(is_array($arg[0])){
            foreach($arg[0] as $key => $value){
                   $tmp[]="`$key`='$value'";
            }
            $sql .= " WHERE " . join(" AND ",$tmp);
    
        }else{
            //假設where 不是陣列,那就必然是字串
            $sql .= " WHERE `id`='$arg[0]'";
        }
    }
    //echo $sql;
   return $this->pdo->exec($sql);
}


//向指定的單一資料表，新增資料
function insert($array){

    $sql="INSERT INTO $this->table ";
    $cols=array_keys($array);
    $sql.="(`".join("`, `",$cols)."`)";
    $sql.=" VALUES('".join("', '",$array)."') ";
    //echo $sql;
    return $this->pdo->exec($sql);
}


//從指定的單一資料表中,依SQL語法字串進行資料表存取
function q($sql){
    global $pdo;

    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

}

function dd($array){
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}


$Store=new DB("stories");

//dd($Store->all());
//$Store->insert(['name'=>"王品"]);
//$Store->update(['id'=>21,'name'=>"王品牛排館"]);
//$Store->del(21);
?>