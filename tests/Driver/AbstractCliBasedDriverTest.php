<?php

/*
 * This file is part of the JoliNotif project.
 *
 * (c) Loïck Piera <pyrech@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Joli\JoliNotif\tests\Driver;

use Joli\JoliNotif\Driver\AbstractCliBasedDriver;
use Joli\JoliNotif\Notification;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class AbstractCliBasedDriverTest extends TestCase
{
    public function testSendAcceptsABodyEqualToZero(): void
    {
        $driver = new class(new NullLogger()) extends AbstractCliBasedDriver {
            public function getPriority(): int
            {
                return self::PRIORITY_LOW;
            }

            protected function getBinary(): string
            {
                return \PHP_BINARY;
            }

            protected function getCommandLineArguments(Notification $notification): array
            {
                return ['-r', 'exit(0);'];
            }
        };

        $this->assertTrue($driver->send((new Notification())->setBody('0')));
    }
}
