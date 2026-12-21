<?php

declare(strict_types=1);

/**
 * Copyright 2026 The Horde Project (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (BSD). If you
 * did not receive this file, see http://www.horde.org/licenses/bsd.
 */

namespace Horde\ManageSieve\Test\Unit;

use Horde\ManageSieve\Client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

class DebugLogger
{
    public array $messages = [];

    public function debug(string $message): void
    {
        $this->messages[] = $message;
    }
}

class DebugSocket
{
    public function getStatus(): array
    {
        return ['eof' => false];
    }

    public function write(string $data): void {}
}

#[CoversClass(Client::class)]
class ClientDebugTest extends TestCase
{
    public function testAuthenticationDebugIsRedactedByDefault(): void
    {
        $logger = new DebugLogger();
        $client = new DebugClient($logger);

        $client->exposeSendCmd(
            'AUTHENTICATE "PLAIN" "c2VjcmV0"',
            sensitive: true
        );

        $this->assertSame(['C: CREDENTIALS SUPPRESSED IN LOG'], $logger->messages);
    }

    public function testAuthenticationDebugCanBeVerbatim(): void
    {
        $logger = new DebugLogger();
        $client = new DebugClient($logger, true);

        $message = 'AUTHENTICATE "PLAIN" "c2VjcmV0"';
        $client->exposeSendCmd($message, sensitive: true);

        $this->assertSame(['C: ' . $message], $logger->messages);
    }

    public function testNonAuthenticationDebugIsUnchanged(): void
    {
        $logger = new DebugLogger();
        $client = new DebugClient($logger);

        $client->exposeDebug('C: LISTSCRIPTS');

        $this->assertSame(['C: LISTSCRIPTS'], $logger->messages);
    }

    public function testSensitiveCommandIsRedactedAtSendBoundary(): void
    {
        $logger = new DebugLogger();
        $client = new DebugClient($logger);

        $client->exposeSendCmd('AUTHENTICATE "PLAIN" "c2VjcmV0"', true);

        $this->assertSame(
            ['C: CREDENTIALS SUPPRESSED IN LOG'],
            $logger->messages
        );
    }
}

class DebugClient extends Client
{
    public function __construct(DebugLogger $logger, bool $verbatim = false)
    {
        parent::__construct(['verbatim' => $verbatim]);
        $this->setLogger($logger);
        $this->_sock = new DebugSocket();
    }

    public function exposeDebug(string $message): void
    {
        $this->_debug($message);
    }

    public function exposeSendCmd(string $command, bool $sensitive = false): void
    {
        $this->_sendCmd($command, $sensitive);
    }
}
