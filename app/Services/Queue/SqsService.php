<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Queue;

use Aws\Sqs\SqsClient;
use Aws\Exception\AwsException;

class SqsService
{
    public $maxNumberOfMessages = 1;
    public $maxNumberOfBulkMessages = 10;
    
    /**
     * Queue endpoint
     * @var string
     */
    public $queueUrl;

    /**
     * Api key
     * @var string
     */
    private $key;
    
    /**
     * Api secret
     * @var string
     */
    private $secret;
    
    /**
     * Api client
     * @var mixed
     */
    private $client;
    
    /**
     * Default params
     * @var array
     */
    private $params;

    /**
     * @param array $config
     */
    public function __construct(array $config)
    {
        $this->client = SqsClient::factory([
            'credentials' => [
                'key' => $config['key'],
                'secret' => $config['secret'],
            ],
            'region' => $config['region'],
            'queueUrl' => $config['queueUrl'],
            'version' => $config['version'],
        ]);
        $this->queueUrl = $config['queueUrl'];
        $this->key = $config['key'];
        $this->secret = $config['secret'];
    }

    /**
     * @param string $message
     * @param array $params
     * @return bool
     */
    public function sendFifoMessage(string $message, array $params = []): bool
    {
        $this->params = array_merge([
            'MessageGroupId' => 'messages',
            'MessageDeduplicationId' => 'messages-'.$message,
            'MessageBody' => $message,
            'QueueUrl' => $this->queueUrl,
        ], $params);

        try {
            $this->client->sendMessage($this->params);
            return true;
        } catch (AwsException $e) {
            return false;
        }
    }
    
    /**
     * @param string|null $queueUrl
     * @return bool
     */
    public function purgeQueue(string|null $queueUrl): bool
    {
        try {
            $queueUrl = !$queueUrl ? $this->queueUrl : $queueUrl;
            $this->client->purgeQueue(['QueueUrl' => $queueUrl]);
            return true;
        } catch (AwsException $e) {
            return false;
        }
    }
    
    /**
     * @param array $data
     * @param string $queueUrl
     * @return bool
     */
    public function deleteMessage(array $data, string $queueUrl = null): bool
    {
        try {
            if (!isset($data['ReceiptHandle'])) {
                return false;
            }
            $queueUrl = !$queueUrl ? $this->queueUrl : $queueUrl;
            $this->client->deleteMessage([
                'QueueUrl' => $queueUrl,
                'ReceiptHandle' => $data['ReceiptHandle']
            ]);
            return true;
        } catch (AwsException $e) {
            return false;
        }
    }
    
    /**
     * @param string $queueUrl
     * @return array
     */
    public function readMessage(string $queueUrl = null): array
    {
        try {
            $queueUrl = !$queueUrl ? $this->queueUrl : $queueUrl;
            $result = $this->client->receiveMessage(array(
                'MaxNumberOfMessages' => $this->maxNumberOfMessages,
                'MessageAttributeNames' => ['All'],
                'QueueUrl' => $queueUrl,
            ));
            if (!empty($result->get('Messages'))) {
                $messages = $result->get('Messages');
                return reset($messages);
            }
        } catch (AwsException $e) {
            return [];
        }
        return [];
    }
    
    /**
     * @param string $queueUrl
     * @return array
     */
    public function readMessages(string $queueUrl = null): array
    {
        try {
            $queueUrl = !$queueUrl ? $this->queueUrl : $queueUrl;
            $result = $this->client->receiveMessage(array(
                'MaxNumberOfMessages' => $this->maxNumberOfBulkMessages,
                'MessageAttributeNames' => ['All'],
                'QueueUrl' => $queueUrl,
            ));

            if (!empty($result->get('Messages'))) {
                return $result->get('Messages');
            }
        } catch (AwsException $e) {
            return [];
        }
        return [];
    }
}
