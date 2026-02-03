<?php

namespace App\Auth\Application\UseCases\SignUp;

use App\Auth\Domain\Contracts\TokenIssuer;
use App\Auth\Domain\Contracts\UserRepository;
use App\Auth\Domain\Entities\User;
use App\Auth\Domain\VO\NameVO;
use App\Shared\Domain\Contracts\HasherInterface;
use App\Shared\Domain\Exceptions\DomainException;
use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\PasswordVO;
use App\Shared\Domain\VO\UUID;
use Random\RandomException;

readonly class SignUpHandler
{
    public function __construct(
        private UserRepository $userRepository,
        private TokenIssuer $tokenIssuer,
        private HasherInterface $hasher,
    ) {}

    /**
     * @throws DomainException
     * @throws RandomException
     */
    public function execute(SignUpInput $input): SignUpOutput
    {
        $user = new User(
            id: UUID::generate(),
            firstName: new NameVO($input->firstName),
            lastName: new NameVO($input->lastName),
            middleName: new NameVO($input->middleName),
            email: new EmailVO($input->email),
            password: new PasswordVO(
                $this->hasher->hash(
                    $input->password,
                ),
            ),
        );

        if ($this->userRepository->existsByEmail($user->email)) {
            throw new DomainException('Email должен быть уникальным');
        }

        $this->userRepository->save($user);

        $token = $this->tokenIssuer->issue($user);

        return new SignUpOutput(
            $token,
        );
    }
}
