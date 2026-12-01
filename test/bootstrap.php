<?php
/*
 * Sylphen Data Bridge for OpenDXP
 * Copyright (c) Sylphen GmbH & Co. KG — https://sylphen.com
 * Based on Blackbit Data Director — Copyright (c) Blackbit digital Commerce GmbH
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

// Load this checkout before the application autoload, which points at the installed package.
require dirname(__DIR__).'/Controller/AdminerController.php';
require dirname(__DIR__).'/vendor/autoload.php';
