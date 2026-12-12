<?php

namespace App\Models;

abstract class BaseModel 
{
    protected string $csvPath;
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected bool $useTimestamps = true;
    protected bool $useSoftDeletes = true;
    protected bool $useCache = false;

    protected array $allowedFields = [];
    protected string $deletedField = 'deleted_at';
    protected string $createdField = 'created_at';
    protected string $updatedField = 'updated_at';

    protected ?array $cache = null;
   
    public function __construct()
    {
        if (!is_file($this->csvPath)) {
            file_put_contents($this->csvPath, implode(',', $this->allowedFields) . PHP_EOL);
        }
    }

    public function readAll(): array
    {
        if ($this->useCache && $this->cache !== null) {
            return $this->cache;
        }

        $rows = [];
        $handle = fopen($this->csvPath, 'r');
        $headers = fgetcsv($handle);

        while (($data = fgetcsv($handle)) !== false) {
            $row = array_combine($headers, $data);
            if ($this->useSoftDeletes && !empty($row[$this->deletedField])) {
                continue;
            }
            $rows[] = (object) $row;
        }

        fclose($handle);
        if ($this->useCache) {
            $this->cache = $rows;
        }

        return $rows;
    }

    public function find($id)
    {
        foreach ($this->readAll() as $row) {
            if ($row->{$this->primaryKey} == $id) {
                return $row;
            }
        }
        return null;
    }

    public function where(string $field, $value): ?object
    {
        foreach ($this->readAll() as $row) {
            if ($row->{$field} == $value) {
                return $row;
            }
        }
        return null;
    }

    public function save(array $data): bool
    {
        
        $rows = $this->readAll();
        $headers = $this->allowedFields;
        
        $isNew = empty($data[$this->primaryKey]);
        $now = date('Y-m-d H:i:s');
        // Debugging line, remove in production
        if ($this->useTimestamps) {
            $data[$isNew ? $this->createdField : $this->updatedField] = $now;
        }

        if ($isNew && $this->useAutoIncrement) {
            $maxId = 0;
            foreach ($rows as $row) {
                $maxId = max($maxId, (int) $row->{$this->primaryKey});
            }
            $data[$this->primaryKey] = $maxId + 1;
        }

        // Overwrite if existing
        $written = false;
        foreach ($rows as &$row) {
            if ($row->{$this->primaryKey} == $data[$this->primaryKey]) {
                foreach ($headers as $field) {
                    $row->{$field} = $data[$field] ?? $row->{$field};
                }
                $written = true;
                break;
            }
        }

        if (!$written) {
            $rows[] = (object) array_merge(array_fill_keys($headers, ''), $data);
        }

        return $this->writeAll($rows, $headers);
    }

    public function delete($id): bool
    {
        $rows = $this->readAll();
        $headers = $this->allowedFields;
        $now = date('Y-m-d H:i:s');
     
        foreach ($rows as &$row) {
            if ($row->{$this->primaryKey} == $id) {
             
                if ($this->useSoftDeletes) {
                    $row->{$this->deletedField} = $now;
                } else {
                    $row = null;
                }
                break;
            }
        }

        $rows = array_filter($rows);
       
        return $this->writeAll($rows, $headers);
    }

    protected function writeAll(array $rows, array $headers): bool
    {
        $handle = fopen($this->csvPath, 'w');
        fputcsv($handle, $headers);

        foreach ($rows as $row) {
            $line = [];
            foreach ($headers as $field) {
                $line[] = $row->{$field} ?? '';
            }
            fputcsv($handle, $line);
        }

        fclose($handle);
        if ($this->useCache) {
            $this->cache = $rows;
        }

        return true;
    }

    // lets create a  first method, where it will only get the first row from reult of where method 
    public function first(string $field, $value): ?object
    {
        foreach ($this->readAll() as $row) {
            if ($row->{$field} == $value) {
                return $row;
            }
        }
        return null;
    }
   
}