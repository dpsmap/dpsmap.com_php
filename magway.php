<?php
/**
 * DPS Map - Magway Region Map
 * Part of DPS Map MPA Migration & Modularization
 * Last Modified: 25th Sept 2026 by Caleb Jawa Hkun
 */

$docRoot = $_SERVER['DOCUMENT_ROOT'] ?: __DIR__ . '/..';
$regionKey = 'magway';
$activeNav = 'maps';

// Dynamic Footer Credit Configuration
$footerDeveloper  = "Aye Aye Moe";
$footerDevDate    = "10th Aug 2026";
$lastModifiedDate = "25th Sept 2026";
$lastModifiedBy   = "Caleb Jawa Hkun";

include $docRoot . '/components/region-template.php';
