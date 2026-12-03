#!/usr/bin/env php
<?php
use SwaggerGen\GenerateModels;
use SwaggerGen\GenerateRequests;

// Ensure packages such as sturents/swagger-php-model-generator are upto date when generating
$composer = file_exists(__DIR__.'/composer.phar') ? 'php '.escapeshellarg(__DIR__.'/composer.phar') : 'composer';
shell_exec("$composer update");
require __DIR__.'/vendor/autoload.php';

$namespace = "SturentsLib\\Api";
$dir = "src/";
$yaml = __DIR__.'/swagger/api.yml';
$uri = "/api";

shell_exec("find ./{$dir}/Models -type f -delete");
shell_exec("find ./{$dir}/Requests -type f -delete");

$generate_models = new GenerateModels($namespace);
$count = $generate_models->runFull($yaml, $dir);

echo "Generated $count files in $dir\n";

$generate_requests = new GenerateRequests($namespace);
$count = $generate_requests->runFull($yaml, $dir);

echo "Generated $count files in $dir\n";
