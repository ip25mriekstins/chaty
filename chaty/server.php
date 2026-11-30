<?php
// Minimal WebSocket chat server for local development.
// Run from a terminal:  php server.php
if (PHP_SAPI !== 'cli') exit('Run this from the command line.');
set_time_limit(0);

$server = stream_socket_server('tcp://127.0.0.1:8080', $errno, $errstr);
if (!$server) exit("Could not start: $errstr\n");
echo "Listening on ws://localhost:8080\n";

$clients = []; // id => ['sock' => ..., 'buf' => '', 'open' => false]

function frame(string $data, int $opcode = 1): string {
    $len = strlen($data);
    $head = chr(0x80 | $opcode);
    if ($len < 126)        $head .= chr($len);
    elseif ($len < 65536)  $head .= chr(126) . pack('n', $len);
    else                   $head .= chr(127) . pack('J', $len);
    return $head . $data;
}

function drop(array &$clients, int $id): void {
    fclose($clients[$id]['sock']);
    unset($clients[$id]);
    echo "Client $id disconnected\n";
}

while (true) {
    $read = array_column($clients, 'sock');
    $read[] = $server;
    $write = $except = null;
    if (stream_select($read, $write, $except, null) === false) break;

    foreach ($read as $sock) {
        if ($sock === $server) {                       // new connection
            if ($conn = stream_socket_accept($server)) {
                $clients[(int)$conn] = ['sock' => $conn, 'buf' => '', 'open' => false];
            }
            continue;
        }

        $id = (int)$sock;
        if (!isset($clients[$id])) continue;
        $chunk = fread($sock, 8192);
        if ($chunk === '' || $chunk === false) { drop($clients, $id); continue; }
        $clients[$id]['buf'] .= $chunk;
        if (strlen($clients[$id]['buf']) > 70000) { drop($clients, $id); continue; }

        if (!$clients[$id]['open']) {                  // handshake
            $buf = $clients[$id]['buf'];
            $end = strpos($buf, "\r\n\r\n");
            if ($end === false) continue;

            // Only accept pages served from localhost
            if (!preg_match('/^Origin:\s*http:\/\/(localhost|127\.0\.0\.1)(:\d+)?\s*$/mi', $buf)
                || !preg_match('/^Sec-WebSocket-Key:\s*(\S+)/mi', $buf, $m)) {
                drop($clients, $id);
                continue;
            }
            $accept = base64_encode(sha1($m[1] . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11', true));
            fwrite($sock, "HTTP/1.1 101 Switching Protocols\r\n"
                . "Upgrade: websocket\r\nConnection: Upgrade\r\n"
                . "Sec-WebSocket-Accept: $accept\r\n\r\n");
            $clients[$id]['open'] = true;
            $clients[$id]['buf'] = substr($buf, $end + 4);
            echo "Client $id connected\n";
        }

        // Decode every complete frame in the buffer
        while (isset($clients[$id]) && strlen($clients[$id]['buf']) >= 2) {
            $buf = $clients[$id]['buf'];
            $opcode = ord($buf[0]) & 0x0F;
            $masked = ord($buf[1]) & 0x80;
            $len = ord($buf[1]) & 0x7F;
            $pos = 2;
            if ($len === 126) {
                if (strlen($buf) < 4) break;
                $len = unpack('n', substr($buf, 2, 2))[1];
                $pos = 4;
            } elseif ($len === 127) {                  // too big for a chat
                drop($clients, $id); break;
            }
            if (!$masked) { drop($clients, $id); break; }
            if (strlen($buf) < $pos + 4 + $len) break; // wait for more data

            $mask = substr($buf, $pos, 4);
            $data = substr($buf, $pos + 4, $len);
            for ($i = 0; $i < $len; $i++) $data[$i] = $data[$i] ^ $mask[$i % 4];
            $clients[$id]['buf'] = substr($buf, $pos + 4 + $len);

            if ($opcode === 8) {                       // close
                drop($clients, $id);
            } elseif ($opcode === 9) {                 // ping -> pong
                fwrite($sock, frame($data, 10));
            } elseif ($opcode === 1) {                 // text -> send to everyone
                foreach ($clients as $c) {
                    if ($c['open']) @fwrite($c['sock'], frame($data));
                }
            }
        }
    }
}
