<?php

namespace nediam\PhraseAppBundle\Tests\Fixtures;

use GuzzleHttp\Psr7\BufferStream;
use nediam\PhraseApp\PhraseAppClient;

/**
 * Answers like the "locale.download" call, without a network connection
 */
class FakePhraseAppClient extends PhraseAppClient
{
    public function request($name, array $args = [])
    {
        $stream = new BufferStream();
        $stream->write(json_encode([$args['tag'] . '.title' => $args['id'] . ' title']));

        return ['text' => $stream];
    }
}
