<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Database\Board;

final class BoardsRequest extends BoardRequestAbstract {
    /** @var Board[] */
    private array $boards = [];

    public function validate(): void {
        $this->requireUser();
    }

    public function execute(): void {
        $this->boards = Board::where('owner_user_id', $this->user->user_id)
            ->orderBy('board_id')
            ->get()
            ->all();
    }

    protected function getParameters(): array {
        return [];
    }

    /** @return Board[] */
    public function getBoards(): array {
        return $this->boards;
    }
}
