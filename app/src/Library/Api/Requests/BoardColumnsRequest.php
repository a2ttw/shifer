<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Database\Board;
use App\Library\Database\BoardColumn;

final class BoardColumnsRequest extends BoardRequestAbstract {
    /** @var BoardColumn[] */
    private array $columns = [];
    private ?Board $board = null;

    public function validate(): void {
        $this->board = $this->requireBoard();
    }

    public function execute(): void {
        $this->columns = BoardColumn::where('board_id', $this->board->board_id)
            ->orderBy('ordinal_position')
            ->get()
            ->all();
    }

    protected function getParameters(): array {
        return [
            'board_id' => (new IntegerParameter())->setMinValue(1),
        ];
    }

    /** @return BoardColumn[] */
    public function getColumns(): array {
        return $this->columns;
    }
}
