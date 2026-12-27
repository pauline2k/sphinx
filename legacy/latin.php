<?php header('Content-Type:text/html; charset=UTF-8'); ?>
<html>

<?PHP

error_reporting(0);

function get_principal_parts ($is_licit, &$stems) {

$handle = @fopen("latinparts.txt", "r");
if ($handle) {
    while (!feof($handle)) {
      $l = fgets($handle, 4096);
      $lo = substr(trim($l), -1);
      if ($is_licit[$lo]) {
        $stems[count($stems)] = $l;
      }
    }
}
   $what_number_verb = mt_rand(0, count($stems) - 1); 
   fclose($handle);
   $principal_parts = explode(",", $stems[$what_number_verb]);
   return $principal_parts;
}



function check_permissible_forms ($principal_parts, $voices, $tenses, $moods, &$is_extant, &$is_licit, &$verb_selector, &$verb_voice) {

for ($i=0; $i < 17; $i++) {
  $is_licit[$i] = true;
}

for ($i = 0; $i < 2; $i++) {
   $is_extant[$i] = false;
}

if (($principal_parts[5] == 5) and ($principal_parts[0] != "fero")) {
  $verb_selector[2] = 0;
  $is_licit[17] = false;
} else if (substr($principal_parts[0], -2) == "or") {
  $verb_selector[2] = 1;
} else {
  foreach ($voices as $v) {
      if ($v == "0") {
         $is_extant[0] = true;
      } else if ($v == "1") {
         $is_extant[1] = true;
      }
      if ($is_extant[0] == false) {
        $verb_selector[2] = 1;
      } else if ($is_extant[1] == false) {
        $verb_selector[2] = 0;
      } else {
        $verb_selector[2] = mt_rand(0,1);
      }
   }
}

if ($verb_selector[2] == 0) { 
   $verb_voice = "ACT";
   $is_licit[13] = false;
   if ($principal_parts[0] == "sum") {
        $is_licit[4] = false;
        $is_licit[5] = false;
   } else if ($principal_parts[0] == "possum") {
        $is_licit[1] = false;
        $is_licit[9] = false;
        $is_licit[5] = false;
   } else if ($principal_parts[2] == "-") {
     $is_licit[10] = false;
     $is_licit[11] = false;
     $is_licit[12] = false;
     $is_licit[14] = false;
     $is_licit[15] = false;
     $is_licit[16] = false;
   }
} else { 
   $verb_voice = "PASS";
   $is_licit[4] = false;
   $is_licit[9] = false;
   $is_licit[10] = false;
   $is_licit[11] = false;
   $is_licit[12] = false;
   $is_licit[14] = false;
   $is_licit[15] = false;
   $is_licit[16] = false;

   if ($principal_parts[2] == "-") {
     $is_licit[0] = false;
     $is_licit[1] = false;
     $is_licit[2] = false;
     $is_licit[3] = false;
     $is_licit[5] = false;
     $is_licit[6] = false;
     $is_licit[7] = false;
     $is_licit[8] = false;
   }
}

if ($principal_parts[1] == "-") {
     $is_licit[0] = false;
     $is_licit[1] = false;
     $is_licit[2] = false;
     $is_licit[3] = false;
     $is_licit[5] = false;
     $is_licit[6] = false;
     $is_licit[7] = false;
     $is_licit[8] = false;
}


if ($principal_parts[3] == "-") {
     $is_licit[9] = false;
     $is_licit[13] = false;
}


for ($i = 0; $i < 12; $i++) {
   $is_extant[$i] = false;
}

 foreach ($tenses as $t) {
      if ($t == "PRE") {
         $is_extant[0] = true;
      } else if ($t == "IMP") {
         $is_extant[1] = true;
      } else if ($t == "FUT") {
         $is_extant[2] = true;
      } else if ($t == "PER") {
         $is_extant[3] = true;
      } else if ($t == "PLU") {
         $is_extant[4] = true;
      } else if ($t == "FPER") {
         $is_extant[5] = true;
      }
}

foreach ($moods as $m) {
      if ($m == "IND") {
         $is_extant[6] = true;
      } else if ($m == "IMP") {
         $is_extant[7] = true;
      } else if ($m == "SUB") {
         $is_extant[8] = true;
      } else if ($m == "INF") {
         $is_extant[9] = true;
      } else if ($m == "GER") {
         $is_extant[10] = true;
      } else if ($m == "PAR") {
         $is_extant[11] = true;
      } 
}

if ($is_extant[0] == false) {
  for ($i = 0; $i < 6; $i++) {
     $is_licit[$i] = false;
  }
}

if ($is_extant[1] == false) {
     $is_licit[6] = false;
     $is_licit[7] = false;
}

if ($is_extant[2] == false) {
    $is_licit[8] = false;
    $is_licit[9] = false;
}

if ($is_extant[3] == false) {
  for ($i = 10; $i < 14; $i++) {
     $is_licit[$i] = false;
  }
}

if ($is_extant[4] == false) {
    $is_licit[15] = false;
    $is_licit[16] = false;
}

if ($is_extant[5] == false) {
     $is_licit[14] = false;
}

if ($is_extant[6] == false) {
     $is_licit[0] = false;
     $is_licit[6] = false;
     $is_licit[8] = false;
     $is_licit[10] = false;
     $is_licit[14] = false;
     $is_licit[15] = false;
}

if ($is_extant[7] == false) {
     $is_licit[1] = false;
}

if ($is_extant[8] == false) {
     $is_licit[2] = false;
     $is_licit[7] = false;
     $is_licit[11] = false;
     $is_licit[16] = false;
}

if ($is_extant[9] == false) {
     $is_licit[3] = false;
     $is_licit[12] = false;
}

if ($is_extant[10] == false) {
     $is_licit[5] = false;
}

if ($is_extant[11] == false) {
     $is_licit[4] = false;
     $is_licit[9] = false;
     $is_licit[13] = false;
}


}



