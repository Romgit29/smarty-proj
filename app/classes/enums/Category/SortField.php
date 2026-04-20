<?php

namespace Classes\Enums\Category;

enum SortField: int {
    case Views = 1;
    case Date = 2;

    public function label(): string {
        return match($this) {
            self::Views => 'view_count',
            self::Date => 'created_at',
        };
    }
}