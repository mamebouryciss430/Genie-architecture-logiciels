<?php
namespace Builder;

interface QueryBuilder {

    public function creerQuery();

    public function setTables($table_name);

    public function setFields($fields);

    public function setWhere($condition);

    public function addField($field);

    public function orderByField($field);

    public function getQuery();


}