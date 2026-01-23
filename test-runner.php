<?php
require __DIR__ . '/vendor/autoload.php';

passthru('php vendor/bin/phpunit --testdox --colors=always', $exitCode);
exit($exitCode);
