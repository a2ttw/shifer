<?php declare(strict_types=1);

namespace App\Library\Api\Responses;

use App\Library\Database\Board;

final class BoardResponseModel {
    public static function getInfo(Board $board): array {
        return [
            'board_id'         => (int) $board->board_id,
            'title'            => $board->title,
            'owner_user_id'    => (int) $board->owner_user_id,
            'is_public'        => (bool) $board->is_public,
            'created_datetime' => $board->created_datetime?->format('c'),
            'updated_datetime' => $board->updated_datetime?->format('c'),
        ];
    }

    /** @param Board[] $boards */
    public static function getList(array $boards): array {
        return array_map(static fn (Board $board): array => self::getInfo($board), $boards);
    }
}
