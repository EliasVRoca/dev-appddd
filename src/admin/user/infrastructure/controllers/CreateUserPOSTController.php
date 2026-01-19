<?php

namespace Src\admin\user\infrastructure\controllers;

use App\Http\Controllers\Controller;
use Src\admin\user\infrastructure\validators\CreateUseRequest;
use Src\admin\user\infrastructure\repositories\EloquentUserRepository;
use Src\admin\user\application\CreateUserUseCase;
use App\Models\User as EloquentUser;

final class CreateUserPOSTController extends Controller { 

 public function index(CreateUseRequest $request) { 
  $eloquentRepository = new EloquentUserRepository();
  $createUserUseCase = new CreateUserUseCase($eloquentRepository);

  // obtener el ultimo ID y sumarle 1 para el nuevo usuario
  $id = EloquentUser::max('id') + 1;

  $createUserUseCase(
    $id,
    $request->username,
    $request->email
  );
  return response()->json(['message' => 'User created successfully'], 201);

 }
}