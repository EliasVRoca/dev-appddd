<?php
namespace Src\admin\user\infrastructure\repositories;

use Src\admin\user\domain\contracts\UserRepositoryInterface;
use App\Models\User as EloquentUser;
use Src\admin\user\domain\entities\User;
use \Src\admin\user\domain\value_objects;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(int $id): ?User
    {
        $user = EloquentUser::find($id);
        if ($user) {
            return new User(
                $user->id,
                new value_objects\UserName($user->name),
                new value_objects\UserEmail($user->email)
            );
        }
        return null;
    }
    public function findByEmail(string $email): ?User
    {
        $user = EloquentUser::where('email', $email)->first();
        if ($user) {
            return new User(
                $user->id,
                new value_objects\UserName($user->name),
                new value_objects\UserEmail($user->email)
            );
        }
        return null;
    }
    public function save(User $user): void
    {
        EloquentUser::updateOrCreate(
            ['id' => $user->id()],
            [
                'name' => $user->name()->value(),
                'email' => $user->email()->value()
            ]
        );
    }
    public function delete(int $id): void
    {
        EloquentUser::destroy($id);
    }
}