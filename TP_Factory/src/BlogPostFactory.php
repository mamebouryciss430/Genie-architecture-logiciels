<?php
namespace src;

class BlogPostFactory extends ArticleFactory {
    public function createArticle(): Article {
        return new BlogPost();
    }
}
?>
