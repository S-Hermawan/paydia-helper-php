<?php

if (!function_exists('kibana_log')) {
    /**
     * Write a structured log message as one JSON line to stdout.
     *
     * Requires this function to be called from a CodeIgniter 3 context.
     *
     * @param string $topic
     * @param array  $content
     * @return void
     */
    function kibana_log($topic = '', $content = array())
    {
        $CI =& get_instance();
        $topic = strtolower(str_replace(' ', '_', $topic ?? ''));
        $followId = $CI->xFollowId ?? null;
        $message = array();

        if ($followId !== null) {
            $message['x-follow-id'] = $followId;
        }
        $message['topic'] = $topic;
        if (is_array($content)) {
            $message = array_merge($message, $content);
        }

        $jsonMessage = json_encode($message, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($jsonMessage === false) {
            $jsonMessage = json_encode(array(
                'x-follow-id' => $followId,
                'topic' => $topic,
                'error' => 'json_encode_failed'
            ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        $stdout = defined('STDOUT') ? STDOUT : fopen('php://stdout', 'w');
        fwrite($stdout, $jsonMessage . PHP_EOL);
    }
}
