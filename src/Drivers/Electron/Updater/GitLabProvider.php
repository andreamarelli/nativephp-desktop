<?php

namespace Native\Desktop\Drivers\Electron\Updater;

use Native\Desktop\Drivers\Electron\Updater\Contracts\Updater;

class GitLabProvider implements Updater
{
    public function __construct(protected array $config) {}

    public function environmentVariables(): array
    {
        return [
            'GITLAB_RELEASE_TOKEN' => $this->config['token'],
        ];
    }

    public function builderOptions(): array
    {
        $options = [
            'provider' => 'gitlab',
            'host' => $this->config['host'],
            'projectId' => $this->config['projectId'],
            'vPrefixedTagName' => $this->config['vPrefixedTagName'],
            'channel' => $this->config['channel'],
        ];

        if ($this->config['private'] === true && ! empty($this->config['autoupdate_token'])) {
            $options['token'] = $this->config['autoupdate_token'];
        }

        return $options;
    }
}
