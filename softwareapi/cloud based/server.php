<?php

require 'config.php';
require __DIR__ . '/vendor/autoload.php';

use Absiddik\ZktCloud\ZKTCloud;

$zkcloud = new ZKTCloud(SERVER_ADDRESS);

// run server
$zkcloud->run();