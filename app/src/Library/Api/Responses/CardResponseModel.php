<?php declare(strict_types=1);

namespace App\Library\Api\Responses;

use App\Library\Database\Card;

final class CardResponseModel {
    public static function getInfo(Card $card): array {
        return [
            'card_id'          => (int) $card->card_id,
            'board_id'         => (int) $card->board_id,
            'column_id'        => (int) $card->column_id,
            'sort_index'       => (int) $card->sort_index,
            'title'            => $card->title,
            'content'          => $card->content,
            'color'            => $card->color,
            'is_archived'      => (bool) $card->is_archived,
            'created_datetime' => $card->created_datetime?->format('c'),
            'updated_datetime' => $card->updated_datetime?->format('c'),
        ];
    }

    /** @param Card[] $cards */
    public static function getList(array $cards): array {
        return array_map(static fn (Card $card): array => self::getInfo($card), $cards);
    }
}
