<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Database\Board;
use App\Library\Database\BoardColumn;
use App\Library\Monitoring\Metrics;

final class CreateBoardColumnRequest extends BoardRequestAbstract {
    private ?BoardColumn $column = null;
    private ?Board $board = null;

    public function validate(): void {
        $this->board = $this->requireBoard();
        $this->validateColor();
    }

    public function execute(): void {
        $maxPosition = BoardColumn::where('board_id', $this->board->board_id)->max('ordinal_position');

        $column                   = new BoardColumn();
        $column->board_id         = $this->board->board_id;
        $column->title            = $this->validatedData['title'];
        $column->color            = $this->validatedData['color'];
        $column->ordinal_position = (int) $maxPosition + 1;
        $column->save();

        $this->column = $column;
        Metrics::increment('board_columns_created_total');
    }

    protected function getParameters(): array {
        return [
            'board_id' => (new IntegerParameter())->setMinValue(1),
            'title'    => (new StringParameter())->setMinLength(1)->setMaxLength(255),
            'color'    => (new StringParameter())->setRequired(false)->setNullable(true)->setMinLength(6)->setMaxLength(6),
        ];
    }

    public function getColumn(): BoardColumn {
        if (!$this->column) {
            throw new \LogicException('Request has not been executed');
        }

        return $this->column;
    }
}
