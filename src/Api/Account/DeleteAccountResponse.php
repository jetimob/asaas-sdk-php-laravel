<?php

namespace Jetimob\Asaas\Api\Account;

use Jetimob\Http\Response;

class DeleteAccountResponse extends Response
{
    protected ?string $observations = null;

    public function getObservations(): ?string
    {
        return $this->observations;
    }
}
