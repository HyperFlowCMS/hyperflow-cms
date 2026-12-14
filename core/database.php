<?php
defined('HyperFlow') or die('Выявлена попытка взлома!');

class database
{
    private $pdo;
    public $query_count = 0;

    public function __construct($host, $user, $pass, $dbname, $charset = 'utf8mb4')
    {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
        $options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $this->pdo = new \PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e) {
            throw new \Exception("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * Execute a prepared statement with parameters
     * @param string $query
     * @param array $params
     * @return \PDOStatement
     */
    public function query($query, $params = [])
    {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        $this->query_count++;
        return $stmt;
    }

    /**
     * Fetch all rows from a query
     * @param string $query
     * @param array $params
     * @return array
     */
    public function fetchAll($query, $params = [])
    {
        return $this->query($query, $params)->fetchAll();
    }

    /**
     * Fetch a single row from a query
     * @param string $query
     * @param array $params
     * @return array|null
     */
    public function fetch($query, $params = [])
    {
        return $this->query($query, $params)->fetch();
    }

    /**
     * Fetch a single column from a query
     * @param string $query
     * @param array $params
     * @return string|null
     */
    public function fetchColumn($query, $params = [])
    {
        return $this->query($query, $params)->fetchColumn();
    }

    /**
     * Get the last inserted ID
     * @return string
     */
    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * Get the number of affected rows from a query
     * @param string $query
     * @param array $params
     * @return int
     */
    public function rowCount($query, $params = [])
    {
        return $this->query($query, $params)->rowCount();
    }

    /**
     * Get the PDO instance
     * @return \PDO
     */
    public function getPdo(): \PDO
    {
        return $this->pdo;
    }
}
