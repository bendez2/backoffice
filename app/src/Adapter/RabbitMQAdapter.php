<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */

namespace Adapter;

use Adapter\Interface\RabbitMQAdapterInterface;
use Application\Exception\EnvParameterNotFoundException;
use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;

class RabbitMQAdapter implements RabbitMQAdapterInterface
{
    public AMQPChannel $channel;

    private AMQPStreamConnection $connection;

    public function __construct()
    {
        $rabbitHost = getenv('RABBITMQ_HOST');

        if (!$rabbitHost) {
            throw new EnvParameterNotFoundException('Environment parameter RABBITMQ_HOST not found in .env-file.');
        }

        $rabbitPort = (int)getenv('RABBITMQ_PORT');

        $rabbitUser = getenv('RABBITMQ_USER');

        if (!$rabbitUser) {
            throw new EnvParameterNotFoundException('Environment parameter RABBITMQ_USER not found in .env-file.');
        }

        $rabbitPassword = getenv('RABBITMQ_PASSWORD');

        if (!$rabbitPassword) {
            throw new EnvParameterNotFoundException('Environment parameter RABBITMQ_PASSWORD not found in .env-file.');
        }

        $this->connection = new AMQPStreamConnection(
            host: $rabbitHost,
            port: $rabbitPort,
            user: $rabbitUser,
            password: $rabbitPassword
        );
        $this->channel = $this->connection->channel();
    }
}
