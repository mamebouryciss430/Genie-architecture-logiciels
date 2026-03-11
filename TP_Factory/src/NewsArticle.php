<?php
namespace src;

class NewsArticle implements Article {
    private $content;

    public function assembleContent(): void {
        $this->content = "Contenu d'un article de presse.";
    }

    public function display(): void {
        echo $this->content . PHP_EOL;
    }
}
?>
