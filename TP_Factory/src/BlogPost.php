<?php
namespace src;
class BlogPost implements Article {
    private $content;
    public function assembleContent() {
        $this->content = "Contenu d'un article de blog.";
    }

    public function display() {
        echo $this->content . PHP_EOL;
    }
}
?>
