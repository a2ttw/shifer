<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Database\Board;
use App\Library\Database\Card;
use App\Library\Database\Database;

final class DeleteCardRequest extends CardRequestAbstract {
    private ?Board $board = null;
    private ?Card $card = null;

    public function validate(): void {
        $board        = $this->requireBoard();
        $this->board  = $board;
        $this->card   = $this->requireCard($board);
    }

    public function execute(): void {
        $boardId   = $this->board->board_id;
        $cardId    = $this->card->card_id;
        $columnId  = (int) $this->card->column_id;
        $sortIndex = (int) $this->card->sort_index;

        Database::transaction(static function () use ($boardId, $cardId, $columnId, $sortIndex): void {
            Card::where('board_id', $boardId)
                ->where('card_id', $cardId)
                ->delete();

            Card::where('board_id', $boardId)
                ->where('column_id', $columnId)
                ->where('sort_index', '>', $sortIndex)
                ->decrement('sort_index');
        });
    }

    protected function getParameters(): array {
        return [
            'board_id' => (new IntegerParameter())->setMinValue(1),
            'card_id'  => (new IntegerParameter())->setMinValue(1),
        ];
    }
}
