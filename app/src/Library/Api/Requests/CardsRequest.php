<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Database\Board;
use App\Library\Database\Card;

final class CardsRequest extends CardRequestAbstract {
    private ?Board $board = null;

    /** @var Card[] */
    private array $cards = [];

    public function validate(): void {
        $this->board = $this->requireBoard();
    }

    public function execute(): void {
        $query = Card::where('board_id', $this->board->board_id);

        if ($this->validatedData['column_id'] !== null) {
            $query->where('column_id', $this->validatedData['column_id']);
        }

        $this->cards = $query->orderBy('column_id')->orderBy('sort_index')->get()->all();
    }

    protected function getParameters(): array {
        return [
            'board_id'  => (new IntegerParameter())->setMinValue(1),
            'column_id' => (new IntegerParameter())->setMinValue(1)->setRequired(false)->setNullable(true),
        ];
    }

    /** @return Card[] */
    public function getCards(): array {
        return $this->cards;
    }
}
