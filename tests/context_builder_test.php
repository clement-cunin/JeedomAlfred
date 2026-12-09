<?php
// CLI test (no Jeedom): php tests/context_builder_test.php
// Loads only the pure function by extracting it from the class source.
$src = file_get_contents(__DIR__ . '/../core/class/alfredConversation.class.php');
preg_match('/public static function buildLlmContext.*?\n    }\n/s', $src, $m);
eval('class T { ' . $m[0] . ' }');

$fail = 0;
function check(string $name, bool $ok): void { global $fail; echo ($ok ? 'ok   ' : 'FAIL ') . $name . "\n"; if (!$ok) $fail++; }

function turn(int $i, bool $tools = false): array {
    $r = [['role' => 'user', 'content' => "[2026-01-01 10:00:00] q$i"]];
    if ($tools) {
        $r[] = ['role' => 'assistant', 'content' => '', 'tool_calls' => [['id' => "c$i", 'name' => 'x', 'input' => []]]];
        $r[] = ['role' => 'tool', 'tool_call_id' => "c$i", 'name' => 'x', 'content' => str_repeat('é', 50)];
    }
    $r[] = ['role' => 'assistant', 'content' => "a$i"];
    return $r;
}
$build = function (int $n, bool $tools) { $a = []; for ($i = 1; $i <= $n; $i++) $a = array_merge($a, turn($i, $tools)); return $a; };

$short = $build(3, true);
check('short session unchanged', T::buildLlmContext($short, 5, 1000) === $short);

$long = $build(10, true);
$out  = T::buildLlmContext($long, 4, 1000);
check('cut at the right user', $out[0]['role'] === 'user' && strpos($out[0]['content'], 'q7') !== false);
check('4 user turns kept', count(array_filter($out, fn($x) => $x['role'] === 'user')) === 4);

$ids = []; $ok = true;
foreach ($out as $x) {
    if (!empty($x['tool_calls'])) $ids[$x['tool_calls'][0]['id']] = 1;
    if ($x['role'] === 'tool' && !isset($ids[$x['tool_call_id']])) $ok = false;
}
check('no orphan tool messages', $ok);

$tr = T::buildLlmContext($long, 0, 10);
$old = array_values(array_filter(array_slice($tr, 0, -3), fn($x) => $x['role'] === 'tool'));
$cur = array_values(array_filter(array_slice($tr, -3), fn($x) => $x['role'] === 'tool'));
check('old tool results truncated (UTF-8)', mb_strlen($old[0]['content'], 'UTF-8') > 10
    && strpos($old[0]['content'], str_repeat('é', 10) . "\n[… résultat tronqué : 50 caractères au total]") === 0);
check('current-turn tool results untouched', $cur === [] || $cur[0]['content'] === str_repeat('é', 50));

$cont = $build(3, false); $cont[] = ['role' => 'user', 'content' => '[2026-01-01] '];
check('empty continuation not counted', count(T::buildLlmContext($cont, 3, 100)) === count($cont));

exit($fail ? 1 : 0);
