<?php 

class Inventory {
  private $data;

  public function __construct($file) {
    $this->data = $this->process($file);
  }

  private function process(string $file) : array {
    $data   = file_get_contents($file);
    return explode("\n", $data);
  }

  public function groupIDs() : array {
    $groups = [];

    foreach ($this->data as $id) {
      if (!array_key_exists($id, $groups)) {
        $groups[$id] = ['id' => $id, 'count' => 1];
        
      } else {
        $groups[$id]['count']++;
      }
    }    

    return $groups;
  }
}


// -------------------------------------------------------
// Main
// -------------------------------------------------------

$inventory = new Inventory('./input.txt');
$groups    = $inventory->groupIDs();

usort($groups, fn($a, $b) => $b['count'] <=> $a['count']);

print '<p>The groups of ids are :';
print '<pre>';
print_r($groups);
print '</pre>';