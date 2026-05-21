<?php

// HTTP Status

define('HTTP_OK',200);
define('HTTP_CREATED',201);
define('HTTP_BAD_REQUEST',400);
define('HTTP_UNAUTHORIZED',401);
define('HTTP_NOT_FOUND',404);
define('HTTP_VALIDATION',422);
define('HTTP_CONFLICT',409);
define('HTTP_SERVER_ERROR',500);

define('INTERNAL_SERVER_ERROR', "Something went wrong");
define('DATABASE_SERVER_ERROR', "Database Error");


// Messages
define('USER_CREATED', 'User created successfully');
define('ADDRESS_CREATED', 'Address created successfully');
define('VALIDATION_FAILED', 'Validation failed');
define('USER_NOT_FOUND', 'User not found');
define('USER_ID_NOT_FOUND', 'User id does not exist');
define('USER_ADDRESS_NOT_FOUND', 'User address not found');
define('EMAIL_EXISTS', 'Email already exists');
define('UPDATION_FAILED', "Update failed");
define('DELETED', "Deleted Successfully");
define('DELETION_FAILED',"Delete failed");