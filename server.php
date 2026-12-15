<?php
$server = stream_socket_server('tcp://0.0.0.0:8080');
$clients = [];
echo "Running...\n";

while (true) {
    $read = array_merge([$server], $clients);
    $write = $except = null;
    stream_select($read, $write, $except, null);

    foreach ($read as $sock) {

        // new person: handshake
        if ($sock === $server) {
            $c = stream_socket_accept($server);
            preg_match('/Sec-WebSocket-Key: (\S+)/i', fread($c, 4096), $m);
            $key = base64_encode(sha1($m[1] . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11', true));
            fwrite($c, "HTTP/1.1 101 OK\r\nUpgrade: websocket\r\nConnection: Upgrade\r\nSec-WebSocket-Accept: $key\r\n\r\n");
            $clients[(int)$c] = $c;
            echo "Joined\n";
            continue;
        }

        // message
        $d = fread($sock, 70000);

        // leave
        if ($d === '' || $d === false || $d[0] !== "\x81") {
            unset($clients[(int)$sock]);
            fclose($sock);
            echo "Left\n";
            continue;
        }

        $len = ord($d[1]) & 127;
        $off = 2;
        if ($len === 126) {
            $len = unpack('n', substr($d, 2, 2))[1];
            $off = 4;
        }

        $msg = substr($d, $off + 4, $len) ^ str_repeat(substr($d, $off, 4), intdiv($len, 4) + 1);
        echo "Got: $msg\n";

        $n = strlen($msg);
        $frame = ($n <= 125 ? "\x81" . chr($n) : "\x81\x7E" . pack('n', $n)) . $msg;
        foreach ($clients as $client) {
            fwrite($client, $frame);
        }
    }
}