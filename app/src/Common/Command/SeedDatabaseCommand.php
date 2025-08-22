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

namespace Common\Command;

use Psr\Container\ContainerInterface;
use Hyperf\Command\Command as HyperfCommand;
use Infrastructure\Seeder\DatabaseSeeder;

class SeedDatabaseCommand extends HyperfCommand
{
    protected $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
        parent::__construct('seed:database');
    }

    public function configure()
    {
        $this->setDescription('Seed all reference data into MongoDB.');
    }

    public function handle()
    {
        $seeder = new DatabaseSeeder();
        $seeder->run();
        $this->line('Database seeding successfully completed.');
    }
}