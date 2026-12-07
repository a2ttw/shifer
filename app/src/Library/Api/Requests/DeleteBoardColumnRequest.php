<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Database\Board;
use App\Library\Database\BoardColumn;
use App\Library\Database\Database;
use App\Library\Monitoring\Metrics;

final class DeleteBoardColumnRequest extends BoardRequestAbstract {
    private ?Board $board = null;
    private ?BoardColumn $column = null;

    public function validate(): void {
        $board        = $this->requireBoard();
        $this->board  = $board;
        $this->column = $this->requireColumn($board);
    }

    public function execute(): void {
        $boardId  = $this->board->board_id;
        $columnId = $this->column->column_id;
        $position = (int) $this->column->ordinal_position;

        Database::transaction(static function () use ($boardId, $columnId, $position): void {
            BoardColumn::where('board_id', $boardId)
                ->where('column_id', $columnId)
                ->delete();

            BoardColumn::where('board_id', $boardId)
                ->where('ordinal_position', '>', $position)
                ->decrement('ordinal_position');
        });

        Metrics::increment('board_columns_deleted_total');
    }

    protected function getParameters(): array {
        return [
            'board_id'  => (new IntegerParameter())->setMinValue(1),
            'column_id' => (new IntegerParameter())->setMinValue(1),
        ];
    }
}
