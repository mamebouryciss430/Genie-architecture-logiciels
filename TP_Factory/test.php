<?php

require_once __DIR__ . '/vendor/autoload.php';

use src\BlogPostFactory;
use src\ProductReviewFactory;
use src\NewsArticleFactory;

$blogPostFactory = new BlogPostFactory();
$blogPost = $blogPostFactory->createArticle();
$blogPost->assembleContent();
$blogPost->display();

$productReviewFactory = new ProductReviewFactory();
$productReview = $productReviewFactory->createArticle();
$productReview->assembleContent();
$productReview->display();

$newsArticleFactory = new NewsArticleFactory();
$newsArticle = $newsArticleFactory->createArticle();
$newsArticle->assembleContent();
$newsArticle->display();
?>