<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

echo "Legacy Java activity repair is not required in the PHP MVC application.\n";
echo "PHP activity operations are implemented in php/app/Models/ActivityModel.php.\n";
