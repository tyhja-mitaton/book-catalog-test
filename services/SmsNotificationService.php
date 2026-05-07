<?php

namespace app\services;

use app\models\Book;
use app\models\Subscription;

class SmsNotificationService
{
    public static function sendAboutNewBook(Book $book)
    {
        foreach ($book->authors as $author) {

            $subscriptions = Subscription::find()
                ->where(['author_id' => $author->id])
                ->all();

            foreach ($subscriptions as $subscription) {

                $text = "Новая книга автора {$author->full_name}: {$book->title}";

                self::sendSms($subscription->phone, $text);
            }
        }
    }

    protected static function sendSms($phone, $text)
    {
        $url = 'https://smspilot.ru/api.php';

        $params = [
            'send' => $text,
            'to' => $phone,
            'from' => 'BookCatalog',
            'apikey' => 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ',
            'format' => 'json',
        ];

        file_get_contents($url . '?' . http_build_query($params));
    }
}