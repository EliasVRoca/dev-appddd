<?php

namespace Src\admin\user\infrastructure\controllers;

use App\Http\Controllers\Controller;
use Src\admin\user\infrastructure\repositories\EloquentUserRepository;
use Src\admin\user\application\GetUserByIdUseCase;

final class GetUserByIdGETController extends Controller
{

  public function index(int $id)
  {
    $getUserByIdUseCase = new GetUserByIdUseCase(new EloquentUserRepository());
    $user = $getUserByIdUseCase($id);
    if ($user) {
      return response()->json([
        'id' => $user->id(),
        'name' => $user->name()->value(),
        'email' => $user->email()->value()
      ], 200);
    }

    return response()->json(['message' => 'User not found'], 404);
  }
}
