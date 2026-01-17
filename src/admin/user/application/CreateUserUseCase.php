<?php
namespace Src\admin\user\application;

use App\Models\User;
use Src\admin\user\domain\contracts\UserRepositoryInterface;

class CreateUserUseCase{

    private UserRepositoryInterface $userRepository;    

    public function __construct(UserRepositoryInterface $userRepository){
        $this->userRepository = $userRepository;
    }

    public function execute(array $data){
        // Implementation for creating a user goes here
    }
}