<?php
class connection {
    private PDO $pdo;
    public function __construct($hote,$port,$base,$dbUser,$dbPassword) {
        $dsn = "pgsql:host=$hote;port=$port;dbname=$base";
        try {
            $pdo = new PDO($dsn,$dbUser,$dbPassword);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            $this->pdo = $pdo;
        } catch (PDOException $exception) {
            http_response_code(500);
            exit('Connexion à la base de données impossible.');
        }
    }
    public function get_PDO():PDO {
        return $this->pdo;
    }
    public function run_sql($request,$arr_values = []): PDOStatement{
        $stmt = $this->pdo->prepare($request);
        $stmt->execute($arr_values);
        return $stmt;
    }
}
?>