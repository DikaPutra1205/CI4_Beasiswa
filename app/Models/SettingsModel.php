<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table         = 'settings';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['key', 'value', 'description'];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    /**
     * Get a setting value by key.
     */
    public function getValue(string $key, mixed $default = null): mixed
    {
        $row = $this->where('key', $key)->first();
        return $row ? $row['value'] : $default;
    }

    /**
     * Set (upsert) a setting value.
     */
    public function setValue(string $key, mixed $value): void
    {
        $existing = $this->where('key', $key)->first();
        $now = date('Y-m-d H:i:s');

        if ($existing) {
            $this->update($existing['id'], ['value' => $value, 'updated_at' => $now]);
        } else {
            $this->insert(['key' => $key, 'value' => $value, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    /**
     * Get all settings as key => value map.
     */
    public function getAllAsMap(): array
    {
        $rows = $this->findAll();
        $map  = [];
        foreach ($rows as $row) {
            $map[$row['key']] = $row['value'];
        }
        return $map;
    }
}
