<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\BooleanParameter;
use App\Library\Api\Parameters\StringParameter;
use App\Library\Database\Board;
use App\Library\Monitoring\Metrics;

final class CreateBoardRequest extends BoardRequestAbstract {
    private ?Board $board = null;

    public function validate(): void {
        $this->requireUser();
    }

    public function execute(): void {
        $board                = new Board();
        $board->title         = $this->validatedData['title'];
        $board->owner_user_id = $this->user->user_id;
        $board->is_public     = $this->validatedData['is_public'];
        $board->save();

        $this->board = $board;
        Metrics::increment('boards_created_total');
    }

    protected function getParameters(): array {
        return [
            'title'     => (new StringParameter())->setMinLength(1)->setMaxLength(255),
            'is_public' => (new BooleanParameter())->setDefault(false),
        ];
    }

    public function getBoard(): Board {
        if (!$this->board) {
            throw new \LogicException('Request has not been executed');
        }

        return $this->board;
    }
}
