<?php

namespace App\Abstractions\Interfaces;

use Closure;
use Illuminate\Http\Request;

interface AccessControlManagementInterface
{

    /**
     *
     * @return array
     */
    public function getResources(): array;

    /**
     * @return array
     */
    public function getDepartments(): array;

    /**
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public static function handleNormalUserAccessControl(Request $request, Closure $next): mixed;

    /**
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public static function handleStandardAdminAccessControlPrivilege(Request $request, Closure $next): mixed;
}
