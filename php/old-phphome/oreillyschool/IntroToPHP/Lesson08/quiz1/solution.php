<?php
// local url: http://localhost/OriellySchool/IntroToPHP/Lesson08/Quiz1/solution.php
/* pseudocode:
  While it's still before midnight,
      Check the speed of the music, then
      check the dance floor for dancers.
      If there are more than 10,
        put on a slow song.
      Or, if there are less than 4,
        put on a faster song.
      Otherwise, put on a song with the same speed.
  An hour passes...
*/

// todo: function speed()
// todo: function dancers()
 
// use 24-hour clock
$hour = 0; // always init variables. '$hours' preferred over '$h'

while ($hour < 24) {
    // $music_speed instead of $m; $$music_type instead of $m
    $music_speed = speed($music_type);
 
    // $dancer_count instead of $n; $floor instead of $f
    $dancer_count = dancers($floor);
    if ($dancer_count > 10) {
        $music_speed = 'slow';
        put($music_speed);
    } else if ($dancer_count < 4) {
        $music_speed = 'fast';
        put($music_speed);
    } else {
        put($music_speed);
    }
    $hour++;
}

?>
