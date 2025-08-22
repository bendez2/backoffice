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

namespace Common\Constants;

use Hyperf\Constants\AbstractConstants;
use Hyperf\Constants\Annotation\Constants;

#[Constants]
class TariffService extends AbstractConstants
{
    const PREDRIVE = 'predrive';
    const POSTDRIVE = 'postdrive';
    const PRESHIFT = 'preshift';
    const POSTSHIFT = 'postshift';
}