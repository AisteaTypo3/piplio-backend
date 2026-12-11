<?php

declare(strict_types=1);

namespace Aistea\PiplioBackend\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

/** Creates the topics of app version 1.2.0 and their words. Only adds what is missing. */
#[AsCommand(name: 'piplio:seed-tasks', description: 'Create the TYPO3-maintained Piplio topics and their initial content')]
class SeedTasksCommand extends Command
{
    private const TOPICS = [
        [
            'topic_id' => 'minus_zehner', 'package' => 'grade2_arithmetic100', 'format' => 'minus', 'sort_order' => 6,
            'title' => 'Minus mit Zehnern', 'subtitle' => 'Zehner bleiben, Einer abziehen', 'subject' => 'mathe',
        ],
        [
            'topic_id' => 'deutsch_verlaengern', 'package' => 'deutsch_rechtschreibung', 'format' => 'extension', 'sort_order' => 28,
            'title' => 'd oder t?', 'subtitle' => 'Wörter verlängern', 'subject' => 'deutsch',
            'task_instruction' => 'Setze d oder t ein.',
            'task_hint' => 'Sprich die Mehrzahl langsam und deutlich. Was hörst du?',
            'task_explanation' => 'Bei {plural} hörst du das {letter}. Deshalb schreibst du {singular} mit {letter}.',
        ],
        // Stays invisible in the app until it has at least one task with pictures.
        [
            'topic_id' => 'deutsch_lesen', 'package' => 'deutsch_1', 'format' => 'picture', 'sort_order' => 29,
            'title' => 'Lesen und verstehen', 'subtitle' => 'Welches Bild passt?', 'subject' => 'deutsch',
            'task_hint' => 'Lies den Satz noch einmal. Was passiert genau?',
        ],
    ];

    public function __construct(private readonly ConnectionPool $connectionPool)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $topics = $this->connectionPool->getConnectionForTable('tx_pipliobackend_topic');
        $packages = $this->connectionPool->getConnectionForTable('tx_pipliobackend_package');
        $now = time();

        foreach (self::TOPICS as $definition) {
            $id = $definition['topic_id'];
            // topic_id is unique, so a deleted record blocks the id as well.
            if ($topics->count('*', 'tx_pipliobackend_topic', ['topic_id' => $id]) > 0) {
                $output->writeln("<info>Topic {$id} exists, left unchanged.</info>");
            } else {
                $package = $packages->select(['uid', 'pid'], 'tx_pipliobackend_package', ['package_id' => $definition['package'], 'deleted' => 0])->fetchAssociative();
                if ($package === false) {
                    $output->writeln("<error>Package {$definition['package']} is missing, topic {$id} not created.</error>");
                    continue;
                }
                unset($definition['package']);
                $topics->insert('tx_pipliobackend_topic', $definition + [
                    'pid' => (int)$package['pid'], 'package' => (int)$package['uid'], 'color_key' => $id,
                    'min_app_version' => '1.2.0', 'crdate' => $now, 'tstamp' => $now,
                ]);
                $output->writeln("<info>✓ Created topic {$id}.</info>");
            }
        }

        $this->seedWords($output, $now);

        return Command::SUCCESS;
    }

    private function seedWords(OutputInterface $output, int $now): void
    {
        $topic = $this->connectionPool->getConnectionForTable('tx_pipliobackend_topic')
            ->select(['uid', 'pid'], 'tx_pipliobackend_topic', ['topic_id' => 'deutsch_verlaengern', 'deleted' => 0])
            ->fetchAssociative();
        if ($topic === false) {
            return;
        }
        $tasks = $this->connectionPool->getConnectionForTable('tx_pipliobackend_task');
        $file = new \SplFileObject(ExtensionManagementUtility::extPath('piplio_backend', 'Resources/Private/Data/extension_words.csv'));
        $added = 0;
        $header = null;
        while (!$file->eof()) {
            $row = $file->fgetcsv(';', '"', '');
            if (!is_array($row) || count($row) !== 4) {
                continue;
            }
            if ($header === null) {
                $header = $row;
                continue;
            }
            $word = array_combine($header, $row);
            // Deleted records count too, so a removed word does not come back.
            if ($tasks->count('*', 'tx_pipliobackend_task', ['topic' => (int)$topic['uid'], 'singular' => $word['singular']]) > 0) {
                continue;
            }
            $tasks->insert('tx_pipliobackend_task', $word + [
                'pid' => (int)$topic['pid'], 'topic' => (int)$topic['uid'], 'type' => 'extension',
                'crdate' => $now, 'tstamp' => $now,
            ]);
            $added++;
        }
        $output->writeln("<info>✓ Added {$added} d/t words.</info>");
    }
}