function return_verb_form ($verb_voice, $verb_tense, $verb_mood, $verb_selector, $principal_parts) {


global $specidictionary;
$specidictionary = $principal_parts[0];

$build_a_verb = "";



if (($verb_voice == "ACT") and ((substr($principal_parts[0], -2) != "or") or ($verb_mood == "PART"))) {


if (($verb_tense == "PRES") and ($principal_parts[1] != "-")) {


if ($verb_mood == "IND") {

if ($principal_parts[5] == 5) {
if ($principal_parts[0] == "sum") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."sum";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."es";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."est";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."sumus";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."estis";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."sunt";
}
} else if ($principal_parts[0] == "possum") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."possum";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."potes";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."potest";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."possumus";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."potestis";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."possunt";
}
} else if ($principal_parts[0] == "eo") {
if ($verb_selector[1] == 0) { 
  $build_a_verb = $build_a_verb."eo";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."is";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."it";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."imus";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."itis";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."eunt";
}
} else if ($principal_parts[0] == "uolo") {
if ($verb_selector[1] == 0) { 
  $build_a_verb = $build_a_verb."uolo";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."uis";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."uult";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."uolumus";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."uultis";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."uolunt";
}
} else if ($principal_parts[0] == "nolo") {
if ($verb_selector[1] == 0) { 
  $build_a_verb = $build_a_verb."nolo";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."non uis";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."non uult";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."nolumus";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."non uultis";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."nolunt";
}
} else if ($principal_parts[0] == "malo") {
if ($verb_selector[1] == 0) { 
  $build_a_verb = $build_a_verb."malo";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."mauis";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."mauult";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."malumus";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."mauultis";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."malunt";
}
} else if ($principal_parts[0] == "fero") {
if ($verb_selector[1] == 0) { 
  $build_a_verb = $build_a_verb."fero";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."fers";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."fert";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ferimus";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."fertis";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ferunt";
}
}
} else if ($principal_parts[5] == 1) {
  
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."o";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."as";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb."at";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb."amus";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb."atis";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb."ant";
  }

} else if ($principal_parts[5] == 2) {
  
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."o";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."s";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb."t";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb."mus";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb."tis";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb."nt";
  }

} else if ($principal_parts[5] == 3) {
  
if ($principal_parts[0] == "fio") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."fio";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."fis";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."fit";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."fimus";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."fitis";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."fiunt";
}
} else {
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."o";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."is";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb."it";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb."imus";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb."itis";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb."unt";
  }
}
} else {
  
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."o";
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."s";
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."t";
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mus";
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."tis";
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."unt";
  }

}


} else if ($verb_mood == "IMP") {

if ($principal_parts[0] == "sum") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."es";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."este";
   }
} else if ($principal_parts[0] == "eo") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."i";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ite";
   }
} else if ($principal_parts[0] == "fio") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."fie";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."fite";
   }
} else if ($principal_parts[0] == "possum") {
   $build_a_verb = "";
} else if ($principal_parts[0] == "uolo") {
   $build_a_verb = "";
} else if ($principal_parts[0] == "malo") {
   $build_a_verb = "";
} else if ($principal_parts[0] == "fero") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."fer";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ferte";
   }
} else if ($principal_parts[0] == "nolo") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."noli";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."nolite";
   }
} else if ($principal_parts[5] == 1) {
  
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."a";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."ate";
  } 
} else if ($principal_parts[5] == 2) {
  
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."e";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."ete";
  } 
} else if ($principal_parts[5] == 4) {
  
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."i";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."ite";
  } 
} else {
  
if ($principal_parts[5] == 0) {
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
} else if ($principal_parts[5] == 3) {
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);
}

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."e";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."ite";
  } 
}

} else if ($verb_mood == "SUB") {

if ($principal_parts[5] == 5) {
  if ($principal_parts[0] == "sum") {
    $build_a_verb = "si";
  } else if ($principal_parts[0] == "possum") {
    $build_a_verb = "possi";
  } else if ($principal_parts[0] == "eo") {
    $build_a_verb = "ea";
  } else if ($principal_parts[0] == "uolo") {
    $build_a_verb = "ueli";
  } else if ($principal_parts[0] == "nolo") {
    $build_a_verb = "noli";
  } else if ($principal_parts[0] == "malo") {
    $build_a_verb = "mali";
  } else if ($principal_parts[0] == "fero") {
    $build_a_verb = "fera";
  }
} else if ($principal_parts[5] == 1) {
  $build_a_verb = substr("$principal_parts[0]", 0, -1)."e";
} else {
  $build_a_verb = substr("$principal_parts[0]", 0, -1)."a";
}

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."m";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."s";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."t";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mus";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."tis";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."nt";
}  


} else if ($verb_mood == "INF") {

  $build_a_verb = $principal_parts[1];

} else if ($verb_mood == "PART") {

if (($principal_parts[0] != "sum") and ($principal_parts[0] != "malo")) {
if ($principal_parts[5] == 5) {
  if ($principal_parts[0] == "possum") {
    $build_a_verb = "pote";
  } else if ($principal_parts[0] == "eo") {
    $build_a_verb = "ie";
  } else if ($principal_parts[0] == "uolo") {
    $build_a_verb = "uole";
  } else if ($principal_parts[0] == "nolo") {
    $build_a_verb = "nole";
  } else if ($principal_parts[0] == "fero") {
    $build_a_verb = "fere";
  }
} else if (($principal_parts[5] == 0) or ($principal_parts[5] == 4)) {
  if (($principal_parts[5] == 0) and (substr($principal_parts[0], -2) == "or")) {
    $build_a_verb = "$principal_parts[1]"."e";
  } else {
    $build_a_verb = substr("$principal_parts[1]", 0, -3)."ie";
  }
} else if (($principal_parts[5] == 3) and (substr($principal_parts[0], -2) == "or")) {
  $build_a_verb = substr("$principal_parts[1]", 0, -1)."e";
} else {
  $build_a_verb = substr("$principal_parts[1]", 0, -2);
}

$build_a_verb = $build_a_verb."ns";

$build_a_verb = decline_3($build_a_verb, $verb_selector[1]);
}

} else if ($verb_mood == "GER") {


if (($principal_parts[5] != 5) or ($principal_parts[0] == "eo") or ($principal_parts[0] == "fero")) {
if ($principal_parts[0] == "eo") {
    $build_a_verb = "eu";
} else if ($principal_parts[0] == "fero") {
    $build_a_verb = "fere";
} else if (($principal_parts[5] == 0) or ($principal_parts[5] == 4)) {
  $build_a_verb = substr("$principal_parts[1]", 0, -3)."ie";
} else {
  $build_a_verb = substr("$principal_parts[1]", 0, -2);
}

$build_a_verb = $build_a_verb."ndus";

$build_a_verb = decline_12($build_a_verb, $verb_selector[1]);
}


} else if ($verb_mood == "SUP") {

if ($principal_parts[3] != "-") {
  $build_a_verb = $principal_parts[3];
}

}


} else if (($verb_tense == "IMP") and ($principal_parts[1] != "-")) {

if ($verb_mood == "IND") {

if ($principal_parts[5] == 5) {
  if ($principal_parts[0] == "sum") {
    $build_a_verb = "era";
  } else if ($principal_parts[0] == "possum") {
    $build_a_verb = "potera";
  } else if ($principal_parts[0] == "eo") {
    $build_a_verb = "iba";
  } else if ($principal_parts[0] == "uolo") {
    $build_a_verb = "uoleba";
  } else if ($principal_parts[0] == "nolo") {
    $build_a_verb = "noleba";
  } else if ($principal_parts[0] == "malo") {
    $build_a_verb = "maleba";
  } else if ($principal_parts[0] == "fero") {
    $build_a_verb = "fereba";
  }
} else if (($principal_parts[5] == 0) or ($principal_parts[5] == 4)) {
  $build_a_verb = substr("$principal_parts[1]", 0, -3)."ieba";
} else {
  $build_a_verb = substr("$principal_parts[1]", 0, -2)."ba";
}

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."m";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."s";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."t";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mus";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."tis";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."nt";
}  

} else if ($verb_mood == "SUB") {

$build_a_verb = $principal_parts[1];

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."m";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."s";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."t";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mus";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."tis";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."nt";
}  

}

} else if ($verb_tense == "FUT") {

if (($verb_mood == "IND") and ($principal_parts[1] != "-")) {

if (($principal_parts[5] == 1) or ($principal_parts[5] == 2) or ($principal_parts[0] == "sum") or ($principal_parts[0] == "possum") or ($principal_parts[0] == "eo")) {
  if ($principal_parts[0] == "sum") {
    $build_a_verb = "er";
  } else if ($principal_parts[0] == "possum") {
    $build_a_verb = "poter";
  } else if ($principal_parts[0] == "eo") {
    $build_a_verb = "ib";
  } else {
  $build_a_verb = substr("$principal_parts[1]", 0, -2)."b";
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."o";
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."is";
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."it";
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."imus";
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."itis";
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."unt";
  }  

} else {
  if ($principal_parts[5] == 3) {  
    $build_a_verb = substr("$principal_parts[1]", 0, -3);
  } else if ($principal_parts[5] == 5) {
    $build_a_verb = substr("$principal_parts[0]", 0, -1);
  } else {
    $build_a_verb = substr("$principal_parts[1]", 0, -3)."i";
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."am";
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."es";
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."et";
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."emus";
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."etis";
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."ent";
  }  

}

} else if ($verb_mood == "PART") {

if (($principal_parts[3] != "-")) {
  if ($principal_parts[0] == "sum") {
    $build_a_verb = "futurus";
  } else if ($principal_parts[0] == "eo") {
    $build_a_verb = "iturus";
  } else if ($principal_parts[0] == "morior") {
    $build_a_verb = "moriturus";
  } else {
    $build_a_verb = substr("$principal_parts[3]", 0, -1)."rus";
  }
  $build_a_verb = decline_12($build_a_verb, $verb_selector[1]);
}

}

} else if (($verb_tense == "PER") and ($principal_parts[2] != "-")) {

if ($verb_mood == "IND") {

$build_a_verb = substr("$principal_parts[2]", 0, -1);

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."i";
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."isti";
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."it";
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."imus";
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."istis";
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."erunt";
  }  

} else if ($verb_mood == "SUB") {

$build_a_verb = substr("$principal_parts[2]", 0, -1)."eri";

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."m";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."s";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."t";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mus";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."tis";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."nt";
}  

} else if ($verb_mood == "INF") {

  if ($principal_parts[0] == "eo") {
    $build_a_verb = "isse";
  } else {
    $build_a_verb = "$principal_parts[2]"."sse";
  }
}

} else if (($verb_tense == "FPER") and ($principal_parts[2] != "-")) {

$build_a_verb = substr("$principal_parts[2]", 0, -1)."eri";

if ($verb_selector[1] == 0) {
  $build_a_verb = substr($build_a_verb, 0, -1)."o";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."s";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."t";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mus";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."tis";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."nt";
}  


} else if (($verb_tense == "PLU") and ($principal_parts[2] != "-")) {

if ($verb_mood == "IND") {

   $build_a_verb = substr("$principal_parts[2]", 0, -1)."era";

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."m";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."s";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."t";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mus";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."tis";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."nt";
}  

} else if ($verb_mood == "SUB") {

if ($principal_parts[0] == "eo") {
  $build_a_verb = "isse";

} else {
   $build_a_verb = substr("$principal_parts[2]", 0, -1)."isse";
}

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."m";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."s";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."t";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mus";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."tis";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."nt";
}  

}

}

} else if ($verb_voice == "PASS") {


if (($verb_tense == "PRES") and ($principal_parts[1] != "-")) {

if ($verb_mood == "IND") {

if ($principal_parts[0] == "fero") {

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."feror";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."ferris";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb."fertur";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb."ferimur";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb."ferimini";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb."feruntur";
  }

} else if ($principal_parts[5] == 1) {

  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."or";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."aris";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb."atur";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb."amur";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb."amini";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb."antur";
  }

} else if ($principal_parts[5] == 2) {
  
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."or";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."ris";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb."tur";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb."mur";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb."mini";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb."ntur";
  }

} else if ($principal_parts[5] == 3) {
  
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."or";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."eris";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb."itur";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb."imur";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb."imini";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb."untur";
  }

} else if ($principal_parts[5] == 0) {
  
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -3);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ior";
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."eris";
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."itur";
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."imur";
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."imini";
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."iuntur";
  }

} else if ($principal_parts[5] == 4) {

  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -3);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ior";
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."iris";
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."itur";
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."imur";
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."imini";
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."iuntur";
  }

}

} else if ($verb_mood == "IMP") {

if ($principal_parts[5] == 1) {
  
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."are";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."amini";
  } 
} else if ($principal_parts[5] == 2) {
  
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -3);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ere";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."emini";
  } 
} else if ($principal_parts[5] == 3) {
  
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ere";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."imini";
  } 
} else if ($principal_parts[5] == 0) {
  
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -3);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ere";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."imini";
  } 
} else if ($principal_parts[5] == 4) {
  
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -3);
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ire";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb."imini";
  } 
}
} else if ($verb_mood == "SUB") {

if ($principal_parts[5] == 1) {
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2)."e";
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1)."e";
  }
} else {
  if (substr($principal_parts[0], -2) == "or") {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2)."a";
  } else {
    $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -1)."a";
  }
}

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."r";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."ris";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."tur";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mur";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."mini";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."ntur";
}  

} else if ($verb_mood == "INF") {

if (substr($principal_parts[0], -2) == "or") {
  $build_a_verb = $principal_parts[1];
} else {
  if (($principal_parts[5] == 3) or ($principal_parts[5] == 0)) {
    $build_a_verb = substr("$principal_parts[1]", 0, -3)."i";
  } else {
    $build_a_verb = substr("$principal_parts[1]", 0, -1)."i";
  }
}

} else if ($verb_mood == "GER") {

if (($principal_parts[5] == 0) or ($principal_parts[5] == 4)) {
  if (($principal_parts[5] == 0) and (substr("$principal_parts[0]", -2) == "or")) {
    $build_a_verb = $principal_parts[1]."e";
  } else {
    $build_a_verb = substr("$principal_parts[1]", 0, -3)."ie";
  }
} else if ($principal_parts[0] == "fero") {
  $build_a_verb = "fere";
} else if (($principal_parts[5] == 3) and (substr("$principal_parts[0]", -2) == "or")) {
   $build_a_verb = substr("$principal_parts[1]", 0, -1)."e";
} else {
  $build_a_verb = substr("$principal_parts[1]", 0, -2);
}

$build_a_verb = $build_a_verb."ndus";

$build_a_verb = decline_12($build_a_verb, $verb_selector[1]);

}

} else if (($verb_tense == "IMP") and ($principal_parts[1] != "-")) {

if ($verb_mood == "IND") {

if (($principal_parts[5] == 0) or ($principal_parts[5] == 4)) {
  if (($principal_parts[5] == 0) and (substr("$principal_parts[0]", -2) == "or")) {
    $build_a_verb = $principal_parts[1]."eba";
  } else {
    $build_a_verb = substr("$principal_parts[1]", 0, -3)."ieba";
  }
} else if ($principal_parts[0] == "fero") {
  $build_a_verb = "fereba";
} else if (($principal_parts[5] == 3) and (substr("$principal_parts[0]", -2) == "or")) {
   $build_a_verb = substr("$principal_parts[1]", 0, -1)."eba";
} else {
  $build_a_verb = substr("$principal_parts[1]", 0, -2)."ba";
}

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."r";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."ris";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."tur";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mur";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."mini";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."ntur";
}  

} else if ($verb_mood == "SUB") {

if (substr("$principal_parts[0]", -2) == "or") {
  if (($principal_parts[5] == 0) or ($principal_parts[5] == 3)) {  
    $build_a_verb = substr($principal_parts[1], 0, -1)."ere";
  } else {
    $build_a_verb = substr($principal_parts[1], 0, -1)."e";
  }
} else {
  $build_a_verb = $principal_parts[1];
}

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."r";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."ris";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."tur";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."mur";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."mini";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."ntur";
}  

}

} else if (($verb_tense == "FUT") and ($principal_parts[1] != "-")) {

if (($principal_parts[5] == 1) or ($principal_parts[5] == 2)) {
  $build_a_verb = substr("$principal_parts[1]", 0, -2)."b";

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."or";
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."eris";
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."itur";
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."imur";
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."imini";
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."untur";
  }  

} else {
  if ($principal_parts[5] == 3) {  
    if (substr("$principal_parts[0]", -2) == "or") {
      $build_a_verb = substr("$principal_parts[1]", 0, -1);
    } else {
      $build_a_verb = substr("$principal_parts[1]", 0, -3);
    }
  } else if ($principal_parts[0] == "fero") {  
    $build_a_verb = "fer";
  } else {
    if (substr("$principal_parts[0]", -2) == "or") {
      $build_a_verb = substr("$principal_parts[0]", 0, -2);
    } else {
      $build_a_verb = substr("$principal_parts[1]", 0, -3)."i";
    }
  }

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ar";
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."eris";
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."etur";
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."emur";
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."emini";
  } else if ($verb_selector[1] == 5) {
    $build_a_verb = $build_a_verb."entur";
  }  

}


} else if ($verb_tense == "PER") {

if ($verb_mood == "PART") {
  
if ($principal_parts[3] != "-") {
  $build_a_verb = substr("$principal_parts[3]", 0, -1)."s";
  $build_a_verb = decline_12($build_a_verb, $verb_selector[1]);
}

}

}



}


