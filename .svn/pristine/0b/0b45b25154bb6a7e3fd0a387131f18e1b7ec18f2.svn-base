<?php

namespace App\Enums;

class RoleCategoryEnum
{
    public const AERB = 1;
    public const BMWM_PCB = 2;
    public const PNDT_DMHO = 3;
    public const ESTABLISHMENT = 4;
    public const ACCREDITATION = 5;

    public static function getCategoryIdByRole($roles)
    {
        $roleCategories = [
            self::AERB => [
                "ROLE_CRM_LICENSE_WORKSPACE_AERB_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_AERB_ARCHIVE_VIEW",
                "ROLE_CRM_LICENSE_NOTIFICATION_AERB_CREATE",
                "ROLE_CRM_LICENSE_NOTIFICATION_AERB_PERFORMER_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_AERB_ADD_EDIT",
                "ROLE_CRM_LICENSE_WORKSPACE_AERB_APPROVE_REJECT",
                "ROLE_CRM_LICENSE_NOTIFICATION_AERB_REVIEWER_VIEW"
            ],
            self::BMWM_PCB => [
                "ROLE_CRM_LICENSE_WORKSPACE_BMWM_PCB_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_BMWM_PCB_ARCHIVE_VIEW",
                "ROLE_CRM_LICENSE_NOTIFICATION_BMWM_PCB_CREATE",
                "ROLE_CRM_LICENSE_NOTIFICATION_BMWM_PCB_PERFORMER_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_BMWM_PCB_ADD_EDIT",
                "ROLE_CRM_LICENSE_WORKSPACE_BMWM_PCB_APPROVE_REJECT",
                "ROLE_CRM_LICENSE_NOTIFICATION_BMWM_PCB_REVIEWER_VIEW"
            ],
            self::PNDT_DMHO => [
                "ROLE_CRM_LICENSE_WORKSPACE_PNDT_DMHO_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_PNDT_DMHO_ARCHIVE_VIEW",
                "ROLE_CRM_LICENSE_NOTIFICATION_PNDT_DMHO_CREATE",
                "ROLE_CRM_LICENSE_NOTIFICATION_PNDT_DMHO_PERFORMER_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_PNDT_DMHO_ADD_EDIT",
                "ROLE_CRM_LICENSE_WORKSPACE_PNDT_DMHO_APPROVE_REJECT",
                "ROLE_CRM_LICENSE_NOTIFICATION_PNDT_DMHO_REVIEWER_VIEW"
            ],
            self::ESTABLISHMENT => [
                "ROLE_CRM_LICENSE_WORKSPACE_ESTABLISHMENT_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_ESTABLISHMENT_ARCHIVE_VIEW",
                "ROLE_CRM_LICENSE_NOTIFICATION_ESTABLISHMENT_CREATE",
                "ROLE_CRM_LICENSE_NOTIFICATION_ESTABLISHMENT_PERFORMER_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_ESTABLISHMENT_ADD_EDIT",
                "ROLE_CRM_LICENSE_WORKSPACE_ESTABLISHMENT_APPROVE_REJECT",
                "ROLE_CRM_LICENSE_NOTIFICATION_ESTABLISHMENT_REVIEWER_VIEW"
            ],
            self::ACCREDITATION => [
                "ROLE_CRM_LICENSE_WORKSPACE_ACCREDITATION_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_ACCREDITATION_ARCHIVE_VIEW",
                "ROLE_CRM_LICENSE_NOTIFICATION_ACCREDITATION_CREATE",
                "ROLE_CRM_LICENSE_NOTIFICATION_ACCREDITATION_PERFORMER_VIEW",
                "ROLE_CRM_LICENSE_WORKSPACE_ACCREDITATION_ADD_EDIT",
                "ROLE_CRM_LICENSE_WORKSPACE_ACCREDITATION_APPROVE_REJECT",
                "ROLE_CRM_LICENSE_NOTIFICATION_ACCREDITATION_REVIEWER_VIEW"
            ],
        ];
        return self::getCategoryIds($roles, $roleCategories);        
    }
    public static function getReviewerNotificationCategoryIds($roles)
    {
        $roleCategories = [
            self::AERB => ["ROLE_CRM_LICENSE_NOTIFICATION_AERB_REVIEWER_VIEW"],
            self::PNDT_DMHO => ["ROLE_CRM_LICENSE_NOTIFICATION_PNDT_DMHO_REVIEWER_VIEW"],
            self::BMWM_PCB => ["ROLE_CRM_LICENSE_NOTIFICATION_BMWM_PCB_REVIEWER_VIEW"],
            self::ESTABLISHMENT => ["ROLE_CRM_LICENSE_NOTIFICATION_ESTABLISHMENT_REVIEWER_VIEW"],
            self::ACCREDITATION => ["ROLE_CRM_LICENSE_NOTIFICATION_ACCREDITATION_REVIEWER_VIEW"],
        ];
        return self::getCategoryIds($roles, $roleCategories);        
    }

    public static function getReviewerRoleWiseCategory($roles)
    {
        $roleCategories = [
            self::AERB => ["ROLE_CRM_LICENSE_WORKSPACE_AERB_VIEW"],
            self::PNDT_DMHO => ["ROLE_CRM_LICENSE_WORKSPACE_PNDT_DMHO_VIEW"],
            self::BMWM_PCB => ["ROLE_CRM_LICENSE_WORKSPACE_BMWM_PCB_VIEW"],
            self::ESTABLISHMENT => ["ROLE_CRM_LICENSE_WORKSPACE_ESTABLISHMENT_VIEW"],
            self::ACCREDITATION => ["ROLE_CRM_LICENSE_WORKSPACE_ACCREDITATION_VIEW"],
        ];
        return self::getCategoryIds($roles, $roleCategories);        
    }
    public static function listNotificationRoles($roles)
    {
        $roleCategories = [
            self::AERB => ["ROLE_CRM_LICENSE_NOTIFICATION_AERB_PERFORMER_VIEW", "ROLE_CRM_LICENSE_NOTIFICATION_AERB_REVIEWER_VIEW"],
            self::BMWM_PCB => ["ROLE_CRM_LICENSE_NOTIFICATION_BMWM_PCB_PERFORMER_VIEW", "ROLE_CRM_LICENSE_NOTIFICATION_BMWM_PCB_REVIEWER_VIEW"],
            self::PNDT_DMHO => ["ROLE_CRM_LICENSE_NOTIFICATION_PNDT_DMHO_PERFORMER_VIEW", "ROLE_CRM_LICENSE_NOTIFICATION_PNDT_DMHO_REVIEWER_VIEW"],
            self::ESTABLISHMENT => ["ROLE_CRM_LICENSE_NOTIFICATION_ESTABLISHMENT_PERFORMER_VIEW", "ROLE_CRM_LICENSE_NOTIFICATION_ESTABLISHMENT_REVIEWER_VIEW"],
            self::ACCREDITATION => ["ROLE_CRM_LICENSE_NOTIFICATION_ACCREDITATION_PERFORMER_VIEW", "ROLE_CRM_LICENSE_NOTIFICATION_ACCREDITATION_REVIEWER_VIEW"],
        ];
        return self::getCategoryIds($roles, $roleCategories);        
    }
    public static function getCategoryIds($roles, $roleCategories){
        $categoryIds = [];
        foreach ($roles as $role) {
            foreach ($roleCategories as $categoryId => $categoryRoles) {
                if (in_array($role, $categoryRoles)) {
                    $categoryIds[] = $categoryId;
                }
            }
        }
        return array_unique($categoryIds);
    }
}
