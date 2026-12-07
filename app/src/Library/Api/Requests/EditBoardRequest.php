<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\BooleanParameter;
use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Database\Board;

final class EditBoardRequest extends BoardRequestAbstract {
    private ?Board $board = null;

    public function validate(): void {
        $this->board = $this->requireBoard();
    }

    public function execute(): void {
        $this->board->title = $this->validatedData['title'];

        if ($this->validatedData['is_public'] !== null) {
            $this->board->is_public = $this->validatedData['is_public'];
        }

        $this->board->save();
    }

    protected function getParameters(): array {
        return [
            'board_id'  => (new IntegerParameter())->setMinValue(1),
            'title'     => (new StringParameter())->setMinLength(1)->setMaxLength(255),
            'is_public' => (new BooleanParameter())->setRequired(false)->setNullable(true),
        ];
    }

    public function getBoard(): Board {
        if (!$this->board) {
            throw new \LogicException('Request has not been executed');
        }

        return $this->board;
    }
}
