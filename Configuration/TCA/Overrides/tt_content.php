<?php

defined('TYPO3') or die();

// Moved here from ext_tables.php for TYPO3 11: TCA changes belong into TCA/Overrides so they are
// part of the cached TCA (backend and frontend alike). Plugin signature stays "sectioncontent_pi1".
(static function (): void {
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
        'Sectioncontent',
        'Pi1',
        'Sectioncontent'
    );

    $pluginSignature = 'sectioncontent_pi1';

    $GLOBALS['TCA']['tt_content']['types']['list']['subtypes_excludelist'][$pluginSignature] = 'layout,select_key,pages,recursive';
    $GLOBALS['TCA']['tt_content']['types']['list']['subtypes_addlist'][$pluginSignature] = 'pi_flexform';

    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
        $pluginSignature,
        'FILE:EXT:sectioncontent/Configuration/FlexForms/flexform_teaser.xml'
    );
})();
