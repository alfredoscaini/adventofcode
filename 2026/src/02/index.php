<?php 

class Map {
  private $data;
  private $waypoints;

  public function __construct($file) {
    $this->data      = $this->process($file);
    $this->waypoints = [
      'r' => 0, 
      'o' => 1, 
      'y' => 2, 
      'g' => 3, 
      'b' => 4, 
      'v' => 5
    ];
  }

  private function process(string $file) : array {
    $data = file_get_contents($file);
    return str_split($data);
  }

  public function getData() : array {
    return $this->data;
  }

  public function distance($data) : int {
    $distance = 0;
    $index    = 0;

    foreach ($data as $waypoint) {
      if (array_key_exists($waypoint, $this->waypoints)) {
        $position  = $this->waypoints[$waypoint];
        $increment = ($position - $index + 6) % 6;

        if ($increment == 0) {
          $increment = 6;
        }

        $distance += $increment;
        $index     = $position;
      }
    }
    
    return $distance;
  }

  public function longestDistance(): int {
    $data   = $this->data;
    $groups = [];
    
    foreach ($data as $waypoint) {
      if (!array_key_exists($waypoint, $groups)) {
        $groups[$waypoint] = ['waypoint' => $waypoint, 'count' => 1];
        
      } else {
        $groups[$waypoint]['count']++;
      }
    }

    // Rearrange the waypoints to maximize the distances
    $waypoints = [
      'r' => 0, 
      'v' => 5,
      'b' => 4, 
      'g' => 3, 
      'y' => 2, 
      'o' => 1
    ];

    $data = [];
    foreach (array_keys($waypoints) as $waypoint) {
      if (array_key_exists($waypoint, $groups)) {
        $data = array_merge($data, array_fill(0, $groups[$waypoint]['count'], $waypoint));
      }
    }    

    return $this->distance($data);
  }
}


// -------------------------------------------------------
// Main
// -------------------------------------------------------

$map      = new Map('./input.txt');
$distance = $map->distance($map->getData());

print '<p>The robot would travel a distance of ' . $distance . '.';

$distance = $map->longestDistance();
print '<p>The robot would travel a new distance of ' . $distance . '.';
