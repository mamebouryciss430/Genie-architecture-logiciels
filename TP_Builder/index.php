<?php
require 'vendor/autoload.php';

use Builder\Queries;
use Builder\SelectQueryBuilder;

$selectQuery = new SelectQueryBuilder();
$queries = new Queries($selectQuery);

$queryBuilder = $queries->getBuilder();
$query= $queryBuilder->setFields('*')->setTables('etudiants')->getQuery();
echo 'Requete avec tous les Champs: '.$query->getSQLQueryString();

$queryBuilder = $queries->getBuilder();
$query= $queryBuilder->setFields('id, name, email')->setTables('etudiants')->getQuery();
echo 'Requete avec Champs specifies: '.$query->getSQLQueryString();

$queryBuilder = $queries->getBuilder();
$query= $queryBuilder->setFields('id, name, email')->setTables('etudiants')->addField('age')->setWhere('age > 18')->getQuery();
echo 'Requete avec Clause where: '.$query->getSQLQueryString(); 

$queryBuilder = $queries->getBuilder();
$query= $queryBuilder->setFields('id, name, email')->setTables('etudiants')->addField('age')->orderByField('id')->getQuery();
echo 'Requete avec Order By : '.$query->getSQLQueryString(); 
 