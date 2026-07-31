<?php

declare(strict_types=1);

namespace common\jobs;

use common\contracts\Sms\SmsSenderInterface;
use Yii;
use yii\base\BaseObject;
use yii\queue\JobInterface;

final class SendSmsJob extends BaseObject implements JobInterface
{
    public string $phone;

    public string $message;

    public function execute($queue): void
    {
        /** @var SmsSenderInterface $sender */
        $sender = Yii::$container->get(SmsSenderInterface::class);
        $sender->send($this->phone, $this->message);
    }
}
