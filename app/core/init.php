<?php 
spl_autoload_register(function($className){
    require_once "../app/model/". ucfirst($className) . ".php";
});
require_once 'config.php';
require_once 'functions.php';
require_once 'Database.php';
require_once 'Model.php';
require_once 'Controller.php';
require_once 'App.php';