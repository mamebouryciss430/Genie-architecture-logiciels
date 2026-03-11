<?php

namespace src;

abstract class ArticleFactory {
    abstract public function createArticle(): Article;
}

?>