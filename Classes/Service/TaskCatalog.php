<?php

declare(strict_types=1);

namespace Aistea\PiplioBackend\Service;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Resource\FileRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Tasks of topics whose content is maintained in TYPO3. The rules here decide both
 * what the API delivers and what the editor is warned about when saving.
 */
final class TaskCatalog
{
    public const TABLE = 'tx_pipliobackend_task';

    /** Topic formats the app can show. "minus" is generated from numbers and needs no task records. */
    public const FORMATS = ['choice', 'extension', 'minus', 'picture'];
    public const TASK_TYPES = ['choice', 'extension', 'picture'];

    /** First app version that understands these formats. */
    public const MIN_APP_VERSION = '1.2.0';

    /**
     * Why the app would not receive this record, or null if it is complete.
     */
    public function problem(array $row): ?string
    {
        $value = static fn(string $field): string => trim((string)($row[$field] ?? ''));

        switch ($value('type')) {
            case 'choice':
                if ($value('question') === '' || $value('answer') === '') {
                    return 'Frage und richtige Antwort sind erforderlich.';
                }
                $wrong = $this->lines($value('wrong_answers'));
                if ($wrong === []) {
                    return 'Mindestens eine falsche Antwort ist erforderlich.';
                }
                return in_array($value('answer'), $wrong, true)
                    ? 'Die richtige Antwort steht auch bei den falschen Antworten.'
                    : null;

            case 'extension':
                $singular = $value('singular');
                $plural = $value('plural');
                $letter = $value('letter');
                if (!in_array($value('article'), ['ein', 'eine'], true) || $singular === '' || $plural === '') {
                    return 'Begleiter, Einzahl und Mehrzahl sind erforderlich.';
                }
                if (!in_array($letter, ['d', 't'], true)
                    || mb_substr($singular, -1) !== $letter
                    || mb_substr($plural, mb_strlen($singular) - 1, 1) !== $letter) {
                    return 'Die Einzahl muss auf d oder t enden, und die Mehrzahl braucht denselben Buchstaben an derselben Stelle.';
                }
                return null;

            case 'picture':
                if ($value('question') === '') {
                    return 'Der Lesesatz ist erforderlich.';
                }
                // The columns hold the number of attached files.
                return (int)($row['image'] ?? 0) < 1 || (int)($row['wrong_images'] ?? 0) < 1
                    ? 'Ein richtiges und mindestens ein falsches Bild sind erforderlich.'
                    : null;
        }

        return 'Unbekannte Aufgabenart.';
    }

    /**
     * Deliverable tasks grouped by topic uid.
     *
     * @param array<int, string> $formats topic uid => topic format
     * @return array<int, list<array<string, mixed>>>
     */
    public function tasksForTopics(array $formats): array
    {
        if ($formats === []) {
            return [];
        }
        $qb = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable(self::TABLE);
        $rows = $qb->select('*')
            ->from(self::TABLE)
            ->where($qb->expr()->in('topic', $qb->createNamedParameter(array_keys($formats), Connection::PARAM_INT_ARRAY)))
            ->orderBy('uid')
            ->executeQuery()
            ->fetchAllAssociative();

        $result = [];
        foreach ($rows as $row) {
            $topic = (int)$row['topic'];
            if (($formats[$topic] ?? '') !== $row['type'] || $this->problem($row) !== null) {
                continue;
            }
            $result[$topic][] = $this->payload($row);
        }

        return $result;
    }

    private function payload(array $row): array
    {
        $payload = ['difficulty' => (string)$row['difficulty']];
        $fields = match ($row['type']) {
            'choice' => ['question' => 'question', 'answer' => 'answer', 'solvedText' => 'solved_text', 'hint' => 'hint', 'explanation' => 'explanation'],
            'extension' => ['article' => 'article', 'singular' => 'singular', 'plural' => 'plural', 'letter' => 'letter'],
            default => ['question' => 'question', 'hint' => 'hint', 'explanation' => 'explanation'],
        };
        foreach ($fields as $key => $column) {
            $payload[$key] = trim((string)($row[$column] ?? ''));
        }
        if ($row['type'] === 'choice') {
            $payload['wrong'] = $this->lines((string)$row['wrong_answers']);
        }
        if ($row['type'] === 'picture') {
            $payload['image'] = $this->imageUrls((int)$row['uid'], 'image')[0] ?? '';
            $payload['wrongImages'] = $this->imageUrls((int)$row['uid'], 'wrong_images');
        }

        return $payload;
    }

    /** @return list<string> */
    private function imageUrls(int $uid, string $field): array
    {
        $urls = [];
        foreach (GeneralUtility::makeInstance(FileRepository::class)->findByRelation(self::TABLE, $field, $uid) as $file) {
            $url = (string)$file->getPublicUrl();
            if ($url !== '') {
                $urls[] = $url;
            }
        }

        return $urls;
    }

    /** @return list<string> */
    private function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $value) ?: []), static fn(string $line): bool => $line !== ''));
    }
}
