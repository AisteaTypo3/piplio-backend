<?php

declare(strict_types=1);

namespace Aistea\PiplioBackend\Service;

use TYPO3\CMS\Core\Core\Environment;

/** Publishes the locally generated voice pack; no AI model runs on the webserver. */
final class VoiceManifestService
{
    public function getClips(): array
    {
        $directory = Environment::getPublicPath() . '/fileadmin/piplio-voice/';
        $manifest = $directory . 'manifest.json';
        if (!is_file($manifest) || !is_readable($manifest) || filesize($manifest) > 16 * 1024 * 1024) {
            return [];
        }
        $payload = json_decode((string)file_get_contents($manifest), true);
        if (!is_array($payload) || !is_array($payload['clips'] ?? null) || count($payload['clips']) > 50000) {
            return [];
        }
        $clips = [];
        foreach ($payload['clips'] as $clip) {
            if (!is_array($clip) || !is_string($clip['text'] ?? null)
                || trim($clip['text']) === '' || mb_strlen($clip['text']) > 2000
                || !is_string($clip['version'] ?? null)
                || preg_match('/^[a-f0-9]{64}$/D', $clip['version']) !== 1
                || ($clip['file'] ?? null) !== $clip['version'] . '.m4a'
                || !is_file($directory . $clip['file'])) {
                continue;
            }
            $clips[] = [
                'text' => $clip['text'],
                'url' => '/fileadmin/piplio-voice/' . $clip['file'],
                'version' => $clip['version'],
            ];
        }
        return $clips;
    }
}
