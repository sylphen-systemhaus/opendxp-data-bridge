<?php
/*
 * Sylphen Data Bridge for OpenDXP
 * Copyright (c) Sylphen GmbH & Co. KG — https://sylphen.com
 * Based on Blackbit Data Director — Copyright (c) Blackbit digital Commerce GmbH
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

namespace InSquare\OpendxpProcessManagerBundle;

/**
 * No-op fallback when in-square/opendxp-process-manager-bundle is not installed.
 * Registered via the empty PSR-4 prefix ("": "lib/compat/") so Composer prefers the
 * real Process Manager trait when that package is installed; same idea as Blackbit's
 * empty-prefix fallback/.
 */
trait ExecutionTrait
{
    public static function initProcessManager($monitoringId, array $options = [])
    {
    }

    public static function getMonitoringItem()
    {
        return null;
    }
}
