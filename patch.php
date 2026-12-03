<?php
// aguna.app: Apple Watch pictures with the orange band, all six watch screens (King, 3 Dec 2026).
$root = getenv('HOME') . '/domains/aguna.app/public_html';
$bk = getenv('HOME') . '/domains/aguna.app/backups/watch-PRE-BAND-2026-12-03';
@mkdir($bk, 0755, true);
$W = [
 'today' => ["Today's gym workout", "AGUNA on Apple Watch: today's gym workout, Back and Biceps, with Start Workout"],
 'work' => ['Log the set', 'AGUNA on Apple Watch: Lat Pulldown, set 1 of 3, weight and reps'],
 'rest' => ['The rest timer', 'AGUNA on Apple Watch: the rest timer counting down and the next set'],
 'done' => ['Workout complete', 'AGUNA on Apple Watch: Workout Complete, plus 10 points'],
 'meals' => ["Today's meals", "AGUNA on Apple Watch: today's meals and the calories left today"],
 'activity' => ['Steps, points, streak', "AGUNA on Apple Watch: today's steps, points earned and the streak"],
];
function fig($k, $W, $w = 150) {
  return '<figure style="margin:0;width:' . $w . 'px;max-width:31%;text-align:center"><img src="/img2026/aw-' . $k . '.webp" width="428" height="655" loading="lazy" decoding="async" alt="' . htmlspecialchars($W[$k][1], ENT_QUOTES) . '" style="width:100%;height:auto;display:block"><figcaption style="font-size:13px;font-weight:700;line-height:1.25;margin-top:2px">' . htmlspecialchars($W[$k][0], ENT_QUOTES) . '</figcaption></figure>';
}
function strip($keys, $W) {
  $h = '<div class="aw6" role="group" aria-label="AGUNA on Apple Watch" style="display:flex;flex-wrap:wrap;justify-content:center;gap:14px 16px;margin:28px auto;max-width:1040px">';
  foreach ($keys as $k) $h .= fig($k, $W);
  return $h . '</div>';
}
function save($f, $old, $new, $bk) {
  if ($old === $new) { echo "UNCHANGED $f\n"; return; }
  copy($f, $bk . '/' . str_replace('/', '__', ltrim(str_replace(getenv('HOME'), '', $f), '/')));
  file_put_contents($f, $new); echo "CHANGED $f (" . (strlen($new) - strlen($old)) . " bytes)\n";
}
// 1. home
$f = "$root/index.html"; $s = $o = file_get_contents($f);
if (strpos($s, 'class="aw6"') === false) {
  $s = str_replace('<img src="/img2026/watch-work.webp?v=2" width="474" height="566"', '<img src="/img2026/aw-work.webp" width="428" height="655"', $s);
  $s = str_replace('<img src="/img2026/watch-rest.webp?v=2" width="474" height="566"', '<img src="/img2026/aw-rest.webp" width="428" height="655"', $s);
  $s = str_replace("On Apple Watch you get today's workout, your next set and the rest timer.", "On Apple Watch you get today's gym workout, your sets, the rest timer, Workout Complete, today's meals and your steps, points and streak.", $s);
  $i = strpos($s, 'id="night-and-wrist"'); $j = $i === false ? false : strpos($s, '</section>', $i);
  if ($j !== false) { $sec = substr($s, $i, $j - $i); $p = strrpos($sec, '</div>'); // closes .wrap
    if ($p !== false) { $sec = substr($sec, 0, $p) . strip(['today', 'done', 'meals', 'activity'], $W) . "\n    " . substr($sec, $p); $s = substr($s, 0, $i) . $sec . substr($s, $j); } }
}
save($f, $o, $s, $bk);
// 2. /get/
$f = "$root/get/index.html"; $s = $o = file_get_contents($f);
if (strpos($s, 'aw-today.webp') === false) {
  $imgs = ''; foreach (array_keys($W) as $k) $imgs .= '<img src="/img2026/aw-' . $k . '.webp" width="428" height="655" alt="' . htmlspecialchars($W[$k][1], ENT_QUOTES) . '" loading="lazy">';
  $s = preg_replace('~<div class="watches"[^>]*>.*?</div>~s', '<div class="watches" style="flex-wrap:wrap;max-width:640px" aria-label="AGUNA on Apple Watch: today\'s gym workout, logging a set, the rest timer, Workout Complete, today\'s meals, and steps, points and streak">' . $imgs . '</div>', $s, 1);
}
save($f, $o, $s, $bk);
// 3. the watch feature page, the watch guide and the watch article: all six, before the first h2
foreach (["$root/features/apple-watch/index.html", "$root/blog/best-gym-app-for-apple-watch/index.html", "$root/best-gym-app-for-apple-watch.html", "$root/best-gym-app-for-apple-watch/index.html"] as $f) {
  if (!is_file($f)) { echo "NO FILE $f\n"; continue; }
  $s = $o = file_get_contents($f);
  if (strpos($s, 'class="aw6"') === false) { $p = strpos($s, '<h2'); if ($p !== false) $s = substr($s, 0, $p) . strip(array_keys($W), $W) . "\n" . substr($s, $p); }
  save($f, $o, $s, $bk);
}

// 4. the same two pages in the five other site languages, with the lines in that language
$T = [
 'es' => ['El entrenamiento de hoy', 'Registra la serie', 'El temporizador de descanso', 'Entrenamiento completado', 'Las comidas de hoy', 'Pasos, puntos y racha'],
 'pt' => ['O treino de hoje', 'Registe a série', 'O temporizador de descanso', 'Treino concluído', 'As refeições de hoje', 'Passos, pontos e sequência'],
 'fr' => ["L'entraînement du jour", 'Notez la série', 'Le minuteur de repos', 'Entraînement terminé', 'Les repas du jour', 'Pas, points et série de jours'],
 'de' => ['Das Training von heute', 'Satz eintragen', 'Der Pausentimer', 'Training abgeschlossen', 'Die Mahlzeiten von heute', 'Schritte, Punkte und Serie'],
 'ja' => ['今日のトレーニング', 'セットを記録', '休憩タイマー', 'トレーニング完了', '今日の食事', '歩数、ポイント、連続日数'],
];
foreach ($T as $lang => $caps) {
  $WL = []; $i = 0; foreach ($W as $k => $v) { $WL[$k] = [$caps[$i], 'AGUNA, Apple Watch: ' . $caps[$i]]; $i++; }
  foreach (["$root/$lang/features/apple-watch/index.html", "$root/$lang/blog/best-gym-app-for-apple-watch/index.html"] as $f) {
    if (!is_file($f)) { echo "NO FILE $f\n"; continue; }
    $s = $o = file_get_contents($f);
    if (strpos($s, 'class="aw6"') === false) { $p = strpos($s, '<h2'); if ($p !== false) $s = substr($s, 0, $p) . strip(array_keys($WL), $WL) . "\n" . substr($s, $p); }
    save($f, $o, $s, $bk);
  }
}
