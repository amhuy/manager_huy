<?php
date_default_timezone_set('asia/Ho_Chi_Minh');
session_start();
ob_start();
require_once 'config.php';
require_once 'modules/auth/login.php';
require_once './includes/connect.php';
require_once './includes/database.php';
$data=array(
    'id'=>'1',
    'name'=>'huy 111111'
);
update('groups',$data);

$module=_MODULES;
$action=_ACTION;

if(!empty($_GET['module'])){
    $module=$_GET['module'];
}
if(!empty($_GET['action'])){
    $module=$_GET['action'];
}

$path='modules/'.$module.'/'.$action.'.php';

if(!empty($path)){
if(file_exists($path)){    
require_once $path;
}else{
    require_once './modules/errors/404.php';
}
}else{
   require_once './modules/errors/500.php';
}

