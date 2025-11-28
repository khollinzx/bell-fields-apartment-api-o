<?php
/* -----------------------------------------------------------------------------------
 * Copyright (c) 2024 Princeps Credit Systems Limited
 * -----------------------------------------------------------------------------------
 * This code is the property of Princeps Credit Systems Limited. Unauthorized copying,
 * sharing, or use of this code, via any medium, is strictly prohibited
 * without express permission from Princeps Credit Systems Limited.
 * -----------------------------------------------------------------------------------
 * @package    [USER SERVICE/USER]
 * @author     [COLLINS BENSON]
 * @license    Proprietary
 * @version    1.0.0
 * @link       https://www.princepscreditsystemslimited.com
 */

/* -----------------------------------------------------------------------------------
  * Copyright (c) 2024 Princeps Credit Systems Limited
  * -----------------------------------------------------------------------------------
  * This code is the property of Princeps Credit Systems Limited. Unauthorized copying,
  * sharing, or use of this code, via any medium, is strictly prohibited
  * without express permission from Princeps Credit Systems Limited.
  * -----------------------------------------------------------------------------------
  * @package    [USER SERVICE/USER]
  * @author     [COLLINS BENSON]
  * @license    Proprietary
  * @version    1.0.0
  * @link       https://www.princepscreditsystemslimited.com
  */

namespace App\Traits;
use App\Abstractions\AbstractClasses\DTOAbstract;
use App\Helpers\GenericServiceResponse;

trait DTOTrait
{
    /**
     *
     * @param \stdClass $data
     * @param object $dtoInstance
     * @return object
     */
    public static function transformJsonToObject(\stdClass $data, object $dtoInstance): object
    {
        # convert to an associative array
        $content = json_decode(json_encode($data), true);
        foreach($content as $key => $value) {
            if (property_exists($dtoInstance, $key)) {
                $dtoInstance->$key = $value;
            }
        }

        return $dtoInstance;
    }

    /**
     * @param array|null $values
     * @return DTOAbstract|GenericServiceResponse|DTOTrait|null
     */
    public static function transformArrayOfJsonToArrayOfObject(?array $values = null): ?self
    {
        $dto = null;
        if (! is_null($values)) {
            $dto = new self();
            foreach ($values as $key => $value) {
                if (property_exists($dto, $key)) {
                    $dto->$key = $value;
                }
            }
        }
        return $dto;
    }
}
