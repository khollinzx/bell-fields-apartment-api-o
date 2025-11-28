<?php

namespace App\Abstractions\Implementations\AccessControlManagement;

use App\Abstractions\AbstractClasses\AccessControlManagementAbstract;
//use App\Models\Admin;
//use App\Models\AdminCustomSideMenu;
//use App\Models\AdminResource;
//use App\Models\Department;
//use App\Models\DepartmentMetric;
//use App\Models\DepartmentResource;
//use App\Models\DepartmentSideMenu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccessControlManagementService extends AccessControlManagementAbstract
{
//
//    /**
//     * @param int $departmentId
//     * @return array
//     */
//    public function getResourcesByDepartmentId(int $departmentId): array
//    {
//        try {
//            return DepartmentResource::repo()->queryRecordByAttributes(['department_id' => $departmentId]);
//        } catch (\Exception $exception) {
//            Log::error($exception->getMessage());
//            return [];
//        }
//    }
//
//    /**
//     * @param Model $model
//     * @param array $payload
//     * @return void
//     */
//    public function assignResourceToDepartment(Model $model, array $payload): void
//    {
//        try {
//            # extract resourceIds
//            # scan through and delete the unselected ids on the payloads
//            DepartmentResource::repo()->scanThroughAndDeleteUnselectedResourceIds($model->getId(), array_column($payload, 'resourceId'));
//            # create the new selected resources
//            DepartmentResource::repo()->initialiseNewDepartmentResource($model->getId(), $payload);
//        } catch (\Exception $exception) {Log::error($exception->getMessage());}
//    }
//
//
//    /**
//     * @param int $adminId
//     * @return array
//     */
//    public function getAdminResourcesByAdminId(int $adminId): array
//    {
//        try {
//            return AdminResource::repo()->queryRecordByAttributes(['admin_id' => $adminId]);
//        } catch (\Exception $exception) {
//            Log::error($exception->getMessage());
//            return [];
//        }
//    }
//
//    /**
//     * @param Admin $admin
//     * @param Department $department
//     * @param array $payload
//     * @return void
//     */
//    public function assignResourceToAdminDepartment(Admin $admin, Department $department, array $payload): void
//    {
//        try {
//            DB::transaction(function () use ($admin, $department, $payload) {
//                # extract resourceIds
//                # scan through and delete the unselected ids on the payloads
//                AdminResource::repo()->scanThroughAndDeleteUnselectedAdminResourceIds($admin->getId(), array_column($payload, 'resourceId'));
//                # create the new selected resources
//                AdminResource::repo()->createNewDepartmentAdminResource($admin->getId(), $department->getId(), $payload);
//            });
//        } catch (\Exception $exception) {Log::error($exception->getMessage());}
//    }
//
//    /**
//     * @param Admin $admin
//     * @param Department $department
//     * @param array $payload
//     * @return void
//     */
//    public function assignCustomSideMenus(Admin $admin, Department $department, array $payload): void
//    {
//        try {
//            DB::transaction(function () use ($admin, $department, $payload) {
//                # extract resourceIds
//                # scan through and delete the unselected ids on the payloads
//                AdminCustomSideMenu::repo()->scanThroughAndDeleteUnselectedSideMenuIds($admin->getId(), array_column($payload, 'sideMenuId'));
//                # create the new selected resources
//                AdminCustomSideMenu::repo()->assignNewCustomSideMenus($admin->getId(), $department->getId(), $payload);
//            });
//        } catch (\Exception $exception) {Log::error($exception->getMessage());}
//    }
//
//    /**
//     * @param int $departmentId
//     * @return array
//     */
//    public function getMetricsByDepartmentId(int $departmentId): array
//    {
//        try {
//            return DepartmentMetric::repo()->queryRecordByAttributes(['department_id' => $departmentId]);
//        } catch (\Exception $exception) {
//            Log::error($exception->getMessage());
//            return [];
//        }
//    }
//
//    /**
//     * @param Model $model
//     * @param array $payload
//     * @return void
//     */
//    public function assignMetricToDepartment(Model $model, array $payload): void
//    {
//        try {
//            # extract resourceIds
//            # scan through and delete the unselected ids on the payloads
//            DepartmentMetric::repo()->scanThroughAndDeleteUnselectedAdminMetricIds($model->getId(), array_column($payload, 'metricId'));
//            # create the new selected resources
//            DepartmentMetric::repo()->createNewDepartmentMetrics($model->getId(), $payload);
//        } catch (\Exception $exception) {Log::error($exception->getMessage());}
//    }
//
//    /**
//     * @param Department|Model $model
//     * @param array $payload
//     * @return void
//     */
//    public function assignSideMenusToDepartment(Department|Model $model, array $payload): void
//    {
//        try {
//            # extract resourceIds
//            # scan through and delete the unselected ids on the payloads
//            DepartmentSideMenu::repo()->scanThroughAndDeleteUnselectedSideMenuIds($model->getId(), array_column($payload, 'sideMenuId'));
//            # create the new selected resources
//            DepartmentSideMenu::repo()->createNewDepartmentSideMenus($model->getId(), $payload);
//        } catch (\Exception $exception) {Log::error($exception->getMessage());}
//    }

}
