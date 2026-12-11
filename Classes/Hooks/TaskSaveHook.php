<?php

declare(strict_types=1);

namespace Aistea\PiplioBackend\Hooks;

use Aistea\PiplioBackend\Service\TaskCatalog;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Messaging\FlashMessage;
use TYPO3\CMS\Core\Messaging\FlashMessageService;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/** Warns the editor right after saving if the app will not receive a task. */
final class TaskSaveHook
{
    public function processDatamap_afterAllOperations(DataHandler $dataHandler): void
    {
        foreach (array_keys($dataHandler->datamap[TaskCatalog::TABLE] ?? []) as $id) {
            $uid = (int)($dataHandler->substNEWwithIDs[$id] ?? $id);
            $row = $uid > 0 ? BackendUtility::getRecord(TaskCatalog::TABLE, $uid) : null;
            if ($row === null) {
                continue;
            }
            $problem = GeneralUtility::makeInstance(TaskCatalog::class)->problem($row);
            if ($problem === null) {
                continue;
            }
            GeneralUtility::makeInstance(FlashMessageService::class)
                ->getMessageQueueByIdentifier()
                ->enqueue(GeneralUtility::makeInstance(
                    FlashMessage::class,
                    $problem . ' Bis dahin wird diese Aufgabe nicht an die App ausgeliefert.',
                    'Piplio-Aufgabe unvollständig',
                    ContextualFeedbackSeverity::WARNING,
                    // Command line imports have no session to keep the message in.
                    !Environment::isCli(),
                ));
        }
    }
}
