<?php

declare(strict_types=1);

namespace common\services\Auth;

use common\exceptions\DomainException;
use common\jobs\SendSmsJob;
use common\services\Service;
use Yii;

/**
 * Generates, dispatches and verifies phone-number OTP codes.
 *
 * State (code, resend cooldown, request/attempt counters) lives entirely in Redis so it is
 * shared across the frontend, backend and queue workers without touching MySQL. The actual SMS
 * dispatch happens in {@see SendSmsJob}, which resolves `SmsSenderInterface` on the worker.
 */
final class OtpService extends Service
{
    private const CODE_LENGTH = 6;
    private const CODE_TTL = 300;
    private const RESEND_COOLDOWN = 60;
    private const MAX_REQUESTS_PER_WINDOW = 5;
    private const REQUEST_WINDOW = 600;
    private const MAX_VERIFY_ATTEMPTS = 5;

    public function requestCode(string $phone): void
    {
        $redis = $this->redis();

        if ($redis->exists($this->key('resend', $phone))) {
            throw new DomainException(Yii::t('app', 'Yangi kod so\'rashdan oldin biroz kuting.'));
        }

        $requests = (int) $redis->incr($this->key('requests', $phone));
        if ($requests === 1) {
            $redis->expire($this->key('requests', $phone), self::REQUEST_WINDOW);
        }
        if ($requests > self::MAX_REQUESTS_PER_WINDOW) {
            throw new DomainException(Yii::t('app', 'Urinishlar soni chegarasiga yetdi, keyinroq urinib ko\'ring.'));
        }

        $code = str_pad((string) random_int(0, 999999), self::CODE_LENGTH, '0', STR_PAD_LEFT);

        $redis->set($this->key('code', $phone), $code, 'EX', self::CODE_TTL);
        $redis->set($this->key('resend', $phone), 1, 'EX', self::RESEND_COOLDOWN);
        $redis->del($this->key('attempts', $phone));

        /** @var \yii\queue\redis\Queue $queue */
        $queue = Yii::$app->get('queue');
        $queue->push(new SendSmsJob([
            'phone' => $phone,
            'message' => "DETIMART.UZ tasdiqlash kodi: {$code}",
        ]));
    }

    public function verifyCode(string $phone, string $code): bool
    {
        $redis = $this->redis();

        $attemptsKey = $this->key('attempts', $phone);
        $attempts = (int) $redis->incr($attemptsKey);
        if ($attempts === 1) {
            $redis->expire($attemptsKey, self::CODE_TTL);
        }
        if ($attempts > self::MAX_VERIFY_ATTEMPTS) {
            throw new DomainException(Yii::t('app', 'Urinishlar soni chegarasiga yetdi, yangi kod so\'rang.'));
        }

        $storedCode = $redis->get($this->key('code', $phone));

        if ($storedCode === false || $storedCode === null || $storedCode !== $code) {
            return false;
        }

        $redis->del($this->key('code', $phone), $attemptsKey);

        return true;
    }

    private function key(string $type, string $phone): string
    {
        return "otp:{$type}:{$phone}";
    }

    private function redis(): \yii\redis\Connection
    {
        /** @var \yii\redis\Connection $redis */
        $redis = Yii::$app->get('redis');

        return $redis;
    }
}
