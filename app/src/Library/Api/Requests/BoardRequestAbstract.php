<?php declare(strict_types=1);

namespace App\Library\Api\Requests;

use App\Library\Api\Parameters\ApiParameterErrors;
use App\Library\Auth\UserAuth;
use App\Library\Database\Board;
use App\Library\Database\BoardColumn;
use App\Library\Database\User;
use App\Library\Exceptions\ParametersValidationApiException;
use App\Library\Exceptions\RequestApiException;

abstract class BoardRequestAbstract extends RequestAbstract {
    protected function requireUser(): User {
        $user       = UserAuth::requireAuthUser();
        $this->user = $user;

        return $user;
    }

    protected function requireBoard(): Board {
        $user  = $this->requireUser();
        $board = Board::find($this->validatedData['board_id'] ?? null);

        if (!$board || (int) $board->owner_user_id !== (int) $user->user_id) {
            throw new RequestApiException('Board not found');
        }

        return $board;
    }

    protected function requireColumn(Board $board): BoardColumn {
        $column = BoardColumn::where('board_id', $board->board_id)
            ->find($this->validatedData['column_id'] ?? null);

        if (!$column) {
            throw new RequestApiException('Column not found');
        }

        return $column;
    }

    protected function validateColor(): void {
        $color = $this->validatedData['color'] ?? null;

        if ($color !== null && !preg_match('/^[0-9a-fA-F]{6}$/', $color)) {
            throw new ParametersValidationApiException(['color' => [ApiParameterErrors::INVALID_VALUE]]);
        }
    }
}
