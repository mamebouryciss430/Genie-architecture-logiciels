<?php
namespace Builder;

class Queries {
    private $builder;
    public function __construct(QueryBuilder $builder) {
        $this->builder = $builder;
    }

    public function getQuery() {
        return $this->builder->getQuery();
    }
    public function getBuilder() {
        $this->builder->creerQuery();
        return $this->builder;
    }
} 