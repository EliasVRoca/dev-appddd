<?php
namespace Src\admin\user\domain\value_objects;

class UserName{
    private string $name;

    public function __construct(string $name){
        if(empty($name) || strlen($name) < 2){
            throw new \InvalidArgumentException("Name must be at least 2 characters long");
        }
        $this->name = $name;
    }

    public function value(): string{
        return $this->name;
    }
}