<?php
require_once __DIR__ . '/vendor/autoload.php';

use src\Blog;
use src\Reader;

// Usage
$blog = new Blog();

$alice = new Reader("Alice");
$bob = new Reader("Bob");

$blog->attach($alice);
$blog->attach($bob);

$blog->publishArticle("Observer Pattern en PHP");
$blog->detach($alice);
$blog->publishArticle("Nouveautés en PHP 8");
?>