<?php
// order.php

// Redis server configuration
$redisHost = 'myredis'; // Container name of Redis in docker-compose.yml
$redisPort = 6379;

echo "I am order.php!<br>";

// Connect to Redis
$redis = new Redis();

try {
    $redis->connect($redisHost, $redisPort);
    echo "Connection to Redis server successfully!<br>";

    $orderMessage = ([
        'server' => 1,
        'course_code' => 'INFS3208'
    ]);

    $redis->rPush('order_queue', json_encode($orderMessage));

    echo "Server is running: " . $orderMessage['server'] . "<br>";
    echo "Course code of Cloud Computing is: " . $orderMessage['course_code'] . "<br>";
} catch (Exception $e) {
    echo "Failed to connect to Redis: " . $e->getMessage() . "<br>";
}
