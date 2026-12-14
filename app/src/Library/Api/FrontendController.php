<?php declare(strict_types=1);

namespace App\Library\Api;

use App\Library\Api\Requests\AuthRequest;
use App\Library\Api\Requests\BoardColumnsRequest;
use App\Library\Api\Requests\CardsRequest;
use App\Library\Api\Requests\CreateCardRequest;
use App\Library\Api\Requests\DeleteCardRequest;
use App\Library\Api\Requests\EditCardRequest;
use App\Library\Api\Requests\MoveCardRequest;
use App\Library\Api\Requests\BoardsRequest;
use App\Library\Api\Requests\CreateBoardColumnRequest;
use App\Library\Api\Requests\CreateBoardRequest;
use App\Library\Api\Requests\DeleteBoardColumnRequest;
use App\Library\Api\Requests\DeleteBoardRequest;
use App\Library\Api\Requests\EditBoardColumnRequest;
use App\Library\Api\Requests\EditBoardRequest;
use App\Library\Api\Requests\MoveBoardColumnRequest;
use App\Library\Api\Requests\RegistrationRequest;
use App\Library\Api\Responses\BoardColumnResponseModel;
use App\Library\Api\Responses\BoardResponseModel;
use App\Library\Api\Responses\CardResponseModel;
use App\Library\Api\Responses\UserResponseModel;
use App\Library\Api\View\JsonView;
use App\Library\Auth\UserAuth;
use App\Library\Framework\Routing\ControllerAbstract;
use App\Library\Framework\Routing\HttpMethodsEnum;
use App\Library\Framework\Routing\HttpRequest;
use App\Library\Framework\Routing\ViewAbstract;

final class FrontendController extends ControllerAbstract {
    public function registerAction(HttpRequest $request): ViewAbstract {
        $registrationRequest = new RegistrationRequest($request, HttpMethodsEnum::POST);
        $registrationRequest->validate();
        $registrationRequest->execute();

        return new JsonView(UserResponseModel::getInfo($registrationRequest->getUser()));
    }

    public function loginAction(HttpRequest $request): ViewAbstract {
        $authRequest = new AuthRequest($request, HttpMethodsEnum::POST);
        $authRequest->validate();
        $authRequest->execute();

        return new JsonView(UserResponseModel::getInfo($authRequest->getUser()));
    }

    public function userAction(HttpRequest $request): ViewAbstract {
        $request->requireHttpMethod(HttpMethodsEnum::GET);
        $user = UserAuth::requireAuthUser();

        return new JsonView(UserResponseModel::getInfo($user));
    }

    public function logoutAction(HttpRequest $request): ViewAbstract {
        $request->requireHttpMethod(HttpMethodsEnum::GET);
        UserAuth::requireAuthUser();
        UserAuth::logout();

        return new JsonView([]);
    }

    public function boardsAction(HttpRequest $request): ViewAbstract {
        $boardsRequest = new BoardsRequest($request, HttpMethodsEnum::GET);
        $boardsRequest->validate();
        $boardsRequest->execute();

        return new JsonView(['boards' => BoardResponseModel::getList($boardsRequest->getBoards())]);
    }

    public function createBoardAction(HttpRequest $request): ViewAbstract {
        $createBoardRequest = new CreateBoardRequest($request, HttpMethodsEnum::POST);
        $createBoardRequest->validate();
        $createBoardRequest->execute();

        return new JsonView(BoardResponseModel::getInfo($createBoardRequest->getBoard()));
    }

    public function editBoardAction(HttpRequest $request): ViewAbstract {
        $editBoardRequest = new EditBoardRequest($request, HttpMethodsEnum::POST);
        $editBoardRequest->validate();
        $editBoardRequest->execute();

        return new JsonView(BoardResponseModel::getInfo($editBoardRequest->getBoard()));
    }

    public function deleteBoardAction(HttpRequest $request): ViewAbstract {
        $deleteBoardRequest = new DeleteBoardRequest($request, HttpMethodsEnum::POST);
        $deleteBoardRequest->validate();
        $deleteBoardRequest->execute();

        return new JsonView([]);
    }

    public function boardColumnsAction(HttpRequest $request): ViewAbstract {
        $boardColumnsRequest = new BoardColumnsRequest($request, HttpMethodsEnum::GET);
        $boardColumnsRequest->validate();
        $boardColumnsRequest->execute();

        return new JsonView([
            'board_columns' => BoardColumnResponseModel::getList($boardColumnsRequest->getColumns()),
        ]);
    }

    public function createBoardColumnAction(HttpRequest $request): ViewAbstract {
        $createColumnRequest = new CreateBoardColumnRequest($request, HttpMethodsEnum::POST);
        $createColumnRequest->validate();
        $createColumnRequest->execute();

        return new JsonView(BoardColumnResponseModel::getInfo($createColumnRequest->getColumn()));
    }

    public function editBoardColumnAction(HttpRequest $request): ViewAbstract {
        $editColumnRequest = new EditBoardColumnRequest($request, HttpMethodsEnum::POST);
        $editColumnRequest->validate();
        $editColumnRequest->execute();

        return new JsonView(BoardColumnResponseModel::getInfo($editColumnRequest->getColumn()));
    }

    public function deleteBoardColumnAction(HttpRequest $request): ViewAbstract {
        $deleteColumnRequest = new DeleteBoardColumnRequest($request, HttpMethodsEnum::POST);
        $deleteColumnRequest->validate();
        $deleteColumnRequest->execute();

        return new JsonView([]);
    }

    public function moveBoardColumnAction(HttpRequest $request): ViewAbstract {
        $moveColumnRequest = new MoveBoardColumnRequest($request, HttpMethodsEnum::POST);
        $moveColumnRequest->validate();
        $moveColumnRequest->execute();

        return new JsonView([]);
    }

    public function cardsAction(HttpRequest $request): ViewAbstract {
        $cardsRequest = new CardsRequest($request, HttpMethodsEnum::GET);
        $cardsRequest->validate();
        $cardsRequest->execute();

        return new JsonView(['cards' => CardResponseModel::getList($cardsRequest->getCards())]);
    }

    public function createCardAction(HttpRequest $request): ViewAbstract {
        $createCardRequest = new CreateCardRequest($request, HttpMethodsEnum::POST);
        $createCardRequest->validate();
        $createCardRequest->execute();

        return new JsonView(CardResponseModel::getInfo($createCardRequest->getCard()));
    }

    public function editCardAction(HttpRequest $request): ViewAbstract {
        $editCardRequest = new EditCardRequest($request, HttpMethodsEnum::POST);
        $editCardRequest->validate();
        $editCardRequest->execute();

        return new JsonView(CardResponseModel::getInfo($editCardRequest->getCard()));
    }

    public function deleteCardAction(HttpRequest $request): ViewAbstract {
        $deleteCardRequest = new DeleteCardRequest($request, HttpMethodsEnum::POST);
        $deleteCardRequest->validate();
        $deleteCardRequest->execute();

        return new JsonView([]);
    }

    public function moveCardAction(HttpRequest $request): ViewAbstract {
        $moveCardRequest = new MoveCardRequest($request, HttpMethodsEnum::POST);
        $moveCardRequest->validate();
        $moveCardRequest->execute();

        return new JsonView([]);
    }
}
