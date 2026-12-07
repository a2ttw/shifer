<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\ApiParameterErrors;
use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Database\Board;
use App\Library\Database\BoardColumn;
use App\Library\Database\Database;
use App\Library\Exceptions\ParametersValidationApiException;
use App\Library\Exceptions\RequestApiException;
use App\Library\Monitoring\Metrics;

final class MoveBoardColumnRequest extends BoardRequestAbstract {
    private ?Board $board = null;
    private ?BoardColumn $column = null;
    private string $direction = '';

    public function validate(): void {
        $board        = $this->requireBoard();
        $this->board  = $board;
        $this->column = $this->requireColumn($board);
        $this->direction = $this->validatedData['direction'];

        if (!in_array($this->direction, ['left', 'right'], true)) {
            throw new ParametersValidationApiException(['direction' => [ApiParameterErrors::INVALID_VALUE]]);
        }
    }

    public function execute(): void {
        $boardId   = $this->board->board_id;
        $column    = $this->column;
        $direction = $this->direction;

        Database::transaction(static function () use ($boardId, $column, $direction): void {
            $neighborPosition = (int) $column->ordinal_position + ($direction === 'left' ? -1 : 1);
            $neighbor = BoardColumn::where('board_id', $boardId)
                ->where('ordinal_position', $neighborPosition)
                ->first();

            if (!$neighbor) {
                throw new RequestApiException('Column cannot be moved in this direction');
            }

            $position                   = (int) $column->ordinal_position;
            $column->ordinal_position   = (int) $neighbor->ordinal_position;
            $neighbor->ordinal_position = $position;

            $column->save();
            $neighbor->save();
        });

        Metrics::increment('board_columns_moved_total');
    }

    protected function getParameters(): array {
        return [
            'board_id'  => (new IntegerParameter())->setMinValue(1),
            'column_id' => (new IntegerParameter())->setMinValue(1),
            'direction' => (new StringParameter())->setMinLength(4)->setMaxLength(5),
        ];
    }
}