if ($build_a_verb == "") {
    $build_a_verb = "not a valid form";
}


return $build_a_verb;



}


function decline_12 ($root, $selector) {

$declined = substr($root, 0, -2);

if ($selector == 0) {
  $declined = $declined."us";
} else if ($selector == 1) {
  $declined = $declined."a";
} else if ($selector == 2) {
  $declined = $declined."um";
} else if ($selector == 3) {
  $declined = $declined."um";
} else if ($selector == 4) {
  $declined = $declined."am";
} else if ($selector == 5) {
  $declined = $declined."i";
} else if ($selector == 6) {
  $declined = $declined."ae";
} else if ($selector == 7) {
  $declined = $declined."o";
} else if ($selector == 8) {
  $declined = $declined."ae";
} else if ($selector == 9) {
  $declined = $declined."a";
} else if ($selector == 10) {
  $declined = $declined."i";
} else if ($selector == 11) {
  $declined = $declined."ae";
} else if ($selector == 12) {
  $declined = $declined."a";
} else if ($selector == 13) {
  $declined = $declined."os";
} else if ($selector == 14) {
  $declined = $declined."as";
} else if ($selector == 15) {
  $declined = $declined."orum";
} else if ($selector == 16) {
  $declined = $declined."arum";
} else if ($selector == 17) {
  $declined = $declined."is";
}

return $declined;

}


