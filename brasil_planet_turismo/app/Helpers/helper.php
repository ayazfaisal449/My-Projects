<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('isAdmin')) {
    function isAdmin()
    {
        return auth()->check() && auth()->user()->type === 'Admin';
    }
}

if (!function_exists('isSupplier')) {
    function isSupplier()
    {
        return auth()->check() && auth()->user()->type === 'Supplier';
    }
}

if (!function_exists('getOptions')) {
    function getOptions($config = [])
    {
        $table = $config['table'] ?? null;
        $cond = $config['cond'] ?? [];
        $value = $config['value'] ?? 'id';
        $key = $config['key'] ?? $value;
        $select = $config['select'] ?? [];
        $selectOption = $config['selectOption'] ?? false;

        if (!$table) {
            echo "<option value='' disabled selected>Table missing</option>";
            return;
        }

        $select = is_array($select) ? $select : [$select];

        $data = DB::table($table)
            ->when($cond, function ($query) use ($cond) {
                return $query->where($cond);
            })
            ->get();

        if ($selectOption) {
            echo "<option value='' disabled" . (empty($select[0]) ? ' selected' : '') . '>Select option</option>';
        }

        foreach ($data as $row) {
            $selected = in_array($row->$key, $select) ? 'selected' : '';
            echo "<option value='{$row->$key}' {$selected}>{$row->$value}</option>";
        }

        if ($data->isEmpty()) {
            echo "<option value='' disabled selected>No Options</option>";
        }
    }
}
