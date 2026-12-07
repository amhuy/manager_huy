<?php
const _HUY=TRUE;
const _MODULES='dashboard';
const _ACTION='index';
//khai bao database
const _HOST='localhost';
const _DB='manager_huy';
const _USER='root';
const _PASS='';
const _DRIVER='mysql';

//debug
const _DEBUG=true;

define('_HOST_URL','http://'.$_SERVER['HTTP_HOST'].'/manager_huy');
define('_HOST_URL_TEMPLATES',_HOST_URL.'/manager_course/templates');

//duong dan path
define('_URL',__dir__);
define('_PATH_URL_TEMPLATES',_URL.'/templates');
