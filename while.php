<?php 
  $students = [
    ["name" => "Marc Simon",
      "age" => 22,
      "subject" => "Maths",
      "marks" => 90
    ],

    ["name" => "John Doe",
      "age" => 21,
      "subject" => "Science",
      "marks" => 85
    ],

    ["name" => "Jane Smith",
      "age" => 23,
      "subject" => "History",
      "marks" => 92
    ],

    ["name" => "Emily Johnson",
      "age" => 20,
      "subject" => "English",
      "marks" => 58
    ],

    ["name" => "Michael Brown",
      "age" => 22,
      "subject" => "Geography",
      "marks" => 60
    ],

    [
        "name" => "Sarah Davis",
        "age" => 21,
        "subject" => "Art",
        "marks" => 35
    ],

    [
        "name" => "David Wilson",
        "age" => 23,
        "subject" => "Music",
        "marks" => 75
    ]
  ];

  $i = 0;
  do{
    if($students[$i]["marks"] >= 90){
      echo $students[$i]["name"]." has an A grade.<br>";
    }elseif($students[$i]["marks"] >= 80){
      echo $students[$i]["name"]." has a B grade.<br>";
    }elseif($students[$i]["marks"] >= 70){
      echo $students[$i]["name"]." has a C grade.<br>";
    }elseif($students[$i]["marks"] >= 60){
      echo $students[$i]["name"]." has a D grade.<br>";
    }else{
      echo $students[$i]["name"]." has failed the exam.<br>";
    }
    $i++;
    }while($i < count($students));

    //while loop
      $i = 0;
    while ($i < count($students)) {
    if ($students[$i]["marks"] >= 90) {
      echo $students[$i]["name"] . " has an A grade.<br>";
    } elseif ($students[$i]["marks"] >= 80) {
      echo $students[$i]["name"] . " has a B grade.<br>";
    } elseif ($students[$i]["marks"] >= 70) {
      echo $students[$i]["name"] . " has a C grade.<br>";
    } elseif ($students[$i]["marks"] >= 60) {
      echo $students[$i]["name"] . " has a D grade.<br>";
    } else {
      echo $students[$i]["name"] . " has failed the exam.<br>";
    }
    $i++;
  }
?>