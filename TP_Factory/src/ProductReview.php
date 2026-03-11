<?php
namespace src;


class ProductReview implements Article {
    private $content;

    public function assembleContent(): void {
        $this->content = "Contenu d'une revue de produit.";
    }

    public function display(): void {
        echo $this->content . PHP_EOL;
    }
}
?>
