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

  switch($students[0]["marks"]) {
    case ($students[0]["marks"] >= 90):
      echo "Marc Simon has an A grade.";
      break;
    case ($students[0]["marks"] >= 80):
      echo "Marc Simon has a B grade.";
      break;
    case ($students[0]["marks"] >= 70):
      echo "Marc Simon has a C grade.";
      break;
    case ($students[0]["marks"] >= 60):
      echo "Marc Simon has a D grade.";
      break;
    default:
      echo "Marc Simon has an F grade.";
  }
?>