function decline_3 ($root, $selector) {

$declined = substr($root, 0, -1);

if ($selector == 0) {
  $declined = $declined."s";
} else if ($selector == 1) {
  $declined = $declined."s";
} else if ($selector == 2) {
  $declined = $declined."s";
} else if ($selector == 3) {
  $declined = $declined."tem";
} else if ($selector == 4) {
  $declined = $declined."tem";
} else if ($selector == 5) {
  $declined = $declined."tis";
} else if ($selector == 6) {
  $declined = $declined."tis";
} else if ($selector == 7) {
  $declined = $declined."ti";
} else if ($selector == 8) {
  $declined = $declined."ti";
} else if ($selector == 9) {
  $declined = $declined."ti";
} else if ($selector == 10) {
  $declined = $declined."tes";
} else if ($selector == 11) {
  $declined = $declined."tes";
} else if ($selector == 12) {
  $declined = $declined."tia";
} else if ($selector == 13) {
  $declined = $declined."tes";
} else if ($selector == 14) {
  $declined = $declined."tes";
} else if ($selector == 15) {
  $declined = $declined."tium";
} else if ($selector == 16) {
  $declined = $declined."tium";
} else if ($selector == 17) {
  $declined = $declined."tibus";
}

return $declined;

}


function report_render ($voice, $tense, $mood, $selector, $dictionary_form, $definition) {

global $your_person;
global $your_principal_parts;

if ($your_person != $_POST["selector1"]) {
  echo ("<b>");
}


if ($mood == "IMP") {

if ($selector[1] == 0) {
  echo "2nd person singular form";
} else if ($selector[1] == 1) {
  echo "2nd person plural form";
}

} else if ($mood == "INF") {

} else if (($mood == "PART") or ($mood == "GER")) {

if ($selector[1] == 0) {
  $build_response = "masculine singular nominative";
} else if ($selector[1] == 1) {
  $build_response = "feminine singular nominative";
} else if ($selector[1] == 2) {
  $build_response = "neuter singular nominative/accusative";
} else if ($selector[1] == 3) {
  $build_response = "masculine singular accusative";
} else if ($selector[1] == 4) {
  $build_response = "feminine singular accusative";
} else if ($selector[1] == 5) {
  $build_response = "masculine/neuter singular genitive";
} else if ($selector[1] == 6) {
  $build_response = "feminine singular genitive";
} else if ($selector[1] == 7) {
  $build_response = "masculine/neuter singular dative/ablative";
} else if ($selector[1] == 8) {
  $build_response = "feminine singular dative";
} else if ($selector[1] == 9) {
  $build_response = "feminine singular ablative";
} else if ($selector[1] == 10) {
  $build_response = "masculine plural nominative";
} else if ($selector[1] == 11) {
  $build_response = "feminine plural nominative";
} else if ($selector[1] == 12) {
  $build_response = "neuter plural nominative/accusative";
} else if ($selector[1] == 13) {
  $build_response = "masculine plural accusative";
} else if ($selector[1] == 14) {
  $build_response = "feminine plural accusative";
} else if ($selector[1] == 15) {
  $build_response = "masculine/neuter plural genitive";
} else if ($selector[1] == 16) {
  $build_response = "feminine plural genitive";
} else if ($selector[1] == 17) {
  $build_response = "plural dative/ablative";
}

if ($mood == "PART") {
  echo $build_response." participle";
} else if ($mood == "GER") {
  echo $build_response." gerundive";
}

} else {

if ($selector[1] == 0) {
  echo "1st person singular form";
} else if ($selector[1] == 1) {
  echo "2nd person singular form";
} else if ($selector[1] == 2) {
  echo "3rd person singular form";
} else if ($selector[1] == 3) {
  echo "1st person plural form";
} else if ($selector[1] == 4) {
  echo "2nd person plural form";
} else if ($selector[1] == 5) {
  echo "3rd person plural form";
}

}

if ($your_person != $_POST["selector1"]) {
  echo ("</b>");
}

if ($mood != "GER") {

if ($mood != "INF") {
echo (" of the ");
}

if ($_POST["tense"] != $_POST["extanttense"]) {
  echo ("<b>");
}

if ($tense == "PRES") {
  echo ('present ');
} else if ($tense == "IMP") {
  echo ('imperfect ');
} else if ($tense == "FUT") {
  echo ('future ');
} else if ($tense == "PER") {
  echo ('perfect ');
} else if ($tense == "PLU") {
  echo ('pluperfect ');
} else if ($tense == "FPER") {
  echo ('future perfect ');
}

if ($_POST["tense"] != $_POST["extanttense"]) {
  echo ("</b>");
}

if ($_POST["mood"] != $_POST["extantmood"]) {
  echo ("<b>");
}

if ($mood == "IND") {
  echo ('indicative ');
} else if ($mood == "IMP") {
  echo ('imperative ');
} else if ($mood == "SUB") {
  echo ('subjunctive ');
} else if ($mood == "INF") {
  echo ('infinitive ');
}

if ($_POST["mood"] != $_POST["extantmood"]) {
  echo ("</b>");
}

if ($_POST["voice"] != $_POST["extantvoice"]) {
  echo ("<b>");
}

if ($voice == "ACT") {
  echo ('active ');
} else if ($voice == "PASS") {
  echo ('passive ');
}

if ($_POST["voice"] != $_POST["extantvoice"]) {
  echo ("</b>");
}

}

echo (' ');

echo (" of ");

if ($_POST["dictionary_form"] != $_POST["parts0"]) {
  echo ("<b>");
}

echo $dictionary_form;
if ($_POST["dictionary_form"] != $_POST["parts0"]) {
  echo ("</b>");
}


echo ', "'.$definition.'"';

}



