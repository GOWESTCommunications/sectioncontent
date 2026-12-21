<?php
defined('TYPO3') or die();

/*
 * The plugin is cached. Up to TYPO3 10 this code read the setting ENABLECACHE from
 * $GLOBALS['TYPO3_CONF_VARS']['EXT']['extConf'], which TYPO3 no longer fills, so the setting never
 * had an effect and the plugin was always cached. This is kept as it was.
 */
\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'Sectioncontent',
    'Pi1',
    [
        \GoWest\Sectioncontent\Controller\TeaserController::class => 'index',
    ],
    []
);

// Constants
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScript('sectioncontent', 'constants', ' <INCLUDE_TYPOSCRIPT: source="FILE:EXT:sectioncontent/Configuration/TypoScript/constants.typoscript">');

// Setup     
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScript('sectioncontent', 'setup', ' <INCLUDE_TYPOSCRIPT: source="FILE:EXT:sectioncontent/Configuration/TypoScript/setup.typoscript">');
