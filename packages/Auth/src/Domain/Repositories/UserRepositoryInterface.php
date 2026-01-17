<?php

namespace Auth\Src\Domain\Repositories;

interface UserRepositoryInterface
{
    public function getUserById(int $id);
    public function changePassword($conditions);
    public function getUserByEmail(string $email);
}