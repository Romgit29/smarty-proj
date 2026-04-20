<?php

namespace Classes\Enums;

enum SortDirection: int {
    case Asc = 1;
    case Desc = 2;

    public function label(): string {
        return match($this) {
            self::Asc => 'ASC',
            self::Desc => 'DESC',
        };
    }
}