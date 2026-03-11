<?php

 namespace Builder;

 class Query {
    public $table_name;
    public $fields = [];
    public $condition;
    public $order;

    public function getSQLQueryString() {
        return 'SELECT '.$this->fields.' FROM '.$this->table_name.' '.$this->condition.' '.$this->order.PHP_EOL;
    }
 }