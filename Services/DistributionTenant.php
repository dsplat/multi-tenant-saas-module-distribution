<?php

declare(strict_types=1);

namespace MultiTenantSaas\Modules\Distribution\Services;

use MultiTenantSaas\Context\TenantContext;
use MultiTenantSaas\Exceptions\PermissionDeniedException;

/** 业务服务只接受入口已建立的租户，不从业务参数建立上下文。 */
final class DistributionTenant
{
    public static function requireCurrent(int|string $tenantId): void
    {
        TenantContext::assertTenantId($tenantId);

        if ((int) $tenantId <= 0 || TenantContext::getId() === null) {
            throw new PermissionDeniedException('tenant_context_invalid：业务服务需要有效租户上下文');
        }
    }
}
