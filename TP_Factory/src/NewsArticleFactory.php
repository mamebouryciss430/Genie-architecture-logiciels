<?php
namespace src;

class NewsArticleFactory extends ArticleFactory {
    public function createArticle(): Article {
        return new NewsArticle();
    }
}
?>
