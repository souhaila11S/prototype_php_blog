<?php
class Database {

private $host="localhost";
private $dbname="blog_voyage";
private $port=3307;
private $username="root";
private $password="";

public function getConnection(){

try{
$conn = new PDO
(
"mysql:host=$this->host;port=$this->port;dbname=$this->dbname",
$this->username,
$this->password
);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

return $conn;

}
catch(PDOException $e)
{
echo "Erreur : " . $e->getMessage();
}
}
}
?>