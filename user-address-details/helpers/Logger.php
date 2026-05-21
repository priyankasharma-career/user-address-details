<?php

class Logger{

    public static function log($message){

        file_put_contents('logs/app.log',
        date('Y-m-d H:i:s')." ".$message.PHP_EOL,FILE_APPEND);

    }
}