$targent = $_SERVER['QUERY_STRING'];

if (($targent == "") or ($targent == "paradigms")) { 

?>

<head><title>Sphinx classical grammar drill</title>
<style>

p {
  font-family:georgia;
  font-size:10pt;
  line-height:14pt;
}

p.header {
  font-size:13pt;
  color:#ffffff;
  padding-top:8px;
  padding-bottom:8px;
}

td.menu {  
  padding-top:5px;
}

A:link {color:#99664F;} 
A:visited {color:#99664F;}
A:hover {color:#dd994F;}

select {
  font-family:georgia;
}

p.menu {  
  font-size:9pt;
  line-height:13pt;
}

</style>
</head>

<body bgcolor=#eeeecc>
<table border=0 width=600>
<tr><td width=100% colspan=3 bgcolor=#663333 cellpadding=0 align=center valign=middle><p class=header>
<a href=sphinx.php>[Greek]</a> [Latin]&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[en] <a href="latin-de.php">[de]</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sphinx Classical Grammar Drill</p></td>
<tr>
<tr>


<form name=verb method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">


<?php

if (!isset($_POST['op'])) { $_POST['op'] = ''; }
if (!isset($_POST['verbs'])) { $_POST['verbs'] = ''; }
if (!isset($_POST['tenses'])) { $_POST['tenses'] = ''; }
if (!isset($_POST['voices'])) { $_POST['voices'] = ''; }
if (!isset($_POST['moods'])) { $_POST['moods'] = ''; }
if (!isset($_POST['parts0'])) { $_POST['parts0'] = ''; }
if (!isset($_POST['parts1'])) { $_POST['parts1'] = ''; }
if (!isset($_POST['parts2'])) { $_POST['parts2'] = ''; }
if (!isset($_POST['parts3'])) { $_POST['parts3'] = ''; }
if (!isset($_POST['parts4'])) { $_POST['parts4'] = ''; }
if (!isset($_POST['parts5'])) { $_POST['parts5'] = ''; }

$verbs = array(  );
$tenses = array(  );
$voices = array(  );
$moods = array(  );
$stems = array(  );

$verbs = $_POST["verbs"];
$tenses = $_POST["tenses"];
$voices = $_POST["voices"];
$moods = $_POST["moods"];


?>

<input type="hidden" name="op" value="ds"> 
<td valign=top>
<img src=sphinx.gif border=0 width=300 height=1><br>
<img src=sphinx.jpg border=0 width=200 height=200>
<p>
<?PHP


if ($targent == "paradigms") {


?>

<p>
<a href=latin.php>Return to drill</a>
<p>
<a href=sphinx_help.html>About this site</a></td>
<td width=30></td>
<img src=sphinx.gif border=0 width=30 height=1><br>
<td class=menu valign=top>
<img src=sphinx.gif border=0 width=270 height=1><br>
<p class=menu>
<font size=+1>All paradigms</font>
<p>

<?PHP

$handle = @fopen("latinparts.txt", "r");
if ($handle) {
    while (!feof($handle)) {
      $l = fgets($handle, 4096);
      $lo = substr(trim($l), -1);
      $stems[count($stems)] = $l;
    }
}

foreach ($stems as $s) { 
        $stem_pieces = explode(",", $s);
        if ($stem_pieces[1] != "spacer") {
          echo '<a href=latin.php?paradigm='.$stem_pieces[0].' target=_blank>'.$stem_pieces[0].', to '.$stem_pieces[4].'</a><br>'."\n";
        }
    }

?>

</td></table>

</body>

<?PHP

} else {

if (($_POST["op"] == "ds") and ($_POST["current_state"] != "question")) {

for ($i=0; $i < 6; $i++) {
  $is_licit[$i] = false;
}

   foreach ($verbs as $v) {
      if ($v == "34") {
         $is_licit[0] = true;
      } else if ($v == "1") {
         $is_licit[1] = true;
       } else if ($v == "2") {
         $is_licit[2] = true;
       } else if ($v == "3") {
         $is_licit[3] = true;
      } else if ($v == "4") {
         $is_licit[4] = true;
       } else if ($v == "IRR") {
         $is_licit[5] = true;
       }
   }

$possible_tenses = array();
$k = 0;

while ((count($possible_tenses) < 1) and ($k < 30)) {
  $principal_parts = get_principal_parts($is_licit, $stems);
  check_permissible_forms($principal_parts, $voices, $tenses, $moods, $is_extant, $is_licit, $verb_selector, $verb_voice);
  
  $possible_tenses = array();

  for ($i = 0; $i < 17; $i++) {
    if ($is_licit[$i] == true) {
       $possible_tenses[count($possible_tenses)] = $i;      
     }
  }
  $k++;
}

if (count($possible_tenses) < 1) {

echo ('<p>');
echo ('<font size=+2>Settings too restrictive.</font>');
echo('<p>You must select more compatible drill settings.');


} else {

$j = count($possible_tenses) - 1;
$j = mt_rand(0, $j); 
$verb_selector[0] = $possible_tenses[$j];


if (($verb_selector[0] < 6)) { 
   $verb_tense = "PRES";
} else if ($verb_selector[0] < 8) { 
   $verb_tense = "IMP";
} else if ($verb_selector[0] < 10) { 
   $verb_tense = "FUT";
} else if ($verb_selector[0] < 14) { 
   $verb_tense = "PER";
} else if ($verb_selector[0] < 15) { 
   $verb_tense = "FPER";
} else {
   $verb_tense = "PLU";
}


if (($verb_selector[0] == 4) or ($verb_selector[0] == 9) or ($verb_selector[0] == 13)) {
    $verb_mood = "PART";
    $verb_selector[1] = mt_rand(0, 17);
} else if ($verb_selector[0] == 1) {
   $verb_mood = "IMP";
   $verb_selector[1] = mt_rand(0, 1);
} else {
   $verb_selector[1] = mt_rand(0, 5);
   if (($verb_selector[0] == 3) or ($verb_selector[0] == 12)) {
       $verb_mood = "INF";
   } else if ($verb_selector[0] == 5) {
       $verb_mood = "GER";
       $verb_selector[1] = mt_rand(0, 17);
   } else if (($verb_selector[0] == 2) or ($verb_selector[0] == 11) or ($verb_selector[0] == 16)) {
       $verb_mood = "SUB";
   } else {
       $verb_mood = "IND";
   }
}

echo ('<p>');
echo ('<font size=+2>');

$random_verb = return_verb_form ($verb_voice, $verb_tense, $verb_mood, $verb_selector, $principal_parts);

echo $random_verb;

echo ('</font>');

echo '<input type="hidden" name="thatoldverb" value='.$random_verb.'>';

}

} else {

$principal_parts = array($_POST["parts0"], $_POST["parts1"], $_POST["parts2"], $_POST["parts3"], $_POST["parts4"], $_POST["parts5"]);

}

?>

<p>



<?PHP if ($_POST["op"] == "ds") { 


if (($_POST["current_state"] == "question") or (count($possible_tenses) < 1)) {  ?>
<input type="hidden" name="current_state" value="answer">



<?PHP

if ($_POST["current_state"] == "question") {

$extant_selector = array ($_POST["selector0"], $_POST["selector1"], $_POST["selector2"]);

if ($_POST["mood"] == "IMP") {
  if ($_POST["person"] == "1") {
    $your_person = "0";
  } else if ($_POST["person"] == "4") {
      $your_person = "1";
  }
} else {
   $your_person = $_POST["person"];
}

$your_selector = array ("0", $your_person);

$that_old_verb =$_POST["thatoldverb"];


$handle = @fopen("latinparts.txt", "r");
if ($handle) {
    while (!feof($handle)) {
      $l = fgets($handle, 4096);
      $ls = explode(",", $l);
        if ($ls[0] == $_POST["dictionary_form"]) {
          $your_principal_parts = $ls;
      }
    }
}

fclose($handle);

$your_verb = return_verb_form ($_POST["voice"], $_POST["tense"], $_POST["mood"], $your_selector, $your_principal_parts);
echo ('<p>');

if ($that_old_verb == $your_verb) {
  echo "<b>Correct!</b>";
} else {
  echo "<b>Incorrect.</b>";
}

echo ('<p>');
echo ('<font size=+2>');

echo $that_old_verb;

echo ('</font>');
echo ('<p>');


echo ("is the ");


report_render ($_POST["extantvoice"], $_POST["extanttense"], $_POST["extantmood"], $extant_selector, $_POST["parts0"], $_POST["parts4"]);
echo (".");
echo ('<p>');

if ($that_old_verb != $your_verb) {
  echo ("You selected the ");
    report_render ($_POST["voice"], $_POST["tense"], $_POST["mood"], $your_selector, $_POST["dictionary_form"], $your_principal_parts[4]);
  echo (", which is ");
  echo "<b>".$your_verb."</b>.";

} else {
  if ((($_POST["extantvoice"] != $_POST["voice"]) and ($_POST["extantmood"] != "GER")) or ($_POST["extanttense"] != $_POST["tense"]) or ($_POST["extantmood"] != $_POST["mood"]) or (($extant_selector[1] != $your_selector[1]) and ($_POST["extantmood"] != "INF")) or ($_POST["parts0"] != $_POST["dictionary_form"])) {
    echo ("You selected the identical ");
    report_render ($_POST["voice"], $_POST["tense"], $_POST["mood"], $your_selector, $_POST["dictionary_form"], $your_principal_parts[4]);
    echo (", which is also ");
    echo "<b>".$your_verb."</b>.";
  }
}
?>

<p>

<?PHP
echo '<b><a href=latin.php?paradigm='.$_POST["dictionary_form"].' target="_blank">View paradigm: ';
echo $_POST["dictionary_form"];

if ($_POST["dictionary_form"] != $_POST["parts0"]) {
   echo '</a></b></p>';
   echo '<p><b><a href=latin.php?paradigm='.$_POST["parts0"].' target="_blank">View paradigm: ';
   echo $_POST["parts0"];
}
?>
</a></b>
<p>

<?PHP } ?>

<input type="submit" value="next verb" name="submit">


<p>



<input type="hidden" name="verbs[]" value="8nll">
<input type="hidden" name="tenses[]" value="8nll">
<input type="hidden" name="voices[]" value="8nll">
<input type="hidden" name="moods[]" value="8nll"> 

<?PHP } else { 

?>

</font><p>

<input type="hidden" name="current_state" value="question">

<select name=person length=15>
<option value=0> 1st singular</option>
<option value=1> 2nd singular</option>
<option value=2> 3rd singular</option>
<option value=3> 1st plural</option>
<option value=4> 2nd plural</option>
<option value=5> 3rd plural</option>
<option>--Gerundives/Participles--</option>
<option value=0> m sing. nom.</option>
<option value=1> f sing. nom.</option>
<option value=2> n sing. nom./acc.</option>
<option value=3> m sing. acc.</option>
<option value=4> f sing. acc.</option>
<option value=5> m/n sing. gen.</option>
<option value=6> f sing. gen.</option>
<option value=7> m/n sing. dat./abl.</option>
<option value=8> f sing. dat.</option>
<option value=9> f sing. abl.</option>
<option value=10> m plur. nom.</option>
<option value=11> f plur. nom.</option>
<option value=12> n plur. nom./acc.</option>
<option value=13> m plur. acc.</option>
<option value=14> f plur. acc.</option>
<option value=15> m/n plur. gen.</option>
<option value=16> f plur. gen.</option>
<option value=17> m/f/n plur. dat./abl.</option>
</select>
person;
<br>

<select name=tense length=15>
<option value="PRES"> present</option>
<option value="FUT"> future</option>
<option value="IMP"> imperfect</option>
<option value="PER"> perfect</option>
<option value="PLU"> pluperfect</option>
<option value="FPER"> future perfect</option>
</select>
tense;
<br>

<select name=mood length=15>
<option value="IND"> indicative</option>
<option value = "IMP"> imperative</option>
<option value="SUB"> subjunctive</option>
<option value="INF"> infinitive</option>
<option value="PART"> participle</option>
<option value="GER"> gerundive</option>
</select>
mood;
<br>

<select name=voice length=15>
<option value="ACT"> active</option>
<option value="PASS"> passive</option>
</select>
voice
<p>
of dictionary form 

<select name=dictionary_form length=20>
<?PHP

foreach ($stems as $s) { 
        $stem_pieces = explode(",", $s);
        echo '<option value="'.$stem_pieces[0].'">'.$stem_pieces[0]."<option>\n";
    }


?>
</select>
<p>

<input type="hidden" name="extantvoice" value="<?PHP echo $verb_voice; ?>">
<input type="hidden" name="extanttense" value="<?PHP echo $verb_tense; ?>">
<input type="hidden" name="extantmood" value="<?PHP echo $verb_mood; ?>">
<input type="hidden" name="selector0" value="<?PHP echo $verb_selector[0]; ?>">
<input type="hidden" name="selector1" value="<?PHP echo $verb_selector[1]; ?>">
<input type="hidden" name="parts0" value="<?PHP echo $principal_parts[0]; ?>">
<input type="hidden" name="parts1" value="<?PHP echo $principal_parts[1]; ?>">
<input type="hidden" name="parts2" value="<?PHP echo $principal_parts[2]; ?>">
<input type="hidden" name="parts3" value="<?PHP echo $principal_parts[3]; ?>">
<input type="hidden" name="parts4" value="<?PHP echo $principal_parts[4]; ?>">
<input type="hidden" name="parts5" value="<?PHP echo $principal_parts[5]; ?>">
<input type="submit" value="submit" name="submit">

<input type="hidden" name="verbs[]" value="8nll">
<input type="hidden" name="tenses[]" value="8nll">
<input type="hidden" name="voices[]" value="8nll">
<input type="hidden" name="moods[]" value="8nll"> 

<?PHP 



} 



 } else { ?>

<input type="submit" value="begin drill" name="submit">
<input type="hidden" name="current_state" value="answer">

<?PHP }  ?>
</td>
<td width=50></td>
<img src=sphinx.gif border=0 width=50 height=1><br>
<td class=menu>
<img src=sphinx.gif border=0 width=250 height=1><br>
<p class=menu>
<a href=latin.php?paradigms target=_top>View all paradigms</a>
<p class=menu>
<a href=sphinx_help.html target=_top>About this site</a>
<p class=menu>
Include in drill:<p class=menu>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "1") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="1"> first conjugation (paro)<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "2") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="2"> second conjugation (moneo)<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "3") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="3"> third conjugation (rego)<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "34") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="34"> third/fourth conjugation (capio)<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "4") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="4"> fourth conjugation (audio)<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "IRR") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="IRR"> irregular verbs (sum, possum, eo)<br>
<p class=menu>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "PRE") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="PRE"> present<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "IMP") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="IMP"> imperfect<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "FUT") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="FUT"> future<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "PER") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="PER"> perfect<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "PLU") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="PLU"> pluperfect<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "FPER") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="FPER"> future perfect<br>
<p class=menu>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($voices as $v) { if ($v == "0") { echo ("checked"); } } } else { echo ("checked"); }?> name="voices[]" value="0"> active<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($voices as $v) { if ($v == "1") { echo ("checked"); } } } else { echo ("checked"); }?> name="voices[]" value="1"> passive<br>
<p class=menu>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "IND") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="IND"> indicative<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "IMP") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="IMP"> imperative<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "SUB") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="SUB"> subjunctive<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "INF") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="INF"> infinitive<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "GER") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="GER"> gerundive<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "PAR") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="PAR"> participles<br>
</form>
</table>


