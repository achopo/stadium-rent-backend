<?php

namespace App\Filters\V1;

class StadiumFilter extends ApiFilter
{
    /**
     * Supported query parameters and their allowed operators.
     *
     * @var array
     */
    protected $safeParams = [
        'name' => ['eq', 'like'],
        'matricule' => ['eq'],
        'numberPlayers' => ['eq', 'gt', 'gte', 'lt', 'lte'],
        'pricePerHour' => ['eq', 'gt', 'gte', 'lt', 'lte'],
        'surfaceType' => ['eq'],
        'city' => ['eq'],
        'ownerUserId' => ['eq'],
    ];

    /**
     * Map API camelCase names to database snake_case columns.
     *
     * @var array
     */
    protected $columnMap = [
        'numberPlayers' => 'number_players',
        'pricePerHour' => 'price_per_hour',
        'surfaceType' => 'surface_type',
        'ownerUserId' => 'owner_user_id',
    ];
}
