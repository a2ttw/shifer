<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Database\Board;
use App\Library\Database\Card;
use App\Library\Database\Database;

final class MoveCardRequest extends CardRequestAbstract {
    private ?Board $board = null;
    private ?Card $card = null;

    public function validate(): void {
        $board        = $this->requireBoard();
        $this->board  = $board;
        $this->card   = $this->requireCard($board);
        $this->requireColumn($board);
    }

    public function execute(): void {
        $boardId  = $this->board->board_id;
        $card     = $this->card;
        $columnId = (int) $this->validatedData['column_id'];
        $sortIndex = (int) $this->validatedData['sort_index'];

        Database::transaction(static function () use ($boardId, $card, $columnId, $sortIndex): void {
            $oldColumn = (int) $card->column_id;
            $oldIndex  = (int) $card->sort_index;

            if ($oldColumn === $columnId) {
                if ($oldIndex < $sortIndex) {
                    Card::where('board_id', $boardId)
                        ->where('column_id', $columnId)
                        ->whereBetween('sort_index', [$oldIndex + 1, $sortIndex])
                        ->decrement('sort_index');
                } elseif ($oldIndex > $sortIndex) {
                    Card::where('board_id', $boardId)
                        ->where('column_id', $columnId)
                        ->whereBetween('sort_index', [$sortIndex, $oldIndex - 1])
                        ->increment('sort_index');
                }
            } else {
                Card::where('board_id', $boardId)
                    ->where('column_id', $oldColumn)
                    ->where('sort_index', '>', $oldIndex)
                    ->decrement('sort_index');

                Card::where('board_id', $boardId)
                    ->where('column_id', $columnId)
                    ->where('sort_index', '>=', $sortIndex)
                    ->increment('sort_index');
            }

            $card->column_id  = $columnId;
            $card->sort_index = $sortIndex;
            $card->save();
        });
    }

    protected function getParameters(): array {
        return [
            'board_id'  => (new IntegerParameter())->setMinValue(1),
            'card_id'   => (new IntegerParameter())->setMinValue(1),
            'column_id' => (new IntegerParameter())->setMinValue(1),
            'sort_index' => (new IntegerParameter())->setMinValue(0),
        ];
    }
}
