<?php declare(strict_types=1);

namespace App\Library\Api\Responses;

use App\Library\Database\BoardColumn;

final class BoardColumnResponseModel {
    public static function getInfo(BoardColumn $column): array {
        return [
            'column_id'        => (int) $column->column_id,
            'board_id'         => (int) $column->board_id,
            'ordinal_position' => (int) $column->ordinal_position,
            'title'            => $column->title,
            'color'            => $column->color,
        ];
    }

    /** @param BoardColumn[] $columns */
    public static function getList(array $columns): array {
        return array_map(static fn (BoardColumn $column): array => self::getInfo($column), $columns);
    }
}
