<?php

if (! function_exists('getColumnListing')) {
    function getColumnListing($table, $withoutTimestamps = false, $except = [], $ignoreId = false): array
    {
        $columns = DB::select("DESCRIBE `{$table}`;");
        $defaultExcepts = $withoutTimestamps
            ? ['user_id', 'has_sku', 'is_new', 'is_updated', 'created_at', 'updated_at', 'deleted_at', '`values`']
            : [];

        $fields = [];
        foreach ($columns as $column) {
            $fields[] = [
                'name' => $column->Field,
                'type' => $column->Type,
                'is_required' => strtolower($column->Null) == 'no' && $column->Default == null && ! ($column->Extra == 'auto_increment' && $ignoreId),
            ];
        }

        $except = $except
            ? array_unique(array_merge($defaultExcepts, $except))
            : $defaultExcepts;

        return collect($fields)
            ->map(function ($field) use ($except) {
                return in_array($field['name'], $except)
                    ? false
                    : $field;
            })
            ->reject(function ($rej) {
                return $rej == false;
            })
            ->toArray();
    }
}

if (! function_exists('getAllAttributes')) {
    function getAllAttributes(): array
    {
        $attributes = \Amplify\System\Backend\Models\Attribute::query()->get(['name']);

        return collect($attributes)
            ->map(function ($attribute) {
                return $attribute->name;
            })
            ->toArray();
    }
}

if (! function_exists('removeExtension')) {
    function removeExtension(string $fileName): string
    {
        $fileName = explode('.', $fileName);

        return $fileName[0];
    }
}

if (! function_exists('getFileExtension')) {
    function getFileExtension(string $fileName): string
    {
        $fileName = explode('.', $fileName);

        return end($fileName);
    }
}

if (! function_exists('getFileNameFromPath')) {
    /**
     * @return false|mixed|string
     */
    function getFileNameFromPath($filePath)
    {
        $fileName = explode('/', $filePath);

        return end($fileName);
    }
}

if (! function_exists('getFileName')) {
    function getFileName($filePath): string
    {
        $fileName = getFileNameFromPath($filePath);

        return removeExtension($fileName);
    }
}

// get files from Storage public disc directory with or without extension string
if (! function_exists('getFilesFromStorage')) {
    function getFilesFromStorage(string $directory, string $extension = ''): array
    {
        $files = Storage::disk('public')->files($directory);
        if ($extension) {
            $files = array_filter($files, function ($file) use ($extension) {
                return Str::endsWith($file, $extension);
            });
        }

        return $files;
    }
}
