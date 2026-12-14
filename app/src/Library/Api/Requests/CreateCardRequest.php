<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Database\Board;
use App\Library\Database\Card;

final class CreateCardRequest extends CardRequestAbstract {
    private ?Board $board = null;
    private ?Card $card = null;

    public function validate(): void {
        $board        = $this->requireBoard();
        $this->board  = $board;
        $this->requireColumn($board);
        $this->validateColor();
    }

    public function execute(): void {
        $columnId   = $this->validatedData['column_id'];
        $maxIndex   = Card::where('column_id', $columnId)->max('sort_index');

        $card               = new Card();
        $card->board_id     = $this->board->board_id;
        $card->column_id    = $columnId;
        $card->sort_index   = (int) $maxIndex + 1;
        $card->title        = $this->validatedData['title'];
        $card->content      = $this->validatedData['content'];
        $card->color        = $this->validatedData['color'];
        $card->save();

        $this->card = $card;
    }

    protected function getParameters(): array {
        return [
            'board_id'  => (new IntegerParameter())->setMinValue(1),
            'column_id' => (new IntegerParameter())->setMinValue(1),
            'title'     => (new StringParameter())->setMinLength(1)->setMaxLength(255),
            'content'   => (new StringParameter())->setRequired(false)->setNullable(true)->setMaxLength(5000)->silentCutOnMaxLength(),
            'color'     => (new StringParameter())->setRequired(false)->setNullable(true)->setMinLength(6)->setMaxLength(6),
        ];
    }

    public function getCard(): Card {
        if (!$this->card) {
            throw new \LogicException('Request has not been executed');
        }

        return $this->card;
    }
}
