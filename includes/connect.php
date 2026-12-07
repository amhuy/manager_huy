<?php
if(!defined('_HUY')){
    die('truy cap khong hop le');
}

try{
    if(class_exists('PDO')){
        $conn=new PDO(_DRIVER.':host='._HOST.';dbname='._DB,_USER,_PASS);
    }else{
        echo 'chua khoi tao pdo';
    }
}catch(Exception $e){
    echo "loi ket noi".$e->getMessage();
}