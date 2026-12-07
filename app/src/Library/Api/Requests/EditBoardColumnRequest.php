<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Database\Board;
use App\Library\Database\BoardColumn;

final class EditBoardColumnRequest extends BoardRequestAbstract {
    private ?BoardColumn $column = null;

    public function validate(): void {
        $board        = $this->requireBoard();
        $this->column = $this->requireColumn($board);
        $this->validateColor();
    }

    public function execute(): void {
        $this->column->title = $this->validatedData['title'];

        if ($this->validatedData['color'] !== null) {
            $this->column->color = $this->validatedData['color'];
        }

        $this->column->save();
    }

    protected function getParameters(): array {
        return [
            'board_id'  => (new IntegerParameter())->setMinValue(1),
            'column_id' => (new IntegerParameter())->setMinValue(1),
            'title'     => (new StringParameter())->setMinLength(1)->setMaxLength(255),
            'color'     => (new StringParameter())->setRequired(false)->setNullable(true)->setMinLength(6)->setMaxLength(6),
        ];
    }

    public function getColumn(): BoardColumn {
        if (!$this->column) {
            throw new \LogicException('Request has not been executed');
        }

        return $this->column;
    }
}
