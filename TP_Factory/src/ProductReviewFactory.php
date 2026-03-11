<?php
namespace src;

class ProductReviewFactory extends ArticleFactory {
    public function createArticle(): Article {
        return new ProductReview();
    }
}
?>
