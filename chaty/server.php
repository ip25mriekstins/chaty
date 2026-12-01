<?php
$server = stream_socket_server('tcp://0.0.0.0:8080') or die("Cannot start\n");
$clients = [];
echo "Running...\n";

while (true) {
    $read = array_merge([$server], $clients);
    $write = $except = null;
    stream_select($read, $write, $except, null); // wait for activity

    foreach ($read as $sock) {
        // new person
        if ($sock === $server) {
            if (!$c = @stream_socket_accept($server)) continue;
            stream_set_timeout($c, 2);
            if (!preg_match('/Sec-WebSocket-Key: (\S+)/i', (string)fread($c, 4096), $m)) {
                fclose($c);
                continue;
            }
            $key = base64_encode(sha1($m[1] . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11', true));
            fwrite($c, "HTTP/1.1 101 OK\r\nUpgrade: websocket\r\nConnection: Upgrade\r\nSec-WebSocket-Accept: $key\r\n\r\n");
            $clients[(int)$c] = $c;
            echo "Joined\n";
            continue;
        }

        // message or disconnect
        $d = (string)fread($sock, 4096);
        if (strlen($d) < 6 || $d[0] !== "\x81" || ord($d[1]) > 253) {
            unset($clients[(int)$sock]);
            fclose($sock);
            echo "Left\n";
            continue;
        }
        $msg = substr($d, 6) ^ str_repeat(substr($d, 2, 4), 32);
        echo "Got: $msg\n";

        foreach ($clients as $client) {
            @fwrite($client, "\x81" . chr(strlen($msg)) . $msg);
        }
    }
}