<?php
// Simple PDO singleton for MySQL. Update credentials below.
class Database
{
    public $db = null;

    public function __construct()
    {
        $dsn = "mysql:host=" . Config::get('db_host') . ";dbname=" . Config::get('db_name') . ";charset=" . Config::get('db_charset');
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->db = new PDO($dsn, Config::get('db_user'), Config::get('db_password'), $options);
        } catch (PDOException $e) {
            // Replace with proper logging in production
            throw new RuntimeException('Database connection failed: ' . $e->getMessage());
        }
    }

    public function insert($table, array $data)
    {
        $fields = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO {$table} ({$fields}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute(array_values($data));
    }

    public function update($table, array $data, array $where)
    {
        if (empty($data)) {
            throw new InvalidArgumentException('No data provided for update.');
        }
        if (empty($where)) {
            throw new InvalidArgumentException('Update without WHERE is not allowed.');
        }

        $setParts = [];
        $params = [];

        foreach ($data as $col => $val) {
            $setParts[] = "`{$col}` = ?";
            $params[] = $val;
        }
        $setSql = implode(', ', $setParts);

        $whereParts = [];
        foreach ($where as $col => $val) {
    if (is_array($val) && count($val) === 2) {
        $operator = strtoupper($val[0]);
        $value = $val[1];
        if (in_array($operator, ['<', '>', '<=', '>=', '=', '!=', 'LIKE'])) {
            $whereParts[] = "`{$col}` {$operator} ?";
            $params[] = $value;
            continue;
        }
    }
    // Existing null / normal logic
    if (is_null($val)) {
        $whereParts[] = "`{$col}` IS NULL";
    } else {
        $whereParts[] = "`{$col}` = ?";
        $params[] = $val;
    }
}
        $whereSql = implode(' AND ', $whereParts);

        $sql = "UPDATE {$table} SET {$setSql} WHERE {$whereSql}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->rowCount();
    }

    public function select($table, array $where = [], array $order = [], $limit = null, $offset = null)
    {
        $sql = "SELECT * FROM {$table}";
        $params = [];

        if (!empty($where)) {
            $whereParts = [];
            foreach ($where as $col => $val) {
    if (is_array($val) && count($val) === 2) {
        $operator = strtoupper($val[0]);
        $value = $val[1];
        if (in_array($operator, ['<', '>', '<=', '>=', '=', '!=', 'LIKE'])) {
            $whereParts[] = "`{$col}` {$operator} ?";
            $params[] = $value;
            continue;
        }
    }
    // Existing null / normal logic
    if (is_null($val)) {
        $whereParts[] = "`{$col}` IS NULL";
    } else {
        $whereParts[] = "`{$col}` = ?";
        $params[] = $val;
    }
}
            $sql .= " WHERE " . implode(' AND ', $whereParts);
        }

        if (!empty($order)) {
            $orderParts = [];
            foreach ($order as $col => $direction) {
                $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
                $orderParts[] = "`{$col}` {$direction}";
            }
            $sql .= " ORDER BY " . implode(', ', $orderParts);
        }

        if ($limit !== null && !empty($limit)) {
            $sql .= " LIMIT ?";
            $params[] = (int) $limit;

            if ($offset !== null) {
                $sql .= " OFFSET ?";
                $params[] = (int) $offset;
            }
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function count($table, array $where = [])
    {
        $sql = "SELECT COUNT(id) AS cnt FROM {$table}";
        $params = [];

        if (!empty($where)) {
            $whereParts = [];
            foreach ($where as $col => $val) {
                if (is_array($val)) {
                    if (count($val) !== 2) {
                        throw new InvalidArgumentException('Invalid comparison value format.');
                    }
                    $operator = $val[0];
                    $value = $val[1];
                    $whereParts[] = "`{$col}` {$operator} ?";
                    $params[] = $value;
                } elseif (is_null($val)) {
                    $whereParts[] = "`{$col}` IS NULL";
                } else {
                    $whereParts[] = "`{$col}` = ?";
                    $params[] = $val;
                }
            }
            $sql .= " WHERE " . implode(' AND ', $whereParts);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        // Fetch the actual count value
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['cnt'];
    }

    public function delete($table, array $where)
    {
        if (empty($where)) {
            throw new InvalidArgumentException('Delete without WHERE is not allowed.');
        }

        $whereParts = [];
        $params = [];

        foreach ($where as $col => $val) {
    if (is_array($val) && count($val) === 2) {
        $operator = strtoupper($val[0]);
        $value = $val[1];
        if (in_array($operator, ['<', '>', '<=', '>=', '=', '!=', 'LIKE'])) {
            $whereParts[] = "`{$col}` {$operator} ?";
            $params[] = $value;
            continue;
        }
    }
    // Existing null / normal logic
    if (is_null($val)) {
        $whereParts[] = "`{$col}` IS NULL";
    } else {
        $whereParts[] = "`{$col}` = ?";
        $params[] = $val;
    }
}

        $sql = "DELETE FROM {$table} WHERE " . implode(' AND ', $whereParts);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->rowCount();
    }
}