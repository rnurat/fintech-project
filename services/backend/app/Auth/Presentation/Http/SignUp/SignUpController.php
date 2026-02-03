<?php

namespace App\Auth\Presentation\Http\SignUp;

use App\Auth\Application\UseCases\SignUp\SignUpHandler;
use App\Auth\Application\UseCases\SignUp\SignUpInput;
use App\Shared\Domain\Exceptions\DomainException;
use Random\RandomException;

class SignUpController
{
    /**
     * @throws RandomException
     * @throws DomainException
     */
    public function __invoke(SignUpRequest $request, SignUpHandler $handler)
    {
        $input = new SignUpInput(
            firstName: $request->get('firstName'),
            lastName: $request->get('lastName'),
            middleName: $request->get('middleName'),
            email: $request->get('email'),
            password: $request->get('password'),
        );

        $output = $handler->execute($input);

        return SignUpResponse::make($output);
    }
}