</body>

<?PHP



}



} else if (substr($targent, 0, 8) == "paradigm") {


$dictionary_form = substr($targent, 9);

$handle = @fopen("latinparts.txt", "r");
if ($handle) {
    while (!feof($handle)) {
      $l = fgets($handle, 4096);
      $ls = explode(",", $l);
        if ($ls[0] == $dictionary_form) {
          $principal_parts = $ls;
      }
    }
}

fclose($handle);

echo '<head>';
echo '<title>Verb Paradigm: '.$principal_parts[0].'</title>';

?>



<style>
.tensehead { font-family:verdana;font-size:8pt;font-weight:bold;color:#666666;text-transform:uppercase; }
.voicetitle {font-family:verdana; font-weight:bold;font-size:10pt; color:#ffffff;}
p {font-family:georgia; font-size:18px; line-height:22px;color:#000000;}
p.blue {font-family:georgia; font-size:18px; line-height:22px;color:#000075;}
p.red {font-family:georgia; font-size:18px; line-height:22px;color:#750000;}
p.header {
  font-size:15pt;
  color:#ffffff;
  padding-top:8px;
  padding-bottom:8px;
}
</style>

</head>

<body bgcolor=#ffffee>
<table border=0 width=100%>
<tr><td colspan=6 bgcolor=#663333 cellpadding=0 align=right valign=middle>
<p class=header>
Sphinx Classical Grammar Drill&nbsp;&nbsp;
</table>

<p>Verb Paradigm: 

<?PHP

echo $principal_parts[0].', to '.$principal_parts[4].'<br>';

if (substr($principal_parts[0], -2) == "or") {
  echo '('.$principal_parts[0].', '.$principal_parts[1].', '.$principal_parts[2].')';
} else if ($principal_parts[1] == "-") {
  echo '(-, '.$principal_parts[1].', '.$principal_parts[2].', '.$principal_parts[3].')';
} else {
  echo '('.$principal_parts[0].', '.$principal_parts[1].', '.$principal_parts[2].', '.$principal_parts[3].')';
}


?>

<p>

<table border=0 cellpadding=10 cellspacing=0>

<?PHP 

if (substr($principal_parts[0], -2) != "or") {

if ($principal_parts[2] == "-") {
  echo '<tr><td colspan=6 bgcolor=#000000 class=voicetitle><b>SEMI-DEPONENT VERB</b></td>'."\n";
} else {
  echo '<tr><td colspan=6 bgcolor=#000000 class=voicetitle><b>ACTIVE VOICE</b></td>'."\n";
}

echo '<tr><td width=140 valign=top bgcolor=#f0d8c8><span class=tensehead>Present <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PRES", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}



echo '<td width=140 valign=top bgcolor=#f0e0d4><span class=tensehead>Future <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "FUT", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td width=140 valign=top bgcolor=#f0e8e0><span class=tensehead>Imperfect <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "IMP", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td width=140 valign=top bgcolor=#f0e0d4><span class=tensehead>Perfect <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PER", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td width=140 valign=top bgcolor=#f0e8e0><span class=tensehead>Pluperfect <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PLU", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td width=140 valign=top bgcolor=#f0e0d4><span class=tensehead>Future perfect<br>indicative</span><p>'."\n";


for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "FPER", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<tr><td valign=top bgcolor=#e8e0c8><span class=tensehead>Present <br> subjunctive</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PRES", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Present <br>imperative</span><p>'."\n";

for ($i = 0; $i < 2; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PRES", "IMP", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead>Imperfect <br>subjunctive</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "IMP", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Perfect <br>subjunctive</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PER", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead>Pluperfect <br>subjunctive</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PLU", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#ece4d0><p>'."\n";


echo '<tr><td valign=top bgcolor=#d0e8d0><span class=tensehead>Present<br>participle</span><p>'."\n";

  $n = return_verb_form ("ACT", "PRES", "PART", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; } else { $n = $n.", -ntis"; }
  echo ''.$n.'<br>'."\n";

echo '<td valign=top bgcolor=#d8ecd8><span class=tensehead>Future<br>participle</span><p>'."\n";

  $n = return_verb_form ("ACT", "FUT", "PART", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; } else { $n = $n.", -a, -um"; }
  echo ''.$n.'<br>'."\n";

if (($principal_parts[1] == "-") and ($principal_parts[3] != "-")) {
  echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Perfect<br>participle</span><p>'."\n";
  $n = return_verb_form ("PASS", "PER", "PART", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
} else {
  echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Present<br>infinitive</span><p>'."\n";
  $n = return_verb_form ("ACT", "PRES", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
}
  echo ''.$n.'<br>'."\n";

if ($principal_parts[2] == "-") {
  echo '<td valign=top bgcolor=#d8ecd8><span class=tensehead>Perfect<br>participle</span><p>'."\n";
  $n = return_verb_form ("PASS", "PER", "PART", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; } else { $n = $n.", -a, -um"; }
} else {
  echo '<td valign=top bgcolor=#d8ecd8><span class=tensehead>Perfect<br>infinitive</span><p>'."\n";
  $n = return_verb_form ("ACT", "PER", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
}

  echo ''.$n.'<br>'."\n";

echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Gerund<br>&nbsp;</span><p>'."\n";

  $n = return_verb_form ("ACT", "PRES", "GER", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";

echo '<td bgcolor=#d8ecd8 valign=top><span class=tensehead>Supine<br>&nbsp;</span><p>'."\n";

  $n = return_verb_form ("ACT", "PRES", "SUP", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; } else { $n = $n.", -u"; }
  echo ''.$n.'<br>'."\n";

}

if ((($principal_parts[5] != 5) or ($principal_parts[0] == "fero")) and ($principal_parts[1] != "-") and ($principal_parts[2] != "-")) {

if (substr($principal_parts[0], -2) == "or") {
  echo '<tr><td colspan=6 bgcolor=#700000 class=voicetitle>DEPONENT VERB</td>'."\n";
} else {
  echo '<tr><td colspan=6 bgcolor=#700000 class=voicetitle>PASSIVE VOICE</td>'."\n";
}

echo '<tr><td width=140 valign=top bgcolor=#f0d8c8><span class=tensehead>Present <br>indicative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PRES", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}



echo '<td width=140 valign=top bgcolor=#f0e0d4><span class=tensehead>Future <br>indicative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "FUT", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td width=140 valign=top bgcolor=#f0e8e0><span class=tensehead>Imperfect <br>indicative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "IMP", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td width=140 valign=top bgcolor=#f0e0d4><span class=tensehead></span><p class=red>'."\n";


echo '<td width=140 valign=top bgcolor=#f0e8e0><span class=tensehead></span><p class=red>'."\n";



echo '<td width=140 valign=top bgcolor=#f0e0d4><span class=tensehead></span><p class=red>'."\n";



echo '<tr><td valign=top bgcolor=#e8e0c8><span class=tensehead>Present <br> subjunctive</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PRES", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Present <br>imperative</span><p class=red>'."\n";

for ($i = 0; $i < 2; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PRES", "IMP", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead>Imperfect <br>subjunctive</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "IMP", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#ece4d0><span class=tensehead></span><p class=red>'."\n";


echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead></span><p class=red>'."\n";


echo '<td valign=top bgcolor=#ece4d0><p class=red>'."\n";

if (substr($principal_parts[0], -2) == "or") {
  echo '<tr><td valign=top bgcolor=#d0e8d0><span class=tensehead>Present<br>participle</span><p class=red>'."\n";
  $n = return_verb_form ("ACT", "PRES", "PART", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
} else {
  echo '<tr><td valign=top bgcolor=#d0e8d0><span class=tensehead></span><p class=red>'."\n";
}

if (substr($principal_parts[0], -2) == "or") {
  echo '<td valign=top bgcolor=#d8ecd8><span class=tensehead>Future<br>participle</span><p class=red>'."\n";
  $n = return_verb_form ("ACT", "FUT", "PART", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
} else {
  echo '<td valign=top bgcolor=#d8ecd8><span class=tensehead></span><p class=red>'."\n";
}


echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Present<br>infinitive</span><p class=red>'."\n";

  $n = return_verb_form ("PASS", "PRES", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";

echo '<td valign=top bgcolor=#d8ecd8><span class=tensehead>Perfect<br>participle</span><p class=red>'."\n";

  $n = return_verb_form ("PASS", "PER", "PART", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; } else { $n = $n.", -a, -um"; }
  echo ''.$n.'<br>'."\n";

echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Gerundive<br>&nbsp;</span><p class=red>'."\n";

  $n = return_verb_form ("PASS", "PRES", "GER", 0, $principal_parts);
  if ($n == "not a valid form") { $n = " "; } else { $n = $n.", -a, -um"; }
  echo ''.$n.'<br>'."\n";

echo '<td bgcolor=#d8ecd8 valign=top><span class=tensehead><br>&nbsp;</span><p class=red>'."\n";




}


?>

</table>

</body>


<?PHP } ?>

</html>
