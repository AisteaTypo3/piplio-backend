<?php

declare(strict_types=1);

namespace Aistea\PiplioBackend\Middleware;

use Aistea\PiplioBackend\Service\TaskCatalog;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Http\JsonResponse;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * /api/piplio/tasks: content of topics maintained in TYPO3.
 * /api/piplio/content-version: changes whenever any app content changes.
 */
final class ContentApiMiddleware implements MiddlewareInterface
{
    private const TASKS_PATH = '/api/piplio/tasks';
    private const VERSION_PATH = '/api/piplio/content-version';
    private const CONTENT_TABLES = [
        'tx_pipliobackend_word',
        'tx_pipliobackend_package',
        'tx_pipliobackend_topic',
        'tx_pipliobackend_badge',
        TaskCatalog::TABLE,
    ];

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $path = rtrim($request->getUri()->getPath(), '/');
        if ($path !== self::TASKS_PATH && $path !== self::VERSION_PATH) {
            return $handler->handle($request);
        }
        if (strtoupper($request->getMethod()) === 'OPTIONS') {
            return $this->json(['ok' => true]);
        }
        if (!$this->isAuthorized($request)) {
            return $this->json(['error' => 'Unauthorized.'], 401);
        }

        if ($path === self::VERSION_PATH) {
            return $this->json(['version' => $this->contentVersion()]);
        }

        $version = $request->getQueryParams()['appVersion'] ?? '';
        $supported = is_string($version)
            && preg_match('/^\d+(\.\d+){0,2}$/', $version) === 1;

        return $this->json(['topics' => $supported ? $this->topics($version) : []]);
    }

    private function topics(string $appVersion): array
    {
        if (version_compare($appVersion, TaskCatalog::MIN_APP_VERSION, '<')) {
            return [];
        }
        $qb = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable('tx_pipliobackend_topic');
        $rows = $qb->select('uid', 'topic_id', 'format', 'min_app_version', 'task_instruction', 'task_hint', 'task_explanation', 'number_min', 'number_max', 'help_share')
            ->from('tx_pipliobackend_topic')
            ->where($qb->expr()->in('format', $qb->createNamedParameter(TaskCatalog::FORMATS, Connection::PARAM_STR_ARRAY)))
            ->executeQuery()
            ->fetchAllAssociative();
        $rows = array_values(array_filter($rows, static fn(array $row): bool => $row['min_app_version'] === ''
            || version_compare($appVersion, (string)$row['min_app_version'], '>=')));

        $tasks = GeneralUtility::makeInstance(TaskCatalog::class)
            ->tasksForTopics(array_column($rows, 'format', 'uid'));

        return array_map(static fn(array $row): array => [
            'id' => (string)$row['topic_id'],
            'format' => (string)$row['format'],
            'instruction' => (string)$row['task_instruction'],
            'hint' => (string)$row['task_hint'],
            'explanation' => (string)$row['task_explanation'],
            'numberMin' => (int)$row['number_min'],
            'numberMax' => (int)$row['number_max'],
            'helpShare' => (int)$row['help_share'],
            'tasks' => $tasks[(int)$row['uid']] ?? [],
        ], $rows);
    }

    private function contentVersion(): string
    {
        $parts = [];
        foreach (self::CONTENT_TABLES as $table) {
            // Deleted and hidden rows count too: both are changes the app must pick up.
            $qb = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($table);
            $qb->getRestrictions()->removeAll();
            $row = $qb->selectLiteral('COUNT(*) AS records', 'MAX(tstamp) AS changed', 'SUM(tstamp) AS checksum')
                ->from($table)
                ->executeQuery()
                ->fetchAssociative() ?: [];
            $parts[] = implode(':', $row);
        }

        return substr(hash('sha256', implode('|', $parts)), 0, 16);
    }

    private function isAuthorized(ServerRequestInterface $request): bool
    {
        try {
            $settings = GeneralUtility::makeInstance(ExtensionConfiguration::class)->get('piplio_backend');
        } catch (\Throwable) {
            return false;
        }
        $key = trim((string)($settings['apiKey'] ?? ''));
        if ($key === '') {
            return false;
        }
        $bearer = preg_match('/^\s*Bearer\s+(.+)\s*$/i', $request->getHeaderLine('Authorization'), $m) === 1 ? trim($m[1]) : '';

        return hash_equals($key, $bearer) || hash_equals($key, trim($request->getHeaderLine('X-Piplio-Api-Key')));
    }

    private function json(array $data, int $status = 200): JsonResponse
    {
        return (new JsonResponse($data, $status))
            ->withHeader('Cache-Control', 'no-store')
            ->withHeader('Access-Control-Allow-Origin', '*')
            ->withHeader('Access-Control-Allow-Methods', 'GET, OPTIONS')
            ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Piplio-Api-Key')
            ->withHeader('Access-Control-Max-Age', '86400');
    }
}
