<?php
$conn = pg_connect("host=localhost dbname=php user=postgres password=1234");

if (!$conn) {
    echo "Erro na conexão com o banco de dados.";
}
?>