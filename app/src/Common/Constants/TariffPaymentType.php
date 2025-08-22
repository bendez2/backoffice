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
class TariffPaymentType extends AbstractConstants
{
    const SUBSCRIPTION_UNLIM = 'subscription_unlimited';
    const SUBSCRIPTION_EXAM_FEE = 'subscription_plus_examination_fee';
    const EMPLOYEE_FEE = 'employee_fee';
    const EXAM_FEE = 'examination_fee';
}