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
return [
    'notFound' => 'Запись не найдена',
    'requisitesNotFound' => 'Банковские реквизиты не найдены',
    'incorrectStatus' => 'Некорректный статус',
    'nameRequisitesAlreadyTaken' => 'Наименование реквизитов должно быть уникальным',
    'validationError' => [
        'required' => 'Поле :attribute обязательно для заполнения.',
        'string' => 'Поле :attribute должно быть строкой.',
        'boolean' => 'Поле :attribute должно быть булевым.',
        'date' => 'Поле :attribute должно быть датой.',
    ],
    'bankRequisites' => [
        'id' => 'Идентификатор',
        'bic' => 'БИК',
        'corset' => 'корреспондентский счет',
        'bankAccount' => 'банковский счет',
        'bankName' => 'название банка',
        'organizationUuid' => 'организация',
        'isDefault' => 'по умолчанию',
        'isActive' => 'активный',
    ],
    'status' => [
        'id' => 'Идентификатор',
        'name' => 'Наименование',
        'title' => 'Название в титуле',
    ],
    'organization' => [
        'organizationType' => 'организационная форма',
        'inn' => 'ИНН',
        'kpp' => 'КПП',
        'registrationCountry' => 'страна',
        'organizationShortName' => 'сокращенное наименование организации',
        'organizationFullName' => 'полное наименование организации',
        'ogrn' => 'ОГРН',
        'okpo' => 'ОКПО',
        'oktmo' => 'ОКТМО',
        'isActive' => 'статус организации',
        'dateOfStateRegistration' => 'дата государственной регистрации',
        'generalDirector' => 'генеральный директор',
        'legalAddress' => 'юридический адрес',
        'postalAddress' => 'почтовый адрес',
        'contactPerson' => 'контактное лицо',
        'contactPhone' => 'телефон',
        'contactEmail' => 'электронная почта',
        'legalAddress.addressFullName' => 'юридический адрес',
        'postalAddress.addressFullName' => 'почтовый адрес',
    ],
    'exceptions' => [
        'requiredFieldMissing' => 'Отсутствует обязательное поле :fieldName',
        'invalidFieldType' => 'Некорректный тип поля :fieldName. Ожидалось :typeExpected, получено :typeActual',
        'invalidFieldValue' => 'Некорректное значение для поля :fieldName',
        'fieldValueNotUnique' => 'Значение поля :fieldName должно быть уникальным',
        'invalidRequestParamType' => 'Тип параметра во входящем запросе :param некорректен. Ожидалось: :typeExpected, получено: :typeActual',
        'invalidRequestParamValue' => 'Значение параметра во входящем запросе :param некорректно. Ожидалось: :valueExpected, получено: :valueActual',
        'EntityDublicated' => 'Объект :entity с такими данными уже существует в базе данных',
        'medicalAccreditationExpired' => 'Истек срок действия документа медицинской аккредитации',
        'MedicalAccreditationNotActivated' => 'Документ медицинской аккредитации ещё не вступил в действие',
        'medicalAccreditationWrongPeriod' => 'Некорректный период действия документа медицинской аккредитации',
        'contractExpired' => 'Контракт #:contractNumber с датой окончания :dateEnd недействительный',
        'contractWrongPeriod' => 'Некорректный период действия договора',
        'notAllowedFieldValue' => 'Некорректное значение :value для поля :fieldName',
        'notAllowedFieldValues' => 'Для поля :fieldName указаны некорректные значения',
        'dbFailureItemNotFound' => 'Элемент :element (ID :elementId) коллекции :collection не найден в базе данных',
        'dbUpdateOperationFailure' => 'Не удалось обновить коллекцию :collection (ID :elementId) в базе данных',
        'dbInsertOperationFailure' => 'Не удалось добавить элемент в коллекцию :collection базы данных',
        'unableToRemoveOrganization' => 'Невозможно удалить организацию :organizationId до деактивации',
        'invalidOrganizationStateChanging' => 'Невозможно изменить статус организации из :currentState в :newState',
        'invalidRelationStateChanging' => 'Невозможно изменить статус взаимосвязи из :currentState в :newState',
        'CannotRequestAgreementApprovalForInactiveContract' => 'Невозможно отправить на подтверждение дополнительное соглашение для контракта не в статусе "Действующий"',
        'forbiddenContractorChangesException' => 'Невозможно сохранить изменения в документе :document ID :documentId',
        'fieldNotAllowed' => 'Поле :fieldName недопустимо для объекта типа :objectType',
        'relationDublicated' => 'Связь между контрагентами уже создана',
        'wrongSatilRelation' => 'Неверно выбрана связь организации Дилера :dilerId с организацией Сатила :satiRelationId',
        'invalidSatilContractState' => 'Договор между Сатилом и Дилером должен находиться в действующем статусе',
        'organizationDublicated' => 'Организация с ИНН :inn и КПП :kpp уже зарегистрирована',
        'invalidContractId' => 'Контракт с указанным ID :contractId не найден',
    ],
    'organizationState' => [
        'activeTitle' => "Активный",
        'deactivatedTitle' => "Неактивный",
        'initialTitle' => "Неактивный"
    ],
    'documentState' => [
        'activeTitle' => "Действует",
        'pendingTitle' => "На подтверждении",
        'expiredTitle' => "Просрочен",
        'initialTitle' => "Неактивный",
        'suspendedTitle' => "Приостановлен",
        'rejectedTitle' => "Отклонен"
    ],
];
