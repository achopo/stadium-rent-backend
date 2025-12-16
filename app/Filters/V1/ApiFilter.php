<?php

namespace App\Filters\V1;

use Illuminate\Http\Request;

class ApiFilter
{
    /**
     * Supported query parameters and their operators.
     * Override in subclasses.
     *
     * @var array
     */
    protected $safeParams = [];

    /**
     * Map API column names to database column names.
     * Override in subclasses.
     *
     * @var array
     */
    protected $columnMap = [];

    /**
     * Map operator shortcuts to SQL operators.
     *
     * @var array
     */
    protected $operatorMap = [
        'eq' => '=',
        'lt' => '<',
        'lte' => '<=',
        'gt' => '>',
        'gte' => '>=',
        'ne' => '!=',
        'like' => 'like',
    ];

    /**
     * Transform request query parameters into Eloquent where clauses.
     *
     * @param Request $request
     * @return array
     */
    public function transform(Request $request): array
    {
        $eloQuery = [];

        foreach ($this->safeParams as $param => $operators) {
            $query = $request->query($param);

            if (!isset($query)) {
                continue;
            }

            // Map API param name to database column name
            $column = $this->columnMap[$param] ?? $param;

            foreach ($operators as $operator) {
                if (isset($query[$operator])) {
                    $value = $query[$operator];

                    // Handle 'like' operator - wrap value with wildcards
                    if ($operator === 'like') {
                        $value = '%' . $value . '%';
                    }

                    $eloQuery[] = [$column, $this->operatorMap[$operator], $value];
                }
            }
        }

        return $eloQuery;
    }
}
