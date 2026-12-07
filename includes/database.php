<?php
if(!defined('_HUY')){
    die('truy cap khong hop le');
}
//truy van tat ca du lieu
function getAll($sql){
    global $conn;
    $stm=$conn->query($sql);
    $result=$stm->fetchAll(pdo::FETCH_ASSOC);
    return $result;

}

//truy van 1 dong du lieu
function getOne($sql){
    global $conn;
    $stm=$conn->query($sql);
    $result=$stm->fetch(pdo::FETCH_ASSOC);
    return $result;

}
 

//inser du lieu

function insert($table,$data){
    global $conn;
    $keys=array_keys($data);
    $cot=implode(',',$keys);
    $tdl=':'.implode(',:',$keys);

    $sql="insert into ".$table.'('.$cot.')'." values".'('. $tdl.')'; 
    $stm=$conn->prepare($sql);
    $rel=$stm->execute($data);
    return $rel;
}

//update du lieu
function update($table,$data,$where=''){
    global $conn;
    //sql: update group set id=:id,name=:name where 
    $update='';
    foreach($data as $keys=>$values){
        $update.=$keys.'=:'.$keys.',';
    }
    $update=trim($update,',');
    if(!empty($where)){
         $sql="update ".$table.' set  '.$update. 'where '. $where;
    }else{
         $sql="update ".$table.' set  '.$update;
    }
   $stm=$conn->prepare($sql);
   return $stm->execute($data);
}