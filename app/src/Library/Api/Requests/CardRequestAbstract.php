<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Database\Board;
use App\Library\Database\Card;
use App\Library\Exceptions\RequestApiException;

abstract class CardRequestAbstract extends BoardRequestAbstract {
    protected function requireCard(Board $board): Card {
        $card = Card::where('board_id', $board->board_id)
            ->find($this->validatedData['card_id'] ?? null);

        if (!$card) {
            throw new RequestApiException('Card not found');
        }

        return $card;
    }
}
