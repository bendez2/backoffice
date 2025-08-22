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

namespace Infrastructure\Seeder;

use Hyperf\Di\Annotation\Inject;
use Adapter\Interface\MongoDBAdapterInterface;

class DatabaseSeeder
{
    #[Inject]
    private MongoDBAdapterInterface $mongoDbAdapter;

    public function run()
    {
        $this->seedContractorTypes();
        $this->seedPaymentTypes();
        $this->seedTariffPaymentTypes();
        $this->seedTariffs();
    }

    private function seedContractorTypes()
    {
        $collection = $this->mongoDbAdapter
        ->database
        ->selectCollection('contractor_types');

        $collection->insertMany([
            [
                'name' => 'satil',
                'title' => 'Сатил',
                'typeFor' => [''],
            ],
            [
                'name' => 'diler',
                'title' => 'Дилер',
                'typeFor' => ['satil'],
            ],
            [
                'name' => 'monocompany',
                'title' => 'Монокомпания',
                'typeFor' => ['satil'],
            ],
            [
                'name' => 'client',
                'title' => 'Заказчик',
                'typeFor' => ['diler'],
            ],
            [
                'name' => 'self',
                'title' => 'Собственное юр.лицо',
                'typeFor' => ['diler', 'monocompany'],
            ],
        ]);
    }

    private function seedPaymentTypes()
    {
        $collection = $this->mongoDbAdapter
        ->database
        ->selectCollection('payment_types');

        $collection->insertMany([
            ['name' => 'deposit', 'title' => 'Депозит'],
            ['name' => 'delay', 'title' => 'Отсрочка'],
        ]);
    }

    private function seedTariffPaymentTypes()
    {
        $collection = $this->mongoDbAdapter
        ->database
        ->selectCollection('tariff_payment_types');

        $collection->insertMany([
            ['name' => 'subscription_unlimited', 'title' => 'Абонетская плата Безлимит'],
            ['name' => 'subscription_plus_examination_fee', 'title' => 'Абонентская плата + Оплата за осмотр'],
            ['name' => 'employee_fee', 'title' => 'Оплата за сотрудника'],
            ['name' => 'examination_fee', 'title' => 'Оплата за осмотр'],
        ]);
    }

    private function seedTariffs()
    {
        $collection = $this->mongoDbAdapter
        ->database
        ->selectCollection('tariff_payment_types');

        $tariffPaymentTypes = $collection->find()->toArray();

        $paymentTypeMap = [];
        foreach ($tariffPaymentTypes as $type) {
            $paymentTypeMap[$type['name']] = ['id' => (string) $type['_id']];
        }

        $collection = $this->mongoDbAdapter
        ->database
        ->selectCollection('tariffs');

        $collection->insertMany([
            [
                'name' => 'online_med',
                'title' => 'Онлайн медосмотры',
                'paymentTypes' => [
                    $paymentTypeMap['subscription_unlimited'],
                    $paymentTypeMap['subscription_plus_examination_fee'],
                    $paymentTypeMap['employee_fee'],
                    $paymentTypeMap['examination_fee'],
                ],
                'services' => [
                    ['name' => 'predrive', 'title' => 'Предрейсовый'],
                    ['name' => 'postdrive', 'title' => 'Послерейсовый'],
                    ['name' => 'preshift', 'title' => 'Предсменный'],
                    ['name' => 'postshift', 'title' => 'Послесменный'],
                    ['name' => 'during_worktime', 'title' => 'В процессе раб. дня (смены)']
                ],
                'isMedicalAccreditationRequired' => true
            ],
            [
                'name' => 'offline_med',
                'title' => 'Очные медосмотры',
                'paymentTypes' => [
                    $paymentTypeMap['subscription_unlimited'],
                    $paymentTypeMap['subscription_plus_examination_fee'],
                    $paymentTypeMap['employee_fee'],
                    $paymentTypeMap['examination_fee'],
                ],
                'services' => [
                    ['name' => 'predrive', 'title' => 'Предрейсовый'],
                    ['name' => 'postdrive', 'title' => 'Послерейсовый'],
                    ['name' => 'preshift', 'title' => 'Предсменный'],
                    ['name' => 'postshift', 'title' => 'Послесменный'],
                    ['name' => 'during_worktime', 'title' => 'В процессе раб. дня (смены)']
                ],
                'isMedicalAccreditationRequired' => true
            ],
            [
                'name' => 'briefings',
                'title' => 'Инструктирование',
                'paymentTypes' => [
                    $paymentTypeMap['subscription_unlimited'],
                    $paymentTypeMap['employee_fee'],
                ],
                'services' => [
                    ['name' => 'predrive', 'title' => 'Предрейсовый'],
                    ['name' => 'postdrive', 'title' => 'Послерейсовый'],
                    ['name' => 'preshift', 'title' => 'Предсменный'],
                    ['name' => 'postshift', 'title' => 'Послесменный']
                ],
                'isMedicalAccreditationRequired' => false
            ],
        ]);
    }
}
