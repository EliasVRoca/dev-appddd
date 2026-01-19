<?php
namespace Src\admin\user\application;

use \Src\admin\user\domain\entities\User;
use \Src\admin\user\domain\value_objects;
use Src\admin\user\domain\contracts\UserRepositoryInterface;

class CreateUserUseCase{

    private UserRepositoryInterface $userRepository;    

    public function __construct(UserRepositoryInterface $userRepository){
        $this->userRepository = $userRepository;
    }

    public function __invoke(int $id, string $name, string $email){
        $nameValueObject = new value_objects\UserName($name);
        $emailValueObject = new value_objects\UserEmail($email);
        $user = new User($id, $nameValueObject, $emailValueObject);
        $this->userRepository->save($user);

    }
}