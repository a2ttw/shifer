<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Database\Board;
use App\Library\Database\BoardColumn;
use App\Library\Database\Card;
use App\Library\Database\Database;
use App\Library\Monitoring\Metrics;

final class DeleteBoardRequest extends BoardRequestAbstract {
    public function validate(): void {
        $this->requireBoard();
    }

    public function execute(): void {
        $boardId = $this->validatedData['board_id'];

        Database::transaction(static function () use ($boardId): void {
            BoardColumn::where('board_id', $boardId)->delete();
            Card::where('board_id', $boardId)->delete();
            Board::where('board_id', $boardId)->delete();
        });

        Metrics::increment('boards_deleted_total');
    }

    protected function getParameters(): array {
        return [
            'board_id' => (new IntegerParameter())->setMinValue(1),
        ];
    }
}
