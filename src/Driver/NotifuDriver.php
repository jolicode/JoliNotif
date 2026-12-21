<?php

/*
 * This file is part of the JoliNotif project.
 *
 * (c) Loïck Piera <pyrech@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Joli\JoliNotif\Driver;

use Joli\JoliNotif\Notification;
use JoliCode\PhpOsHelper\OsHelper;
use Symfony\Component\Process\Process;

/**
 * This driver can be used on Windows Seven and provides its own binaries if
 * not natively available.
 *
 * @internal
 */
class NotifuDriver extends AbstractCliBasedDriver implements BinaryProviderInterface
{
    public function getBinary(): string
    {
        return 'notifu';
    }

    public function getPriority(): int
    {
        return static::PRIORITY_LOW;
    }

    public function canBeUsed(): bool
    {
        return OsHelper::isWindows() && OsHelper::isWindowsSeven();
    }

    public function getRootDir(): string
    {
        return \dirname(__DIR__, 2) . '/bin/notifu';
    }

    public function getEmbeddedBinary(): string
    {
        return 'notifu.exe';
    }

    public function getExtraFiles(): array
    {
        return [];
    }

    protected function getCommandLineArguments(Notification $notification): array
    {
        $arguments = [
            '/m',
            $notification->getBody() ?? '',
        ];

        $title = $notification->getTitle();

        if (null !== $title && '' !== $title) {
            $arguments[] = '/p';
            $arguments[] = $title;
        }

        if ($notification->getIcon()) {
            $arguments[] = '/i';
            $arguments[] = $notification->getIcon();
        }

        return $arguments;
    }

    protected function launchProcess(Process $process): void
    {
        $process->start();
    }

    protected function handleExitCode(Process $process): bool
    {
        return true;
    }
}
