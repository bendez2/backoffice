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

use Adapter\Interface\MongoDBAdapterInterface;
use Application\Exception\EnvParameterNotFoundException;
use MongoDB\Client;
use MongoDB\Database;

class MongoDBAdapter implements MongoDBAdapterInterface
{
    public Database $database;

    private Client $client;

    public function __construct()
    {
        $uri = 'mongodb://' . env('MONGODB_USER') . ':' . env('MONGODB_PASSWORD') . '@' . env('MONGODB_HOST') . ':' . env('MONGODB_PORT') . '/';

        $this->client = new Client($uri);

        $databaseName = env('MONGODB_DATABASE');

        if (!$databaseName) {
            throw new EnvParameterNotFoundException('Environment parameter MONGODB_DATABASE not found in .env-file');
        }

        $this->database = $this->client->selectDatabase($databaseName);
    }
}
