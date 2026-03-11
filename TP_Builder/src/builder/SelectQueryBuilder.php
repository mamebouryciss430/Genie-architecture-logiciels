<?php

namespace Builder;

class SelectQueryBuilder implements QueryBuilder {

    private $query;
    
    public function creerQuery()
    {
        $this->query = new Query();
    }
    public function setFields($fields)
    {   
        $this->query->fields = $fields ;
        return $this;
    }
    public function setTables($table_name)
    {
        $this->query->table_name = $table_name;
        return $this;
    }
    public function addField($field)
    {
           $this->query->fields .= ', '.$field;
        return $this;
    }
    public function setWhere($conditions)
    {
        $this->query->condition= 'WHERE '.$conditions;
        return $this;
    } 
   
    public function orderByField($field){
       
        $this->query->order= 'ORDER BY '.$field;
        return $this;
    }

    public function getQuery()
    {  
        return $this->query;
    }
}