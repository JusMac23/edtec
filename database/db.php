<?php

declare(strict_types=1);

class Database 
{
    private static ?self $instance = null;
    private PDO $pdo;

    private function __construct() 
    {
        $envPath = $this->findEnvPath();
        $this->loadEnv($envPath);

        $host    = $this->getEnv('DB_HOST', '127.0.0.1');
        $db      = $this->getEnv('DB_NAME');
        $user    = $this->getEnv('DB_USER');
        $pass    = $this->getEnv('DB_PASS');
        $charset = $this->getEnv('DB_CHARSET', 'utf8mb4');

        if (empty($user) || empty($db)) {
            throw new \RuntimeException("Database configuration error: 'DB_USER' or 'DB_NAME' missing in .env.");
        }

        $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // CRITICAL FOR SQL INJECTION PREVENTION: Enforce native prepared statements
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e) {
            // Log full error details privately
            error_log("DB Connection Error: " . $e->getMessage());
            
            // Mask database connection errors from end-users
            http_response_code(500);
            exit('Internal Server Error: Could not connect to the database.');
        }
    }

    public static function getInstance(): self 
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO 
    {
        return $this->pdo;
    }

    /**
     * Executes a prepared query safely with bound parameters.
     * 
     * @param string $sql SQL query with placeholders (?, :param)
     * @param array $params Array of values to bind
     */
    public function run(string $sql, array $params = []): PDOStatement
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (\PDOException $e) {
            error_log("SQL Execution Error: " . $e->getMessage() . " | Query: " . $sql);
            throw new \RuntimeException("A database error occurred.");
        }
    }

    /**
     * Helper to fetch all rows safely.
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->run($sql, $params)->fetchAll();
    }

    /**
     * Helper to fetch a single row safely.
     */
    public function fetch(string $sql, array $params = []): array|false
    {
        return $this->run($sql, $params)->fetch();
    }

    /**
     * Safely Whitelist Dynamic Identifiers (Table/Column Names).
     * 
     * Use this when table names, column names, or directions (ASC/DESC) must be dynamic.
     */
    public static function sanitizeIdentifier(string $identifier, array $allowed): string
    {
        if (!in_array($identifier, $allowed, true)) {
            throw new \InvalidArgumentException("Invalid identifier parameter specified.");
        }
        return "`" . str_replace("`", "``", $identifier) . "`";
    }

    private function findEnvPath(): string
    {
        $paths = [
            __DIR__ . '/.env',
            dirname(__DIR__) . '/.env',
            dirname(__DIR__, 2) . '/.env'
        ];

        foreach ($paths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        throw new \RuntimeException(".env file not found.");
    }

    private function getEnv(string $key, string $default = ''): string
    {
        return $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key) ?: $default;
    }

    private function loadEnv(string $filePath): void
    {
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);

            if (empty($line) || str_replace(' ', '', $line)[0] === '#') {
                continue;
            }

            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key   = trim($key);
                $value = trim($value, " \t\n\r\0\x0B\"'");

                $_ENV[$key]    = $value;
                $_SERVER[$key] = $value;
                putenv("{$key}={$value}");
            }
        }
    }

    private function __clone() {}
    public function __wakeup() { throw new \Exception("Cannot unserialize a singleton."); }
}