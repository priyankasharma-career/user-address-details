<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once 'helpers/Env.php';
Env::load(__DIR__.'/.env');

require_once 'helpers/Logger.php';
require_once 'config/constants.php';
require_once 'helpers/Response.php';

require_once 'middleware/AuthMiddleware.php';
AuthMiddleware::handle();

require_once 'config/database.php';
require_once 'helpers/ErrorHandler.php';
require_once 'models/User.php';
require_once 'models/Address.php';
require_once 'controllers/UserController.php';
require_once 'controllers/AddressController.php';
require_once 'helpers/Validator.php';



$db = (new Database())->connect();
$userController = new UserController($db);
$addressController = new AddressController($db);

include 'routes/api.php';