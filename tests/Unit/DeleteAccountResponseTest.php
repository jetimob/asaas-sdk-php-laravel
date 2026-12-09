<?php

namespace Jetimob\Asaas\Tests\Unit;

use Jetimob\Asaas\Api\Account\DeleteAccountResponse;
use Jetimob\Asaas\Tests\AbstractTestCase;
use PHPUnit\Framework\Attributes\Test;

class DeleteAccountResponseTest extends AbstractTestCase
{
    #[Test]
    public function shouldDeserializeDeleteAccountResponse(): void
    {
        $response = DeleteAccountResponse::deserialize(['observations' => 'Conta encerrada com sucesso.']);

        $this->assertSame('Conta encerrada com sucesso.', $response->getObservations());
    }
}
