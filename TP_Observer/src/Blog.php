<?php

namespace src;
// ConcreteSubject
class Blog implements Subject {
    private $observers = [];
    private $latestArticle;

    public function attach(Observer $observer) {
        $this->observers[] = $observer;
    }

    public function detach(Observer $observer) {
        if(($key = array_search($observer, $this->observers, true)) !== false) {
            unset($this->observers[$key]);
        }
    }

    public function notify() {
        foreach ($this->observers as $observer) {
            $observer->update($this->latestArticle);
        }
    }

    public function publishArticle($articleTitle) {
        $this->latestArticle = $articleTitle;
        $this->notify();
    }
}

?>