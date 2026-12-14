<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\IntegerParameter;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Database\Board;
use App\Library\Database\Card;

final class EditCardRequest extends CardRequestAbstract {
    private ?Card $card = null;

    public function validate(): void {
        $board        = $this->requireBoard();
        $this->card   = $this->requireCard($board);
        $this->validateColor();
    }

    public function execute(): void {
        $this->card->title = $this->validatedData['title'];

        if ($this->validatedData['content'] !== null) {
            $this->card->content = $this->validatedData['content'];
        }

        if ($this->validatedData['color'] !== null) {
            $this->card->color = $this->validatedData['color'];
        }

        $this->card->save();
    }

    protected function getParameters(): array {
        return [
            'board_id'  => (new IntegerParameter())->setMinValue(1),
            'card_id'   => (new IntegerParameter())->setMinValue(1),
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
