<?php header('Content-Type:text/html; charset=UTF-8'); ?>

<html>

<?PHP

function return_verb_form ($verb_voice, $verb_tense, $verb_mood, $verb_selector, $principal_parts) {

global $specidictionary;
$specidictionary = $principal_parts[0];

$build_a_verb = "";

if (($verb_voice == "ACT")) {

if (($verb_tense == "PRES") and (substr("$principal_parts[0]", -6) != "μαι")) {

if ($verb_mood == "IND") {

if ($principal_parts[0] == "εἰμί") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."εἰμί";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."εἶ";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ἐστί";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ἐσμέν";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ἐστέ";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."εἰσί";
}

} else if ($principal_parts[0] == "εἶμι") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."εἶμι";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."εἶ";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."εἶσι";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ἴμεν";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ἴτε";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ἴασι";
}
} else if ($principal_parts[0] == "οἶδα") {
if ($verb_selector[1] == 0) { 
  $build_a_verb = $build_a_verb."οἶδα";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."οἶσθα";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."οἶδε";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ἴσμεν";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ἴστε";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ἴσασι";
}
} else if ($principal_parts[0] == "φημί") {
if ($verb_selector[1] == 0) { 
   $build_a_verb = $build_a_verb."φημί";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."φῄς";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."φησί";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."φαμέν";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."φατέ";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."φασί";
}
} else if (substr("$principal_parts[0]", -2) == "ω") {
  
if (substr("$principal_parts[0]", -5) == "άω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶ';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾷς';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾷ';
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶμεν';
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶτε';
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶσι';
  }
} else if (substr("$principal_parts[0]", -5) == "έω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έω';
  } else {
    $build_a_verb = $build_a_verb.'ῶ';
  }
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖς';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖ';
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έομεν';
  } else {
    $build_a_verb = $build_a_verb.'οῦμεν';
  }
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖτε';
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έουσι';
  } else {
    $build_a_verb = $build_a_verb.'οῦσι';
  }
  }
} else if (substr("$principal_parts[0]", -5) == "όω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶ';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῖς';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῖ';
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ούμεν';
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦτε';
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦσι';
  }
} else {

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$principal_parts[0];
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."εις";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ει";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ομεν";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ετε";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ουσι";
  }
}
} else if (substr("$principal_parts[0]", -4) == "μι") {

$stem = substr("$principal_parts[0]", 0, -4);
$revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
$build_a_verb = $build_a_verb.$stem;
$build_a_verb = $build_a_verb."μι";
} else if ($verb_selector[1] == 1) {

$build_a_verb = $build_a_verb.$stem;
$build_a_verb = $build_a_verb."ς";
} else if ($verb_selector[1] == 2) {

$build_a_verb = $build_a_verb.$stem;
$build_a_verb = $build_a_verb."σι";
}

if ($stem == "ἵστη") {
  $stem = "ἵστα";
} else if ($stem == "πίμπρη") {
  $stem = "πίμπρα";
} else if (substr($stem, -2) == "η") {
  $stem = substr($stem, 0, -2)."ε";
} else if ($stem == "δίδω") {
  $stem = "δίδο";
}
$revarray = accent_scanner($stem);

if ($verb_selector[1] == 3) {
$build_a_verb = $build_a_verb.$stem;
$build_a_verb = $build_a_verb."μεν";
} else if ($verb_selector[1] == 4) {

$build_a_verb = $build_a_verb.$stem;
$build_a_verb = $build_a_verb."τε";
} else if ($verb_selector[1] == 5) {


if  ((substr($stem, -2) == "α") or ($stem == "ἵε")) {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶ';
} else {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'α';
}
$build_a_verb = $build_a_verb."σι";
}

}

} else if ($verb_mood == "IMP") {


  $revarray = accent_scanner(substr("$principal_parts[0]", 0, -2));

if ($principal_parts[0] == "εἰμί") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ἴσθι";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ἔστε";
   }
} else if ($principal_parts[0] == "εἶμι") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ἴθι";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ἴτε";
  }
} else if ($principal_parts[0] == "οἶδα") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ἴσθι";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ἴστε";
  }
} else if ($principal_parts[0] == "φημί") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."φάθι";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."φάτε";
  }
} else if (substr("$principal_parts[0]", -5) == "άω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
   if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'α';
   } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶτε';
  }
} else if (substr("$principal_parts[0]", -5) == "έω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
   if ($verb_selector[1] == 0) {
  if (count($revarray) == 0) {
    $build_a_verb = accent_clear($stem, $revarray);
    $build_a_verb = $build_a_verb.'εῖ';
  } else {
    $build_a_verb = acute_ult_stem($stem, $revarray);
    $build_a_verb = $build_a_verb.'ει';
  }
   } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖτε';
  }
} else if (substr("$principal_parts[0]", -5) == "όω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
   if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'ου';
   } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦτε';
  }
} else if (substr("$principal_parts[0]", -4) == "μι") {

$stem = substr("$principal_parts[0]", 0, -4);

if (substr($stem, -2) == "η") {
  if (($stem == "ἴστη") or ($stem == "πίμπρη")) {
   if ($verb_selector[1] == 0) {
    $build_a_verb = $build_a_verb.substr($stem, 0, -2)."η";
   } else if ($verb_selector[1] == 1) {
    $build_a_verb = $build_a_verb.substr($stem, 0, -2)."ατε";
    }
  } else {
   if ($verb_selector[1] == 0) {
    $build_a_verb = $build_a_verb.substr($stem, 0, -2)."ει";
   } else if ($verb_selector[1] == 1) {
    $build_a_verb = $build_a_verb.substr($stem, 0, -2)."ετε";
   }
  }
} else if (substr($stem, -2) == "ω") {
   if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.substr($stem, 0, -2)."ου";
   } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb.substr($stem, 0, -2)."οτε";
  }
} else if (substr($stem, -2) == "υ") {
   if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$stem;
   } else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb.$stem."τε";
  }
} 
} else {
   if ($verb_selector[1] == 0) {
  if (count($revarray) < 2) {
    $build_a_verb = circumflex_stem_if_long(substr("$principal_parts[0]", 0, -2), $revarray);
  } else {
    $build_a_verb = acute_penult_stem(substr("$principal_parts[0]", 0, -2), $revarray);
  }

  $build_a_verb = $build_a_verb."ε";
   } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ετε";
  }

}

} else if ($verb_mood == "SUB") {


if ($principal_parts[0] == "εἰμί") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ὦ";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ᾖς";
   } else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ᾖ";
   } else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ὦμεν";
   } else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ἦτε";
   } else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ὦσι";
   }
} else if ($principal_parts[0] == "εἶμι") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ἴω";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ἴῃς";
   } else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ἴη";
   } else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ἴωμεν";
   } else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ἴητε";
   } else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ἴωσι";
   }
} else if ($principal_parts[0] == "οἶδα") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."εἰδῶ";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."εἰδῇς";
   } else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."εἰδῇ";
   } else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."εἰδῶμεν";
   } else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."εἰδῆτε";
   } else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."εἰδῶσι";
   }

} else if ($principal_parts[0] == "φημί") {
   if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."φῶ";
   } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."φῇς";
   } else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."φῇ";
   } else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."φῶμεν";
   } else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."φῆτε";
   } else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."φῶσι";
   }

} else if (substr("$principal_parts[0]", -5) == "άω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶ';
   } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾷς';
   } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾷ';
   } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶμεν';
   } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶτε';
   } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶσι';
  }
} else if (substr("$principal_parts[0]", -5) == "έω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έω';
  } else {
    $build_a_verb = $build_a_verb.'ῶ';
  }
   } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έῃς';
  } else {
    $build_a_verb = $build_a_verb.'ῇς';
  }
   } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έῃ';
  } else {
    $build_a_verb = $build_a_verb.'ῇ';
  }
   } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έωμεν';
  } else {
    $build_a_verb = $build_a_verb.'ῶμεν';
  }
   } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έητε';
  } else {
    $build_a_verb = $build_a_verb.'ῆτε';
  }
   } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έωσι';
  } else {
    $build_a_verb = $build_a_verb.'ῶσι';
  }
  }
} else if (substr("$principal_parts[0]", -5) == "όω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶ';
   } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῖς';
   } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῖ';
   } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶμεν';
   } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶτε';
   } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶσι';
  }
} else {


if (substr("$principal_parts[0]", -2) == "ω") {
  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$principal_parts[0];
   } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ῃς";
   } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ῃ";
   } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ωμεν";
   } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ητε";
   } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ωσι";
  }

} else if (substr("$principal_parts[0]", -4) == "μι") {

$stem = substr("$principal_parts[0]", 0, -6);
$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύω";
} else {
  $build_a_verb = $build_a_verb."ῶ";
}
} else if ($verb_selector[1] == 1) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύῃς";
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
  $build_a_verb = $build_a_verb."ῷς";
} else {
  $build_a_verb = $build_a_verb."ῇς";
}
} else if ($verb_selector[1] == 2) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύῃ";
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
  $build_a_verb = $build_a_verb."ῷ";
} else {
  $build_a_verb = $build_a_verb."ῇ";
}
} else if ($verb_selector[1] == 3) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύωμεν";
} else {
  $build_a_verb = $build_a_verb."ῶμεν";
}
} else if ($verb_selector[1] == 4) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύητε";
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
  $build_a_verb = $build_a_verb."ῶτε";
} else {
  $build_a_verb = $build_a_verb."ῆτε";
}
} else if ($verb_selector[1] == 5) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύωσι";
} else {
  $build_a_verb = $build_a_verb."ῶσι";
}
}

}

}

} else if ($verb_mood == "OPT") {


if ($principal_parts[0] == "εἰμί") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."εἴην";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."εἴης";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."εἴη";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."εἶμεν";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."εἶτε";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."εἶεν";
}
} else if ($principal_parts[0] == "εἶμι") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ἴοιμι";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ἴοις";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ἴοι";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ἴοιμεν";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ἴοιτε";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ἴοιεν";
}
} else if ($principal_parts[0] == "οἶδα") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."εἰδείην";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."εἰδείης";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."εἰδείη";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."εἰδεῖμεν";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."εἰδεῖτε";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."εἰδεῖεν";
}
} else if ($principal_parts[0] == "φημί") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."φαίην";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."φαίης";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."φαίη";
} else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."φαῖμεν";
} else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."φαίητε";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."φαῖεν";
}
} else if (substr("$principal_parts[0]", -2) == "ω") {

if (substr("$principal_parts[0]", -5) == "άω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῴην';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῴης';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῴη';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῷμεν';
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῷτε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῷεν';
}
} else if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -5) == "όω")) {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιμι';
  } else {
    $build_a_verb = $build_a_verb.'οίην';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοις';
  } else {
    $build_a_verb = $build_a_verb.'οίης';
  }
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοι';
  } else {
    $build_a_verb = $build_a_verb.'οίη';
  }
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιμεν';
  } else {
    $build_a_verb = $build_a_verb.'οῖμεν';
  }
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιτε';
  } else {
    $build_a_verb = $build_a_verb.'οῖτε';
  }
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιεν';
  } else {
    $build_a_verb = $build_a_verb.'οῖεν';
  }
  }
} else {

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."οιμι";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."οις";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."οι";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."οιμεν";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."οιτε";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."οιεν";
  }

}
} else if (substr("$principal_parts[0]", -4) == "μι") {

$stem = substr("$principal_parts[0]", 0, -6);

if (substr("$principal_parts[0]", -6, 2) == "η") {
  if (($stem == "ἵστ") or ($stem == "πίμπρ")) {
    $stem = $stem."α";
  } else {
    $stem = $stem."ε";
  }
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
    $stem = $stem."ο";
}

$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύοιμι";
} else {
  $build_a_verb = $build_a_verb."ίην";
}
} else if ($verb_selector[1] == 1) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύοις";
} else {
  $build_a_verb = $build_a_verb."ίης";
}
} else if ($verb_selector[1] == 2) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύοι";
} else {
  $build_a_verb = $build_a_verb."ίη";
}
} else if ($verb_selector[1] == 3) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύοιμεν";
} else {
  $build_a_verb = $build_a_verb."ῖμεν";
}
} else if ($verb_selector[1] == 4) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύοιτε";
} else {
  $build_a_verb = $build_a_verb."ῖτε";
}
} else if ($verb_selector[1] == 5) {

$build_a_verb = accent_clear($stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "υ") {
  $build_a_verb = $build_a_verb."ύοιεν";
} else {
  $build_a_verb = $build_a_verb."ῖεν";
}
}


}

} else if ($verb_mood == "INF") {


if ($principal_parts[0] == "εἰμί") {
   $build_a_verb = $build_a_verb."εἶναι";

} else if ($principal_parts[0] == "εἶμι") {
   $build_a_verb = $build_a_verb."ἰέναι";

} else if ($principal_parts[0] == "οἶδα") {
   $build_a_verb = $build_a_verb."εἰδέναι";

} else if ($principal_parts[0] == "φημί") {
   $build_a_verb = $build_a_verb."φάναι";

} else if (substr("$principal_parts[0]", -5) == "άω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶν';
  
} else if (substr("$principal_parts[0]", -5) == "έω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖν';
  
} else if (substr("$principal_parts[0]", -5) == "όω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦν';
  
} else if (substr("$principal_parts[0]", -4) == "μι") {

$stem = substr("$principal_parts[0]", 0, -6);

if (substr("$principal_parts[0]", -6, 2) == "η") {
  if (($stem == "ἵστ") or ($stem == "πίμπρ")) {
    $stem = $stem."α";
  } else {
    $stem = $stem."ε";
  }
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
    $stem = $stem."ο";
} else if (substr("$principal_parts[0]", -6, 2) == "υ") {
    $stem = $stem."υ";
}

$revarray = accent_scanner($stem);

$build_a_verb = acute_ult_stem($stem, $revarray);
$build_a_verb = $build_a_verb."ναι";

} else {
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ειν";

}

} else if ($verb_mood == "PART") {


if ($principal_parts[0] == "εἰμί") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ὤν";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."οὖσα";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ὄν";
}
} else if ($principal_parts[0] == "εἶμι") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ἰών";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ἰοῦσα";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ἰόν";
}
} else if ($principal_parts[0] == "οἶδα") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."εἰδώς";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."εἰδυῖα";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."εἰδός";
}
} else if ($principal_parts[0] == "φημί") {
if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."φάς";
} else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."φᾶσα";
} else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."φάν";
}
} else if (substr("$principal_parts[0]", -5) == "άω") {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶν';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶσα';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶν';
}
} else if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -5) == "όω")) {
  $stem = substr("$principal_parts[0]", 0, -5);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if ((substr("$principal_parts[0]", -5) == "έω") and (count($revarray) == 0)) {
    $build_a_verb = $build_a_verb.'έων';
  } else {
    $build_a_verb = $build_a_verb.'ῶν';
  }
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  if ((substr("$principal_parts[0]", -5) == "έω") and (count($revarray) == 0)) {
    $build_a_verb = $build_a_verb.'έουσα';
  } else {
    $build_a_verb = $build_a_verb.'οῦσα';
  }
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  if ((substr("$principal_parts[0]", -5) == "έω") and (count($revarray) == 0)) {
    $build_a_verb = $build_a_verb.'έον';
  } else {
    $build_a_verb = $build_a_verb.'οῦν';
  }
  }
} else if (substr("$principal_parts[0]", -4) == "μι") {

$stem = substr("$principal_parts[0]", 0, -6);

if (substr("$principal_parts[0]", -6, 2) == "η") {
  if (($stem == "ἵστ") or ($stem == "πίμπρ")) {
    $stem = $stem."α";
  } else {
    $stem = $stem."ε";
  }
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
    $stem = $stem."ο";
}

$revarray = accent_scanner($stem);



if (substr($stem, -2) == "α") {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'άς';
    } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσα';
    } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'άν';
  }
} else if (substr($stem, -2) == "ε") {
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ίς';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῖσα';
  } else if ($verb_selector[1] == 2) {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'έν';
  }
} else if (substr($stem, -2) == "ο") {
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ύς';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῦσα';
  } else if ($verb_selector[1] == 2) {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'όν';
  }
} else if (substr("$principal_parts[0]", -6, 2) == "υ") {
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ύς';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῦσα';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ύν';
  }
}

} else {
  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ων";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  $build_a_verb = $build_a_verb."ουσα";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[0]", 0, -2);
  if (($build_a_verb != "φύ") && substr($build_a_verb, -3) == "ύ") {
    $build_a_verb = substr($build_a_verb, 0, -3)."ῦ";
  }
  $build_a_verb = $build_a_verb."ον";
  }
}
}

} else if (($verb_tense == "IMP") and (substr("$principal_parts[0]", -6) != "μαι")) {

if ($principal_parts[0] == "εἰμί") {
  if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ἦ";
  } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ἦσθα";
  } else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ἦν";
  } else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ἦμεν";
  } else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ἦτε";
  } else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ἦσαν";
  }
} else if ($principal_parts[0] == "εἶμι") {
  if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ᾖα";
  } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ᾔεισθα";
  } else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ᾔειν";
  } else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ᾖμεν";
  } else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ᾖτε";
  } else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ᾔεσαν";
  }
} else if ($principal_parts[0] == "οἶδα") {
  if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ᾔδη";
  } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ᾔδησθα";
  } else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ᾔδει";
  } else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ᾖσμεν";
  } else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ᾖστε";
  } else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ᾖσαν";
  }
} else if ($principal_parts[0] == "φημί") {
  if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb."ἔφην";
  } else if ($verb_selector[1] == 1) {
   $build_a_verb = $build_a_verb."ἔφησθα";
  } else if ($verb_selector[1] == 2) {
   $build_a_verb = $build_a_verb."ἔφη";
  } else if ($verb_selector[1] == 3) {
   $build_a_verb = $build_a_verb."ἔφαμεν";
  } else if ($verb_selector[1] == 4) {
   $build_a_verb = $build_a_verb."ἔφατε";
  } else if ($verb_selector[1] == 5) {
   $build_a_verb = $build_a_verb."ἔφασαν";
  }
} else if (substr("$principal_parts[0]", -5) == "άω") {
  $stem = add_augment(substr("$principal_parts[0]", 0, -5));
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'ων';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'ας';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'α';
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶμεν';
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶτε';
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'ων';
  }
} else if (substr("$principal_parts[0]", -5) == "έω") {
  $stem = add_augment(substr("$principal_parts[0]", 0, -5));
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  if (count($revarray) == 1 && accent_change(substr($stem, 0, 3), -1, -1, 0) != "ῃ") {
    $build_a_verb = accent_clear($stem, $revarray);
    $build_a_verb = $build_a_verb.'έον';
  } else {
    $build_a_verb = acute_ult_stem($stem, $revarray);
    $build_a_verb = $build_a_verb.'ουν';
  }
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'εις';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'ει';
  } else if ($verb_selector[1] == 3) {
  if (count($revarray) == 1 && accent_change(substr($stem, 0, 3), -1, -1, 0) != "ῃ") {
    $build_a_verb = accent_clear($stem, $revarray);
    $build_a_verb = $build_a_verb.'έομεν';
  } else {
    $build_a_verb = accent_clear($stem, $revarray);
    $build_a_verb = $build_a_verb.'οῦμεν';
  }
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖτε';
  } else if ($verb_selector[1] == 5) {
  if (count($revarray) == 1 && accent_change(substr($stem, 0, 3), -1, -1, 0) != "ῃ") {
    $build_a_verb = accent_clear($stem, $revarray);
    $build_a_verb = $build_a_verb.'έον';
  } else {
    $build_a_verb = acute_ult_stem($stem, $revarray);
    $build_a_verb = $build_a_verb.'ουν';
  }
  }
} else if (substr("$principal_parts[0]", -5) == "όω") {
  $stem = add_augment(substr("$principal_parts[0]", 0, -5));
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'ουν';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'ους';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'ου';
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦμεν';
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦτε';
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb.'ουν';
  }
} else if (substr("$principal_parts[0]", -4) == "μι") {

$augmented_stem = add_augment(substr("$principal_parts[0]", 0, -6));
$revarray = accent_scanner($augmented_stem);

  if ($verb_selector[1] == 0) {
$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "η") {
       $build_a_verb = $build_a_verb."ην";
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
       $build_a_verb = $build_a_verb."ουν";
} else if (substr("$principal_parts[0]", -6, 2) == "υ") {
        $build_a_verb = $build_a_verb."υν";
}
  } else if ($verb_selector[1] == 1) {

$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($augmented_stem == "ἱστ") or ($augmented_stem == "ἐπιμπρ")) {
       $build_a_verb = $build_a_verb."ης";
    } else {
        $build_a_verb = $build_a_verb."εις";
    }
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
       $build_a_verb = $build_a_verb."ους";
} else if (substr("$principal_parts[0]", -6, 2) == "υ") {
        $build_a_verb = $build_a_verb."υς";
}
  } else if ($verb_selector[1] == 2) {

$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($augmented_stem == "ἱστ") or ($augmented_stem == "ἐπιμπρ")) {
       $build_a_verb = $build_a_verb."η";
    } else {
        $build_a_verb = $build_a_verb."ει";
    }
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
       $build_a_verb = $build_a_verb."ου";
} else if (substr("$principal_parts[0]", -6, 2) == "υ") {
        $build_a_verb = $build_a_verb."υ";
}
  } else if ($verb_selector[1] == 3) {

$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($augmented_stem == "ἱστ") or ($augmented_stem == "ἐπιμπρ")) {
       $build_a_verb = $build_a_verb."αμεν";
    } else {
        $build_a_verb = $build_a_verb."εμεν";
    }
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
       $build_a_verb = $build_a_verb."ομεν";
} else if (substr("$principal_parts[0]", -6, 2) == "υ") {
        $build_a_verb = $build_a_verb."υμεν";
}
  } else if ($verb_selector[1] == 4) {

$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($augmented_stem == "ἱστ") or ($augmented_stem == "ἐπιμπρ")) {
       $build_a_verb = $build_a_verb."ατε";
    } else {
        $build_a_verb = $build_a_verb."ετε";
    }
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
       $build_a_verb = $build_a_verb."οτε";
} else if (substr("$principal_parts[0]", -6, 2) == "υ") {
        $build_a_verb = $build_a_verb."υτε";
}
  } else if ($verb_selector[1] == 5) {

$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($augmented_stem == "ἱστ") or ($augmented_stem == "ἐπιμπρ")) {
       $build_a_verb = $build_a_verb."ασαν";
    } else {
        $build_a_verb = $build_a_verb."εσαν";
    }
} else if (substr("$principal_parts[0]", -6, 2) == "ω") {
       $build_a_verb = $build_a_verb."οσαν";
} else if (substr("$principal_parts[0]", -6, 2) == "υ") {
        $build_a_verb = $build_a_verb."υσαν";
}
}

} else {

$augmented_stem = add_augment(substr("$principal_parts[0]", 0, -2));
$revarray = accent_scanner($augmented_stem);

if ($verb_selector[1] == 0) {
  if (count($revarray) < 2) {
  $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  } else {
  $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ον";
  } else if ($verb_selector[1] == 1) {

  if (count($revarray) < 2) {
  $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  } else {
  $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ες";
  } else if ($verb_selector[1] == 2) {

  if (count($revarray) < 2) {
  $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  } else {
  $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ε";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ομεν";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ετε";
  } else if ($verb_selector[1] == 5) {

  if (count($revarray) < 2) {
  $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  } else {
  $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ον";
  }
}


} else if (($verb_tense == "FUT") and (substr($principal_parts[1], -6) != "μαι") and ($principal_parts[1] != "-")) {



if ($verb_mood == "IND") {


if (substr("$principal_parts[1]", -2) == "ω") {


if (substr("$principal_parts[1]", -5) == "άω") {
  $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
    $build_a_verb = accent_clear($stem, $revarray);
    $build_a_verb = $build_a_verb.'ῶ';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾷς';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾷ';
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άομεν';
  } else {
    $build_a_verb = $build_a_verb.'ῶμεν';
  }
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶτε';
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άουσι';
  } else {
    $build_a_verb = $build_a_verb.'ῶσι';
  }
  }
} else if (substr("$principal_parts[1]", -5) == "έω") {
  $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έω';
  } else {
    $build_a_verb = $build_a_verb.'ῶ';
  }
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖς';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖ';
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έομεν';
  } else {
    $build_a_verb = $build_a_verb.'οῦμεν';
  }
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖτε';
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έουσι';
  } else {
    $build_a_verb = $build_a_verb.'οῦσι';
  }
  }
} else {

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$principal_parts[1];
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."εις";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."ει";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."ομεν";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."ετε";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."ουσι";
  }

}

}

} else if ($verb_mood == "OPT") {


if (substr("$principal_parts[1]", -2) == "ω") {


if (substr("$principal_parts[1]", -5) == "άω") {
  $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άοιμι';
  } else {
    $build_a_verb = $build_a_verb.'ῷμι';
  }
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῷς';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῷ';
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άοιμεν';
  } else {
    $build_a_verb = $build_a_verb.'ῷμεν';
  }
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῷτε';
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άοιεν';
  } else {
    $build_a_verb = $build_a_verb.'ῷεν';
  }
  }
}  else if (substr("$principal_parts[1]", -5) == "έω") {
  $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);
  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιμι';
  } else {
    $build_a_verb = $build_a_verb.'οῖμι';
  }
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῖς';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῖ';
  } else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιμεν';
  } else {
    $build_a_verb = $build_a_verb.'οῖμεν';
  }
  } else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῖτε';
  } else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιεν';
  } else {
    $build_a_verb = $build_a_verb.'οῖεν';
  }
  }
} else {

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."οιμι";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."οις";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."οι";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."οιμεν";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."οιτε";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."οιεν";
  }
}
}

} else if ($verb_mood == "INF") {


if (substr("$principal_parts[1]", -5) == "άω") {
  $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶν';
} else if (substr("$principal_parts[1]", -5) == "έω") {
  $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖν';

} else {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."ειν";

}

} else if ($verb_mood == "PART") {


if (substr("$principal_parts[1]", -5) == "άω") {
  $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);

  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶν';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶσα';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ῶν";
  }
} else if (substr("$principal_parts[1]", -5) == "έω") {
  $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);

  if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶν';
  } else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦσα';
  } else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."οῦν";
  }

} else {

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."ων";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
  $build_a_verb = $build_a_verb."ουσα";
  } else if ($verb_selector[1] == 2) {

     $build_a_verb = $build_a_verb.substr("$principal_parts[1]", 0, -2);
     if ($build_a_verb == 'θήσ') {
         $build_a_verb = 'θῆσ';
      }
     if (($build_a_verb != "φύσ") && substr($build_a_verb, -5) == "ύσ") {
       $build_a_verb = substr($build_a_verb, 0, -5)."ῦσ";
     }
     $build_a_verb = $build_a_verb."ον";
  }

}

}

} else if (($verb_tense == "AOR") and ($principal_parts[2] != "-")) {



 if ($verb_mood == "IND") {


 if (substr("$principal_parts[2]", -2) == "α") {

  $revarray = accent_scanner(substr("$principal_parts[2]", 0, -2));

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$principal_parts[2];
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."ας";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."ε";
} else if ($verb_selector[1] == 3) {

  if (substr("$principal_parts[2]", -6) == "ηκα") {
     $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -6);
     $build_a_verb = $build_a_verb."εμεν";
  } else if ("$principal_parts[2]" == "ἥκα") {
      $build_a_verb = $build_a_verb."εἷμεν";
  } else if (substr("$principal_parts[2]", -6) == "ωκα") {
     $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -6);
     $build_a_verb = $build_a_verb."ομεν";
  } else {
    $build_a_verb = acute_ult_stem(substr("$principal_parts[2]", 0, -2), $revarray);
    $build_a_verb = $build_a_verb."αμεν";
  }
} else if ($verb_selector[1] == 4) {

  if (substr("$principal_parts[2]", -6) == "ηκα") {
     $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -6);
     $build_a_verb = $build_a_verb."ετε";
    
  } else if ("$principal_parts[2]" == "ἥκα") {
      $build_a_verb = $build_a_verb."εἷτε";
    
  } else if (substr("$principal_parts[2]", -6) == "ωκα") {
     $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -6);
     $build_a_verb = $build_a_verb."οτε";
    
  } else {
    $build_a_verb = acute_ult_stem(substr("$principal_parts[2]", 0, -2), $revarray);
    $build_a_verb = $build_a_verb."ατε";
    
  }

} else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."αν";
  
}
}

else if (substr("$principal_parts[2]", -4) == "ον") {

$augmented_stem = substr("$principal_parts[2]", 0, -4);
$revarray = accent_scanner($augmented_stem);

if ($verb_selector[1] == 0) {
  if (count($revarray) < 2) {
  $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  } else {
  $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ον";
} else if ($verb_selector[1] == 1) {

  if (count($revarray) < 2) {
  $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  } else {
  $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ες";
} else if ($verb_selector[1] == 2) {

  if (count($revarray) < 2) {
  $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  } else {
  $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ε";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ομεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ετε";
} else if ($verb_selector[1] == 5) {

  if (count($revarray) < 2) {
  $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  } else {
  $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ον";
  }

} else if ((substr("$principal_parts[2]", -2) == "ν") and (substr("$principal_parts[2]", -6) != "μην")) {

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."ν";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."ς";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
} else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."μεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."τε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."σαν";
  }
}

} else if ($verb_mood == "IMP") {


if (substr("$principal_parts[2]", -2) == "α") {

   if (substr("$principal_parts[2]", -6) == "ηκα") {
         $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -6));
  if ($verb_selector[1] == 0) {
         $build_a_verb = $build_a_verb."$unaugmented_stem"."ές";    
} else if ($verb_selector[1] == 1) {
         $build_a_verb = $build_a_verb."$unaugmented_stem"."έτε";
}
   } else if ("$principal_parts[2]" == "ἧκα") {
  if ($verb_selector[1] == 0) {
         $build_a_verb = $build_a_verb."ἕς";    
} else if ($verb_selector[1] == 1) {
         $build_a_verb = $build_a_verb."ἕτε";
}
   } else if (substr("$principal_parts[2]", -6) == "ωκα") {
         $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -6));
  if ($verb_selector[1] == 0) {
         $build_a_verb = $build_a_verb."$unaugmented_stem"."ός";    
} else if ($verb_selector[1] == 1) {
         $build_a_verb = $build_a_verb."$unaugmented_stem"."ότε";
}
   } else {

    $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
    $revarray = accent_scanner($unaugmented_stem);

  if ($verb_selector[1] == 0) {
  if (count($revarray) < 2) {
    $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  } else {
    $build_a_verb = acute_penult_stem($unaugmented_stem, $revarray);
  }

  $build_a_verb = $build_a_verb."ον";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ατε";
  }
}
} else if (substr("$principal_parts[2]", -4) == "ον") {

   if ($principal_parts[2] == "εἶδον") {
      $unaugmented_stem = "ἴδ";
   } else {
      $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -4));
   }
$revarray = accent_scanner($unaugmented_stem);
if ($verb_selector[1] == 0) {
   if ($principal_parts[2] == "εἶδον" || $principal_parts[2] == "ἔλαβον" || $principal_parts[2] == "ηὗρον" || $principal_parts[2] == "εἶπον" || $principal_parts[2] == "ἦλθον") {
      $build_a_verb = accent_clear($unaugmented_stem, $revarray);
      $revarray = [];
   } else if (count($revarray) > 1) {
     $build_a_verb = acute_penult_stem($unaugmented_stem, $revarray);
   } else {
    $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
   } 
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."έ";     
  } else {
     $build_a_verb = $build_a_verb."ε";
  }
} else if ($verb_selector[1] == 1) {
$build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."έτε";     
  } else {
     $build_a_verb = $build_a_verb."ετε";
  }
}

} else if ((substr("$principal_parts[2]", -2) == "ν") and (substr("$principal_parts[2]", -6) != "μην")) {

$unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
$revarray = accent_scanner($unaugmented_stem);
  if ($verb_selector[1] == 0) {
  if (count($revarray) < 2) {
    $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  } else {
    $build_a_verb = acute_penult_stem($unaugmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."θι";
} else if ($verb_selector[1] == 1) {

  if (count($revarray) < 2) {
    $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  } else {
    $build_a_verb = acute_penult_stem($unaugmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."τε";
  }


}

} else if ($verb_mood == "SUB") {


if ($principal_parts[2] == "ἧκα") {
if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ὧ";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."ᾗς";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."ᾗ";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."ὧμεν";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."ἧτε";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."ὧσι";
}
} else if ((substr("$principal_parts[2]", -2) == "α") and ((substr("$principal_parts[2]", -4) != "κα") or (substr("$principal_parts[2]", -6) == "γκα"))) {

$unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
 $revarray = accent_scanner($unaugmented_stem, 0, -2);

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ω";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ῃς";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ῃ";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ωμεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ητε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ωσι";
}

} else if (substr("$principal_parts[2]", -4) == "ον") {

   if ($principal_parts[2] == "εἶδον") {
      $unaugmented_stem = "ἴδ";
   } else {
      $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -4));
   }
$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."ῶ";     
  } else {
     $build_a_verb = $build_a_verb."ω";
  }
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."ῇς";     
  } else {
     $build_a_verb = $build_a_verb."ῃς";
  }
} else if ($verb_selector[1] == 2) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."ῇ";     
  } else {
     $build_a_verb = $build_a_verb."ῃ";
  }
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."ῶμεν";     
  } else {
     $build_a_verb = $build_a_verb."ωμεν";
  }
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."ῆτε";     
  } else {
     $build_a_verb = $build_a_verb."ητε";
  }
} else if ($verb_selector[1] == 5) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."ῶσι";     
  } else {
     $build_a_verb = $build_a_verb."ωσι";
  }
  }

} else if (((substr("$principal_parts[2]", -2) == "ν") and (substr("$principal_parts[2]", -6) != "μην")) or (substr("$principal_parts[2]", -4) == "κα")) {


  if ((substr("$principal_parts[2]", -2) == "ν")) {
     $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
   } else {
     $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -4));
   }
$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.substr($unaugmented_stem, 0, -2);
  $build_a_verb = $build_a_verb.'ῶ';
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr($unaugmented_stem, 0, -2);
  if (substr($unaugmented_stem, -2) == "α") {
    $build_a_verb = $build_a_verb.'ᾷς';
  } else if (substr($unaugmented_stem, -2) == "η") {
    $build_a_verb = $build_a_verb.'ῇς';
  } else if (substr($unaugmented_stem, -2) == "υ") {
    $build_a_verb = $build_a_verb.'υῖς';
  } else if (substr($unaugmented_stem, -2) == "ω") {
    $build_a_verb = $build_a_verb.'ῷς';
  }
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr($unaugmented_stem, 0, -2);
  if (substr($unaugmented_stem, -2) == "α") {
    $build_a_verb = $build_a_verb.'ᾷ';
  } else if (substr($unaugmented_stem, -2) == "η") {
    $build_a_verb = $build_a_verb.'ῇ';
  } else if (substr($unaugmented_stem, -2) == "υ") {
    $build_a_verb = $build_a_verb.'υῖ';
  } else if (substr($unaugmented_stem, -2) == "ω") {
    $build_a_verb = $build_a_verb.'ῷ';
  }
} else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb.substr($unaugmented_stem, 0, -2);
  $build_a_verb = $build_a_verb.'ῶμεν';
} else if ($verb_selector[1] == 4) {

  if (count($revarray) < 2) {
    $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  } else {
    $build_a_verb = acute_penult_stem($unaugmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."τε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.substr($unaugmented_stem, 0, -2);
  $build_a_verb = $build_a_verb.'ῶσι';
}

}

} else if ($verb_mood == "OPT") {

if ($principal_parts[2] == "ἧκα") {
if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."εἵην";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."εἵης";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."εἵη";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."εἷμεν";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."εἷτε";
} else if ($verb_selector[1] == 5) {;
  $build_a_verb = $build_a_verb."εἷεν";
 }
} else if ((substr("$principal_parts[2]", -2) == "α") and ((substr("$principal_parts[2]", -4) != "κα") or (substr("$principal_parts[2]", -6) == "γκα"))) {

$unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
 $revarray = accent_scanner($unaugmented_stem, 0, -2);

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αιμι";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ειας";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ειε";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αιμεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αιτε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ειαν";
}

} else if (substr("$principal_parts[2]", -4) == "ον") {

   if ($principal_parts[2] == "εἶδον") {
      $unaugmented_stem = "ἴδ";
   } else {
      $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -4));
   }
$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."οῖμι";     
  } else {
     $build_a_verb = $build_a_verb."οιμι";
  }
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."οῖς";     
  } else {
     $build_a_verb = $build_a_verb."οις";
  }
} else if ($verb_selector[1] == 2) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."οῖ";     
  } else {
     $build_a_verb = $build_a_verb."οι";
  }
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."οῖμεν";     
  } else {
     $build_a_verb = $build_a_verb."οιμεν";
  }
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."οῖτε";     
  } else {
     $build_a_verb = $build_a_verb."οιτε";
  }
} else if ($verb_selector[1] == 5) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  if (count($revarray) == 0) {  
     $build_a_verb = $build_a_verb."οῖεν";     
  } else {
     $build_a_verb = $build_a_verb."οιεν";
  }
  }

} else if (((substr("$principal_parts[2]", -2) == "ν") and (substr("$principal_parts[2]", -6) != "μην")) or (substr("$principal_parts[2]", -4) == "κα")) {

  if (substr("$principal_parts[2]", -2) == "ν") {
     $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
   } else {
     $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -4));
   }

if ((substr($unaugmented_stem, -2) == "α") or (substr($unaugmented_stem, -2) == "η")) {
  $unaugmented_stem = substr($unaugmented_stem, 0, -2);
  if (($principal_parts[2] == "ἔστην") or ($principal_parts[2] == "ἔφθην") or ($principal_parts[2] == "ἔβην")) {
      $unaugmented_stem = $unaugmented_stem."αι";
   } else {
      $unaugmented_stem = $unaugmented_stem."ει";
   }
} else if (substr($unaugmented_stem, -2) == "ω") {
  $unaugmented_stem = substr($unaugmented_stem, 0, -2);
  $unaugmented_stem = $unaugmented_stem."οι";
}

$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
$build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ην";
} else if ($verb_selector[1] == 1) {

$build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ης";
} else if ($verb_selector[1] == 2) {

$build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."η";
} else if ($verb_selector[1] == 3) {

$build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."μεν";
} else if ($verb_selector[1] == 4) {

$build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."τε";
} else if ($verb_selector[1] == 5) {

$build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."εν";
  }
}


} else if ($verb_mood == "INF") {

if ($principal_parts[2] == "ἧκα") {
  $build_a_verb = $build_a_verb."εἵναι";
} else if ((substr("$principal_parts[2]", -2) == "α") and ((substr("$principal_parts[2]", -4) != "κα") or (substr("$principal_parts[2]", -6) == "γκα"))) {

$unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
$revarray = accent_scanner($unaugmented_stem, 0, -2);

$build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray)."αι";
  
} else if (substr("$principal_parts[2]", -4) == "ον") {

   if ($principal_parts[2] == "εἶδον") {
      $unaugmented_stem = "ἴδ";
   } else {
      $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -4));
   }
$revarray = accent_scanner($unaugmented_stem);

$build_a_verb = accent_clear($unaugmented_stem, $revarray);
$build_a_verb = $build_a_verb."εῖν";
 
} else if (((substr("$principal_parts[2]", -2) == "ν") and (substr("$principal_parts[2]", -6) != "μην")) or (substr("$principal_parts[2]", -4) == "κα")) {

  if (substr("$principal_parts[2]", -2) == "ν") {
     $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
   } else {
    $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -6));
    if (substr("$principal_parts[2]", -6, 2) == "η") {
         $unaugmented_stem = $unaugmented_stem."ει";
     } else if (substr("$principal_parts[2]", -6, 2) == "ω") {
        $unaugmented_stem = $unaugmented_stem."ου";
     }
   }
  $revarray = accent_scanner($unaugmented_stem);

  if (count($revarray) < 2) {
    $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  } else {
    $build_a_verb = acute_penult_stem($unaugmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ναι";


  
}

} else if ($verb_mood == "PART") {

if ($principal_parts[2] == "ἧκα") {
if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."εἵς";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."εἷσα";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."ἕν";
  }
} else if ((substr("$principal_parts[2]", -2) == "α") and ((substr("$principal_parts[2]", -4) != "κα") or (substr("$principal_parts[2]", -6) == "γκα"))) {

$unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ας";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ασα";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αν";
  }

} else if (substr("$principal_parts[2]", -4) == "ον") {

   if ($principal_parts[2] == "εἶδον") {
      $unaugmented_stem = "ἴδ";
   } else {
      $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -4));
   }
$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
$build_a_verb = accent_clear($unaugmented_stem, $revarray);
$build_a_verb = $build_a_verb."ών";
} else if ($verb_selector[1] == 1) {

$build_a_verb = accent_clear($unaugmented_stem, $revarray);
$build_a_verb = $build_a_verb."οῦσα";
} else if ($verb_selector[1] == 2) {

$build_a_verb = accent_clear($unaugmented_stem, $revarray);
$build_a_verb = $build_a_verb."όν";
}

} else if (((substr("$principal_parts[2]", -2) == "ν") and (substr("$principal_parts[2]", -6) != "μην")) or (substr("$principal_parts[2]", -4) == "κα")) {

  if (substr("$principal_parts[2]", -2) == "ν") {
     $stem = remove_augment(substr("$principal_parts[2]", 0, -2));
     if (substr("$principal_parts[2]", -4, 2) == "η") {
         if (($stem == "βη") or ($stem == "στη") or ($stem == "φθη")) {
             $stem = substr($stem, 0, -2)."α";
         } else {
              $stem = substr($stem, 0, -2)."ε";
        }
    } else if (substr("$principal_parts[2]", -4, 2) == "ω") {
        $stem = substr($stem, 0, -2)."ο";
    }
   } else {
     $stem = remove_augment(substr("$principal_parts[2]", 0, -4));
     if (substr("$principal_parts[2]", -6, 2) == "η") {
         if ($stem == "πιμπρ") {
             $stem = substr($stem, 0, -2)."α";
         } else {
              $stem = substr($stem, 0, -2)."ε";
        }
    } else if (substr("$principal_parts[2]", -6, 2) == "ω") {
        $stem = substr($stem, 0, -2)."ο";
    }
   }
$revarray = accent_scanner($stem);

if (substr($stem, -2) == "α") {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'άς';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσα';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'άν';
  }
} else if (substr($stem, -2) == "ε") {
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ίς';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῖσα';
} else if ($verb_selector[1] == 2) {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'έν';
  }
} else if (substr($stem, -2) == "ο") {
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ύς';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῦσα';
} else if ($verb_selector[1] == 2) {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'όν';
  }
} else if (substr("$principal_parts[2]", -4, 2) == "υ") {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ύς';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῦσα';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ύν';
  }
}

}
}


} else if (($verb_tense == "PER") and ($principal_parts[3] != "-")) {

if ($verb_mood == "IND") {

if (substr("$principal_parts[3]", -2) == "α") {

 $revarray = accent_scanner(substr("$principal_parts[3]", 0, -2));

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$principal_parts[3];
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[3]", 0, -2);
  $build_a_verb = $build_a_verb."ας";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[3]", 0, -2);
  $build_a_verb = $build_a_verb."ε";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."αμεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ατε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ασι";
  }
}

} else if ($verb_mood == "SUB") {


 $revarray = accent_scanner(substr("$principal_parts[3]", 0, -2));

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ω";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ῃς";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ῃ";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ωμεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ητε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ωσι";
  }

} else if ($verb_mood == "OPT") {

 $revarray = accent_scanner(substr("$principal_parts[3]", 0, -2));

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."οιμι";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."οις";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."οι";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."οιμεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."οιτε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = acute_ult_stem(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."οιεν";
}

} else if ($verb_mood == "INF") {


 $revarray = accent_scanner(substr("$principal_parts[3]", 0, -2));

  $build_a_verb = accent_clear(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."έναι";
  

} else if ($verb_mood == "PART") {

 $revarray = accent_scanner(substr("$principal_parts[3]", 0, -2));

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ώς";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."υῖα";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear(substr("$principal_parts[3]", 0, -2), $revarray);
  $build_a_verb = $build_a_verb."ός";
}

}

} else if (($verb_tense == "PLU") and ($principal_parts[3] != "-")) {

   if ($principal_parts[3] != "εἶρηκα") {
      $augmented_stem = add_augment(substr("$principal_parts[3]", 0, -2));
   } else {
      $augmented_stem = substr("$principal_parts[3]", 0, -2);
   }
$revarray = accent_scanner($augmented_stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."η";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ης";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ει";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."εμεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ετε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."εσαν";
  }
}

} else {

if (($verb_tense == "PRES") and ((substr("$principal_parts[0]", -6) != "μαι") or ($verb_voice == "MID"))) {


if ($verb_mood == "IND") {


if ((substr("$principal_parts[0]", -2) == "ω") or (substr("$principal_parts[0]", -8) == "ομαι")) {

if ((substr("$principal_parts[0]", -5) == "άω") or (substr("$principal_parts[0]", -11) == "άομαι")) {
  if (substr("$principal_parts[0]", -5) == "άω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶμαι';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾷ';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶται';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ώμεθα';
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶνται';
  }
} else if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -11) == "έομαι")) {
  if (substr("$principal_parts[0]", -5) == "έω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έομαι';
  } else {
    $build_a_verb = $build_a_verb.'οῦμαι';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖ';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖται';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'εόμεθα';
  } else {
    $build_a_verb = $build_a_verb.'ούμεθα';
  }
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έονται';
  } else {
    $build_a_verb = $build_a_verb.'οῦνται';
  }
  }
} else if ((substr("$principal_parts[0]", -5) == "όω") or (substr("$principal_parts[0]", -11) == "όομαι")) {
  if (substr("$principal_parts[0]", -5) == "όω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦμαι';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῖ';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦται';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ούμεθα';
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦνται';
  }
} else {

  if (substr("$principal_parts[0]", -2) == "ω") {
    $stem = substr("$principal_parts[0]", 0, -2);
  } else {
    $stem = substr("$principal_parts[0]", 0, -8);
  }
 $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ομαι";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ει";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."εται";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."όμεθα";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."εσθε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ονται";
}
}

} else if ((substr("$principal_parts[0]", -4) == "μι") or ((substr("$principal_parts[0]", -6) == "μαι") and (substr("$principal_parts[0]", -8) != "oμαι"))) {

  $stem = substr("$principal_parts[0]", 0, -6);
  if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($principal_parts[0] == "ἵστημι") or ($principal_parts[0] == "πίμπρημι")) {
        $stem = $stem."α";
    } else {
        $stem = $stem."ε";
    }
  } else if (substr("$principal_parts[0]", -6, 2) == "ω") {
    $stem = $stem."ο";
  } else if (substr("$principal_parts[0]", -6, 2) == "υ") {
    $stem = $stem."υ";
  }

   $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb.$stem;
   $build_a_verb = $build_a_verb."μαι";
} else if ($verb_selector[1] == 1) {

   $build_a_verb = $build_a_verb.$stem;
   $build_a_verb = $build_a_verb."σαι";
} else if ($verb_selector[1] == 2) {

   $build_a_verb = $build_a_verb.$stem;
   $build_a_verb = $build_a_verb."ται";
} else if ($verb_selector[1] == 3) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."μεθα";
} else if ($verb_selector[1] == 4) {

   $build_a_verb = $build_a_verb.$stem;
   $build_a_verb = $build_a_verb."σθε";
} else if ($verb_selector[1] == 5) {

   $build_a_verb = $build_a_verb.$stem;
   $build_a_verb = $build_a_verb."νται";
  }
}

} else if ($verb_mood == "IMP") {

if ((substr("$principal_parts[0]", -5) == "άω") or (substr("$principal_parts[0]", -11) == "άομαι")) {
  if (substr("$principal_parts[0]", -5) == "άω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶ';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσθε';
}
} else if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -11) == "έομαι")) {
  if (substr("$principal_parts[0]", -5) == "έω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έου';
  } else {
    $build_a_verb = $build_a_verb.'οῦ';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖσθε';
  }
} else if ((substr("$principal_parts[0]", -5) == "όω") or (substr("$principal_parts[0]", -11) == "όομαι")) {
  if (substr("$principal_parts[0]", -5) == "όω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦ';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦσθε';
}
} else if ((substr("$principal_parts[0]", -4) == "μι") or ((substr("$principal_parts[0]", -6) == "μαι") and (substr("$principal_parts[0]", -8) != "ομαι"))) {

  $stem = substr("$principal_parts[0]", 0, -6);
  if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($principal_parts[0] == "ἵστημι") or ($principal_parts[0] == "πίμπρημι")) {
        $stem = $stem."α";
    } else {
        $stem = $stem."ε";
    }
  } else if (substr("$principal_parts[0]", -6, 2) == "ω") {
    $stem = $stem."ο";
  } else if (substr("$principal_parts[0]", -6, 2) == "υ") {
    $stem = $stem."υ";
  }

   $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb.$stem;
   $build_a_verb = $build_a_verb."σο";
} else if ($verb_selector[1] == 1) {

   $build_a_verb = $build_a_verb.$stem;
   $build_a_verb = $build_a_verb."σθε";
}

} else {

  if (substr("$principal_parts[0]", -2) == "ω") {
    $stem = substr("$principal_parts[0]", 0, -2);
  } else {
    $stem = substr("$principal_parts[0]", 0, -8);
  }

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ου";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."εσθε";
  }
}

} else if ($verb_mood == "SUB") {

if ((substr("$principal_parts[0]", -2) == "ω") or ((substr("$principal_parts[0]", -8) == "ομαι") and ($verb_voice == "MID"))) {

if ((substr("$principal_parts[0]", -5) == "άω") or (substr("$principal_parts[0]", -11) == "άομαι")) {
  if (substr("$principal_parts[0]", -5) == "άω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶμαι';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾷ';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶται';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ώμεθα';
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶντο';
  }
} else if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -11) == "έομαι")) {
  if (substr("$principal_parts[0]", -5) == "έω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έωμαι';
  } else {
    $build_a_verb = $build_a_verb.'ῶμαι';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έῃ';
  } else {
    $build_a_verb = $build_a_verb.'ῇ';
  }
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έηται';
  } else {
    $build_a_verb = $build_a_verb.'ῆται';
  }
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'εώμεθα';
  } else {
    $build_a_verb = $build_a_verb.'ώμεθα';
  }
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έησθε';
  } else {
    $build_a_verb = $build_a_verb.'ῆσθε';
  }
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έωνται';
  } else {
    $build_a_verb = $build_a_verb.'ῶνται';
  }
  }
} else if ((substr("$principal_parts[0]", -5) == "όω") or (substr("$principal_parts[0]", -11) == "όομαι")) {
  if (substr("$principal_parts[0]", -5) == "όω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶμαι';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῖ';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶται';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ώμεθα';
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶνται';
  }
} else {

  if (substr("$principal_parts[0]", -2) == "ω") {
    $stem = substr("$principal_parts[0]", 0, -2);
  } else {
    $stem = substr("$principal_parts[0]", 0, -8);
  }

 $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ωμαι";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ῃ";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ηται";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ώμεθα";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ησθε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ωνται";
  }
}
} else if ((substr("$principal_parts[0]", -4) == "μι") or ((substr("$principal_parts[0]", -6) == "μαι") and (substr("$principal_parts[0]", -8) != "oμαι"))) {

  if (substr("$principal_parts[0]", -6) == "μαι") {
     $stem = substr("$principal_parts[0]", 0, -8);
  } else {
     $stem = substr("$principal_parts[0]", 0, -6);
  }
  $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  if (substr("$principal_parts[0]", -6) == "μαι") {
     $build_a_verb = $build_a_verb.$stem;
     $build_a_verb = $build_a_verb."ωμαι";
  } else {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."ύωμαι";
   } else {
     $build_a_verb = $build_a_verb."ῶμαι";
   }
   }
} else if ($verb_selector[1] == 1) {

  if (substr("$principal_parts[0]", -6) == "μαι") {
     $build_a_verb = $build_a_verb.$stem;
     $build_a_verb = $build_a_verb."ῃ";
   } else {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."ύῃ";
   } else if (substr("$principal_parts[0]", -6, 2) == "ω") {
     $build_a_verb = $build_a_verb."ῷ";
   } else {
     $build_a_verb = $build_a_verb."ῇ";
   }
   }
} else if ($verb_selector[1] == 2) {

  if (substr("$principal_parts[0]", -6) == "μαι") {
     $build_a_verb = $build_a_verb.$stem;
     $build_a_verb = $build_a_verb."ηται";
   } else {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."ύηται";
   } else if (substr("$principal_parts[0]", -6, 2) == "ω") {
     $build_a_verb = $build_a_verb."ῶται";
   } else {
     $build_a_verb = $build_a_verb."ῆται";
   }
   }
} else if ($verb_selector[1] == 3) {

   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."υώμεθα";
   } else {
     $build_a_verb = $build_a_verb."ώμεθα";
    }
} else if ($verb_selector[1] == 4) {

  if (substr("$principal_parts[0]", -6) == "μαι") {
     $build_a_verb = $build_a_verb.$stem;
     $build_a_verb = $build_a_verb."ησθε";
   } else {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."ύησθε";
   } else if (substr("$principal_parts[0]", -6, 2) == "ω") {
     $build_a_verb = $build_a_verb."ῶσθε";
   } else {
     $build_a_verb = $build_a_verb."ῆσθε";
   }
   }
} else if ($verb_selector[1] == 5) {

  if (substr("$principal_parts[0]", -6) == "μαι") {
     $build_a_verb = $build_a_verb.$stem;
     $build_a_verb = $build_a_verb."ωνται";
   } else {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."ύωνται";
   } else {
     $build_a_verb = $build_a_verb."ῶνται";
   }
   }
  }
}


} else if ($verb_mood == "OPT") {


if ((substr("$principal_parts[0]", -2) == "ω") or ((substr("$principal_parts[0]", -8) == "ομαι") and ($verb_voice == "MID"))) {

if ((substr("$principal_parts[0]", -5) == "άω") or (substr("$principal_parts[0]", -11) == "άομαι")) {
  if (substr("$principal_parts[0]", -5) == "άω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῴμην';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῷο';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῷτο';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῴμεθα';
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῴσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῷντο';
  }
} else if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -5) == "όω") or (substr("$principal_parts[0]", -11) == "έομαι") or (substr("$principal_parts[0]", -11) == "όομαι")) {
  if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -5) == "όω")) {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιμην';
  } else {
    $build_a_verb = $build_a_verb.'οίμην';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιο';
  } else {
    $build_a_verb = $build_a_verb.'οῖο';
  }
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιτο';
  } else {
    $build_a_verb = $build_a_verb.'οῖτο';
  }
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'εοίμεθα';
  } else {
    $build_a_verb = $build_a_verb.'οίμεθα';
  }
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοισθε';
  } else {
    $build_a_verb = $build_a_verb.'οῖσθε';
  }
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιντο';
  } else {
    $build_a_verb = $build_a_verb.'οῖντο';
  }
  }
} else {

  if (substr("$principal_parts[0]", -2) == "ω") {
    $stem = substr("$principal_parts[0]", 0, -2);
  } else {
    $stem = substr("$principal_parts[0]", 0, -8);
  }

 $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."οίμην";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."οιο";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."οιτο";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."οίμεθα";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."οισθε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."οιντο";
  }
}

} else if ((substr("$principal_parts[0]", -4) == "μι") or ((substr("$principal_parts[0]", -6) == "μαι") and (substr("$principal_parts[0]", -8) != "oμαι"))) {

  $stem = substr("$principal_parts[0]", 0, -6);
  if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($principal_parts[0] == "ἵστημι") or ($principal_parts[0] == "πίμπρημι")) {
        $stem = $stem."α";
    } else {
        $stem = $stem."ε";
    }
  } else if (substr("$principal_parts[0]", -6, 2) == "ω") {
    $stem = $stem."ο";
  }

  $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."υοίμην";
   } else {
     $build_a_verb = $build_a_verb."ίμην";
   }
} else if ($verb_selector[1] == 1) {

  if (substr("$principal_parts[0]", -6) == "μαι") {
     $build_a_verb = $build_a_verb.$stem;
     $build_a_verb = $build_a_verb."ιο";
   } else {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."ύοιο";
   } else {
     $build_a_verb = $build_a_verb."ῖο";
   }
   }
} else if ($verb_selector[1] == 2) {

  if (substr("$principal_parts[0]", -6) == "μαι") {
     $build_a_verb = $build_a_verb.$stem;
     $build_a_verb = $build_a_verb."ιτο";
   } else {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."ύοιτο";
   } else {
     $build_a_verb = $build_a_verb."ῖτο";
   }
   }
} else if ($verb_selector[1] == 3) {

   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."υοίμεθα";
   } else {
     $build_a_verb = $build_a_verb."ίμεθα";
    }
} else if ($verb_selector[1] == 4) {

  if (substr("$principal_parts[0]", -6) == "μαι") {
     $build_a_verb = $build_a_verb.$stem;
     $build_a_verb = $build_a_verb."ισθε";
   } else {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."ύοισθε";
   } else {
     $build_a_verb = $build_a_verb."ῖσθε";
   }
   }
} else if ($verb_selector[1] == 5) {

  if (substr("$principal_parts[0]", -6) == "μαι") {
     $build_a_verb = $build_a_verb.$stem;
     $build_a_verb = $build_a_verb."ιντο";
   } else {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[0]", -6, 2) == "υ") {
     $build_a_verb = $build_a_verb."ύοιντο";
   } else {
     $build_a_verb = $build_a_verb."ῖντο";
  } 
  }
  }
}

} else if ($verb_mood == "INF") {

if ((substr("$principal_parts[0]", -5) == "άω") or (substr("$principal_parts[0]", -11) == "άομαι")) {
  if (substr("$principal_parts[0]", -5) == "άω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσθαι';
  
} else if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -11) == "έομαι")) {
  if (substr("$principal_parts[0]", -5) == "έω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖσθαι';
  
} else if ((substr("$principal_parts[0]", -5) == "όω") or (substr("$principal_parts[0]", -11) == "όομαι")) {
  if (substr("$principal_parts[0]", -5) == "όω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦσθαι';
  
} else if ((substr("$principal_parts[0]", -4) == "μι") or ((substr("$principal_parts[0]", -6) == "μαι") and (substr("$principal_parts[0]", -8) != "ομαι"))) {

  $stem = substr("$principal_parts[0]", 0, -6);
  if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($principal_parts[0] == "ἵστημι") or ($principal_parts[0] == "πίμπρημι")) {
        $stem = $stem."α";
    } else {
        $stem = $stem."ε";
    }
  } else if (substr("$principal_parts[0]", -6, 2) == "ω") {
    $stem = $stem."ο";
  } else if (substr("$principal_parts[0]", -6, 2) == "υ") {
    $stem = $stem."υ";
  }

   $revarray = accent_scanner($stem);

   $build_a_verb = $build_a_verb.$stem;
   $build_a_verb = $build_a_verb."σθαι";
  


} else {

  if (substr("$principal_parts[0]", -2) == "ω") {
    $stem = substr("$principal_parts[0]", 0, -2);
  } else {
    $stem = substr("$principal_parts[0]", 0, -8);
  }

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."εσθαι";
  

}

} else if ($verb_mood == "PART") {

if ((substr("$principal_parts[0]", -5) == "άω") or (substr("$principal_parts[0]", -11) == "άομαι")) {
  if (substr("$principal_parts[0]", -5) == "άω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ώμενος';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ωμένη';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ώμενον';
  }
} else if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -5) == "όω") or (substr("$principal_parts[0]", -11) == "έομαι") or (substr("$principal_parts[0]", -11) == "όομαι")) {
  if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -5) == "όω")) {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  if (count($revarray) == 0) {
    $stem = $stem.'ε';
  } 
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ούμενος';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ουμένη';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ούμενον';
}
} else if ((substr("$principal_parts[0]", -4) == "μι") or ((substr("$principal_parts[0]", -6) == "μαι") and (substr("$principal_parts[0]", -8) != "oμαι"))) {

  $stem = substr("$principal_parts[0]", 0, -6);
  if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($principal_parts[0] == "ἵστημι") or ($principal_parts[0] == "πίμπρημι")) {
        $stem = $stem."α";
    } else {
        $stem = $stem."ε";
    }
  } else if (substr("$principal_parts[0]", -6, 2) == "ω") {
    $stem = $stem."ο";
  } else if (substr("$principal_parts[0]", -6, 2) == "υ") {
    $stem = $stem."υ";
  }

   $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."μενος";
} else if ($verb_selector[1] == 1) {

   $build_a_verb = accent_clear($stem, $revarray);
   $build_a_verb = $build_a_verb."μένη";
} else if ($verb_selector[1] == 2) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."μενον";
  }

} else {

  if (substr("$principal_parts[0]", -2) == "ω") {
    $stem = substr("$principal_parts[0]", 0, -2);
  } else {
    $stem = substr("$principal_parts[0]", 0, -8);
  }

 $revarray = accent_scanner($stem, 0, -2);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."όμενος";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ομένη";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."όμενον";
  }

}
}

} else if (($verb_tense == "IMP") and ((substr("$principal_parts[0]", -6) != "μαι") or ($verb_voice == "MID"))) {


if ((substr("$principal_parts[0]", -5) == "άω") or (substr("$principal_parts[0]", -11) == "άομαι")) {
  if (substr("$principal_parts[0]", -5) == "άω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $stem = add_augment($stem);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ώμην';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶ';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶτο';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ώμεθα';
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῶντο';
  }
} else if ((substr("$principal_parts[0]", -5) == "έω") or (substr("$principal_parts[0]", -11) == "έομαι")) {
  if (substr("$principal_parts[0]", -5) == "έω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $stem = add_augment($stem);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 1) {
    $build_a_verb = $build_a_verb.'εόμην';
  } else {
    $build_a_verb = $build_a_verb.'ούμην';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 1) {
    $build_a_verb = $build_a_verb.'έου';
  } else {
    $build_a_verb = $build_a_verb.'οῦ';
  }
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖτο';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 1) {
    $build_a_verb = $build_a_verb.'εόμεθα';
  } else {
    $build_a_verb = $build_a_verb.'ούμεθα';
  }
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 1) {
    $build_a_verb = $build_a_verb.'έοντο';
  } else {
    $build_a_verb = $build_a_verb.'οῦντο';
  }
  }
} else if ((substr("$principal_parts[0]", -5) == "όω") or (substr("$principal_parts[0]", -11) == "όομαι")) {
  if (substr("$principal_parts[0]", -5) == "όω") {
    $stem = substr("$principal_parts[0]", 0, -5);
  } else {
    $stem = substr("$principal_parts[0]", 0, -11);
  }
  $stem = add_augment($stem);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ούμην';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦ';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦτο';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ούμεθα';
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'οῦντο';
  }

} else if ((substr("$principal_parts[0]", -4) == "μι") or ((substr("$principal_parts[0]", -6) == "μαι") and (substr("$principal_parts[0]", -8) != "ομαι"))) {

  $stem = substr("$principal_parts[0]", 0, -6);
  if (substr("$principal_parts[0]", -6, 2) == "η") {
    if (($principal_parts[0] == "ἵστημι") or ($principal_parts[0] == "πίμπρημι")) {
        $stem = $stem."α";
    } else {
        $stem = $stem."ε";
    }
  } else if (substr("$principal_parts[0]", -6, 2) == "ω") {
    $stem = $stem."ο";
  } else if (substr("$principal_parts[0]", -6, 2) == "υ") {
    $stem = $stem."υ";
  }
  $stem = add_augment($stem);
  $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."μην";
} else if ($verb_selector[1] == 1) {

   $build_a_verb = acute_penult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."σο";
} else if ($verb_selector[1] == 2) {

   $build_a_verb = acute_penult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."το";
} else if ($verb_selector[1] == 3) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."μεθα";
} else if ($verb_selector[1] == 4) {

   $build_a_verb = acute_penult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."σθε";
} else if ($verb_selector[1] == 5) {

   $build_a_verb = acute_penult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."ντο";
  }

} else {

  if (substr("$principal_parts[0]", -2) == "ω") {
    $stem = substr("$principal_parts[0]", 0, -2);
  } else {
    $stem = substr("$principal_parts[0]", 0, -8);
  }
  $augmented_stem = add_augment($stem);
 $revarray = accent_scanner($augmented_stem);

if ($verb_selector[1] == 0) {
$build_a_verb = accent_clear($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."όμην";
} else if ($verb_selector[1] == 1) {

$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ου";
} else if ($verb_selector[1] == 2) {

$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ετο";
} else if ($verb_selector[1] == 3) {

$build_a_verb = accent_clear($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."όμεθα";
} else if ($verb_selector[1] == 4) {

$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."εσθε";
} else if ($verb_selector[1] == 5) {

$build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."οντο";
  }
}



} else if (($verb_tense == "FUT") and (($verb_voice == "MID") or ($principal_parts[5] != "-"))) {

if ($verb_mood == "IND") {

if ($verb_voice == "MID") {

if ((substr("$principal_parts[1]", -2) == "ω") or (substr("$principal_parts[1]", -6) == "μαι")) {

if ((substr("$principal_parts[1]", -5) == "έω") or (substr("$principal_parts[1]", -11) == "έομαι") or (substr("$principal_parts[1]", -11) == "οῦμαι")) {
  if (substr("$principal_parts[1]", -5) == "έω") {
    $stem = substr("$principal_parts[1]", 0, -5);
  } else {
    $stem = substr("$principal_parts[1]", 0, -11);
  }
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έομαι';
  } else {
    $build_a_verb = $build_a_verb.'οῦμαι';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖ';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖται';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'εόμεθα';
  } else {
    $build_a_verb = $build_a_verb.'οῦμεθα';
  }
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έονται';
  } else {
    $build_a_verb = $build_a_verb.'οῦνται';
  }
  }

} else if (substr("$principal_parts[1]", -5) == "άω") {
    $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άομαι';
  } else {
    $build_a_verb = $build_a_verb.'ῶμαι';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾷ';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶται';
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'αόμεθα';
  } else {
    $build_a_verb = $build_a_verb.'ώμεθα';
  }
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσθε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άονται';
  } else {
    $build_a_verb = $build_a_verb.'ῶνται';
  }
  }
} else {
  if (substr("$principal_parts[1]", -2) == "ω") {
    $stem = substr("$principal_parts[1]", 0, -2);
  } else {
    $stem = substr("$principal_parts[1]", 0, -8);
  }
$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ομαι";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ει";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.$stem;
  if ($principal_parts[1] == "ἔσομαι") {
     $build_a_verb = $build_a_verb."ται";
   } else {
     $build_a_verb = $build_a_verb."εται";
  }
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."όμεθα";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."εσθε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ονται";
  }
}
}

} else {


if (substr("$principal_parts[5]", -4) == "ην") {

$stem = remove_augment(substr("$principal_parts[5]", 0, -4));

$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσομαι";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσει";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσεται";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ησόμεθα";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσεσθε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσονται";
}

}

}



} else if ($verb_mood == "OPT") {

if ($verb_voice == "MID") {


if ((substr("$principal_parts[1]", -2) == "ω") or (substr("$principal_parts[1]", -6) == "μαι")) {

if ((substr("$principal_parts[1]", -5) == "έω") or (substr("$principal_parts[1]", -11) == "έομαι") or (substr("$principal_parts[1]", -11) == "οῦμαι")) {
  if (substr("$principal_parts[1]", -5) == "έω") {
    $stem = substr("$principal_parts[1]", 0, -5);
  } else {
    $stem = substr("$principal_parts[1]", 0, -11);
  }
  $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιμην';
  } else {
    $build_a_verb = $build_a_verb.'οίμην';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιο';
  } else {
    $build_a_verb = $build_a_verb.'οῖο';
  }
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιτο';
  } else {
    $build_a_verb = $build_a_verb.'οῖτο';
  }
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'εοίμεθα';
  } else {
    $build_a_verb = $build_a_verb.'οίμεθα';
  }
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοισθε';
  } else {
    $build_a_verb = $build_a_verb.'οῖσθε';
  }
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'έοιντο';
  } else {
    $build_a_verb = $build_a_verb.'οῖντο';
  }
  }


} else if (substr("$principal_parts[1]", -5) == "άω") { 
    $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'αοίμην';
  } else {
    $build_a_verb = $build_a_verb.'ῴμην';
  }
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άοιο';
  } else {
    $build_a_verb = $build_a_verb.'ῷο';
  }
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άοιτο';
  } else {
    $build_a_verb = $build_a_verb.'ῷτο';
  }
} else if ($verb_selector[1] == 3) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'αοίμεθα';
  } else {
    $build_a_verb = $build_a_verb.'ῴμεθα';
  }
} else if ($verb_selector[1] == 4) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άοισθε';
  } else {
    $build_a_verb = $build_a_verb.'ῷσθε';
  }
} else if ($verb_selector[1] == 5) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (count($revarray) == 0) {
    $build_a_verb = $build_a_verb.'άοιντο';
  } else {
    $build_a_verb = $build_a_verb.'ῷντο';
  }
  }
} else {

  if (substr("$principal_parts[1]", -2) == "ω") {
    $stem = substr("$principal_parts[1]", 0, -2);
  } else {
    $stem = substr("$principal_parts[1]", 0, -8);
  }

$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."οίμην";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."οιο";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."οιτο";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."οίμεθα";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."οισθε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."οιντο";
  }
}

}

} 

else {


if (substr("$principal_parts[5]", -4) == "ην") {
$stem = remove_augment(substr("$principal_parts[5]", 0, -4));

$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ησοίμην";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσοιο";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσοιτο";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ησοίμεθα";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσοισθε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσοιντο";
}

}

}

} else if ($verb_mood == "INF") {

if ($verb_voice == "MID") {


if ((substr("$principal_parts[1]", -2) == "ω") or (substr("$principal_parts[1]", -8) == "ομαι")) {

if ((substr("$principal_parts[1]", -5) == "έω") or (substr("$principal_parts[1]", -11) == "έομαι")) {
  if (substr("$principal_parts[1]", -5) == "έω") {
    $stem = substr("$principal_parts[1]", 0, -5);
  } else {
    $stem = substr("$principal_parts[1]", 0, -11);
  }
  $revarray = accent_scanner($stem);

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'εῖσθαι';
  
} else if (substr("$principal_parts[1]", -5) == "άω") {

    $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσθαι';
} else {

  if (substr("$principal_parts[1]", -2) == "ω") {
    $stem = substr("$principal_parts[1]", 0, -2);
  } else {
    $stem = substr("$principal_parts[1]", 0, -8);
  }
  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."εσθαι";
  
}
}

} else {


  $stem = remove_augment(substr("$principal_parts[5]", 0, -4));
 $revarray = accent_scanner($stem);

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ήσεσθαι";
  
}

} else if ($verb_mood == "PART") {

if ($verb_voice == "MID") {


if ((substr("$principal_parts[1]", -2) == "ω") or (substr("$principal_parts[1]", -8) == "ομαι")) {

if ((substr("$principal_parts[1]", -5) == "έω") or (substr("$principal_parts[1]", -11) == "έομαι")) {
  if (substr("$principal_parts[1]", -5) == "έω") {
    $stem = substr("$principal_parts[1]", 0, -5);
  } else {
    $stem = substr("$principal_parts[1]", 0, -11);
  }
  $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  if (count($revarray) == 0) {
    $stem = $stem.'ε';
  } 
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ούμενος';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ουμένη';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ούμενον';
}

} else if (substr("$principal_parts[1]", -5) == "άω") {
    $stem = substr("$principal_parts[1]", 0, -5);
  $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ώμενος';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ωμένη';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ώμενον';
}
} else {

  if (substr("$principal_parts[1]", -2) == "ω") {
    $stem = substr("$principal_parts[1]", 0, -2);
  } else {
    $stem = substr("$principal_parts[1]", 0, -8);
  }
 $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
 $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."όμενος";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ομένη";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."όμενον";
 }
}
}

} else {


  $stem = remove_augment(substr("$principal_parts[5]", 0, -4));
 $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ησόμενος";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ησομένη";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."ησόμενον";
 }

}


}



} else if (($verb_tense == "AOR") and (($verb_voice == "MID") or ($principal_parts[5] != "-"))) {

 if ($verb_mood == "IND") {

 if ($verb_voice == "MID") {

if ($principal_parts[2] == "ἧκα") {
if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."εἵμην";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."εἷσο";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."εἷτο";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."εἵμεθα";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."εἷσθε";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."εἷντο";
 }
} else if ((substr("$principal_parts[2]", -2) == "α") and (substr("$principal_parts[2]", -4) != "κα" or substr("$principal_parts[2]", -6) == "γκα") or (substr("$principal_parts[2]", -9) == "άμην")) {

  if (substr("$principal_parts[2]", -2) == "α") {
    $stem = substr("$principal_parts[2]", 0, -2);
  } else {
    $stem = substr("$principal_parts[2]", 0, -9);
  }

   $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = accent_clear($stem, $revarray);
   $build_a_verb = $build_a_verb."άμην";
} else if ($verb_selector[1] == 1) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."ω";
} else if ($verb_selector[1] == 2) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."ατο";
} else if ($verb_selector[1] == 3) {

   $build_a_verb = accent_clear($stem, $revarray);
   $build_a_verb = $build_a_verb."άμεθα";
} else if ($verb_selector[1] == 4) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."ασθε";
} else if ($verb_selector[1] == 5) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."αντο";
}

  } else if ((substr("$principal_parts[2]", -4) == "ον") or (substr("$principal_parts[2]", -9) == "όμην") or (substr("$principal_parts[2]", -4) == "κα")) {

   if (substr("$principal_parts[2]", -4) == "ον") {
       $stem = substr("$principal_parts[2]", 0, -4);
   } else if (substr("$principal_parts[2]", -4) == "κα") {
       $stem = substr("$principal_parts[2]", 0, -6);
   } else {
       $stem = substr("$principal_parts[2]", 0, -9);
   }
   $revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ηκα") {
      $build_a_verb = $build_a_verb."έμην";
   } else {
      $build_a_verb = $build_a_verb."όμην";
   }
} else if ($verb_selector[1] == 1) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   $build_a_verb = $build_a_verb."ου";
} else if ($verb_selector[1] == 2) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ωκα") {
      $build_a_verb = $build_a_verb."οτο";
   } else {
      $build_a_verb = $build_a_verb."ετο";
   }
} else if ($verb_selector[1] == 3) {

   $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ηκα") {
      $build_a_verb = $build_a_verb."έμεθα";
   } else {
      $build_a_verb = $build_a_verb."όμεθα";
   }
} else if ($verb_selector[1] == 4) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ωκα") {
      $build_a_verb = $build_a_verb."οσθε";
   } else {
      $build_a_verb = $build_a_verb."εσθε";
   }
} else if ($verb_selector[1] == 5) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ηκα") {
      $build_a_verb = $build_a_verb."εντο";
   } else {
      $build_a_verb = $build_a_verb."οντο";
   }
   }

  } else if (substr("$principal_parts[2]", -2) == "ν") {

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."ν";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."ς";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
} else if ($verb_selector[1] == 3) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."μεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."τε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = $build_a_verb.substr("$principal_parts[2]", 0, -2);
  $build_a_verb = $build_a_verb."σαν";
  }
}


} else {

  if (substr("$principal_parts[5]", -4) == "ην") {

if ($verb_selector[1] == 0) {
   $build_a_verb = $build_a_verb.$principal_parts[5];
} else if ($verb_selector[1] == 1) {

   $build_a_verb = $build_a_verb.substr("$principal_parts[5]", 0, -4);
   $build_a_verb = $build_a_verb."ης";
} else if ($verb_selector[1] == 2) {

   $build_a_verb = $build_a_verb.substr("$principal_parts[5]", 0, -4);
   $build_a_verb = $build_a_verb."η";
} else if ($verb_selector[1] == 3) {

   $build_a_verb = $build_a_verb.substr("$principal_parts[5]", 0, -4);
   $build_a_verb = $build_a_verb."ημεν";
} else if ($verb_selector[1] == 4) {

   $build_a_verb = $build_a_verb.substr("$principal_parts[5]", 0, -4);
   $build_a_verb = $build_a_verb."ητε";
} else if ($verb_selector[1] == 5) {

   $build_a_verb = $build_a_verb.substr("$principal_parts[5]", 0, -4);
   $build_a_verb = $build_a_verb."ησαν";
   }
}
}

  } else if ($verb_mood == "IMP") {

if ($verb_voice == "MID") {

if ($principal_parts[2] == "ἧκα") {
if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."οὗ";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."ἕσθε";
}
} else if ((substr("$principal_parts[2]", -2) == "α") and (substr("$principal_parts[2]", -4) != "κα" or substr("$principal_parts[2]", -6) == "γκα") or (substr("$principal_parts[2]", -9) == "άμην")) {

  if (substr("$principal_parts[2]", -2) == "α") {
    $stem = substr("$principal_parts[2]", 0, -2);
  } else {
    $stem = substr("$principal_parts[2]", 0, -9);
  }

$unaugmented_stem = remove_augment($stem);
 $revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
  if (count($revarray) < 2) {
    $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  } else {
    $build_a_verb = acute_penult_stem($unaugmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."αι";
} else if ($verb_selector[1] == 1) {

    $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ασθε";
}

  } else if ((substr("$principal_parts[2]", -4) == "ον") or (substr("$principal_parts[2]", -9) == "όμην") or (substr("$principal_parts[2]", -4) == "κα")) {

   if (substr("$principal_parts[2]", -4) == "ον") {
       $stem = substr("$principal_parts[2]", 0, -4);
   } else if (substr("$principal_parts[2]", -4) == "κα") {
       $stem = substr("$principal_parts[2]", 0, -6);
   } else {
       $stem = substr("$principal_parts[2]", 0, -9);
   }
   if ($principal_parts[2] == "εἶδον") {
      $stem = "ἴδ";
   } else {
      $stem = remove_augment($stem);
   }

$revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
   $build_a_verb = accent_clear($stem, $revarray);
   $build_a_verb = $build_a_verb."οῦ";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ωκα") {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."όσθε";
     } else {
        $build_a_verb = $build_a_verb."οσθε";
     }
   } else {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."έσθε";
     } else {
        $build_a_verb = $build_a_verb."εσθε";
     }
   }
  }


} else if (substr("$principal_parts[2]", -2) == "ν") {

$unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
$revarray = accent_scanner($unaugmented_stem);
  if ($verb_selector[1] == 0) {
  if (count($revarray) < 2) {
    $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  } else {
    $build_a_verb = acute_penult_stem($unaugmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."θι";
} else if ($verb_selector[1] == 1) {

  if (count($revarray) < 2) {
    $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  } else {
    $build_a_verb = acute_penult_stem($unaugmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."τε";
  }


}

} else {


$unaugmented_stem = remove_augment(substr("$principal_parts[5]", 0, -4));
$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ητι";
   
} else if ($verb_selector[1] == 1) {
   $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ητε";
   
}
}

  } else if ($verb_mood == "SUB") {

if ($verb_voice == "MID") {


if ($principal_parts[2] == "ἧκα") {
if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ὧμαι";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."ᾗ";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."ἧται";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."ὥμεθα";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."ἧσθε";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."ὧνται";
}
} else if ((substr("$principal_parts[2]", -2) == "α") and (substr("$principal_parts[2]", -4) != "κα" or substr("$principal_parts[2]", -6) == "γκα") or (substr("$principal_parts[2]", -9) == "άμην")) {

  if (substr("$principal_parts[2]", -2) == "α") {
    $stem = substr("$principal_parts[2]", 0, -2);
  } else {
    $stem = substr("$principal_parts[2]", 0, -9);
  }

$unaugmented_stem = remove_augment($stem);
 $revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ωμαι";
} else if ($verb_selector[1] == 1) {

   $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ῃ";
} else if ($verb_selector[1] == 2) {

   $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ηται";
} else if ($verb_selector[1] == 3) {

   $build_a_verb = accent_clear($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ώμεθα";
} else if ($verb_selector[1] == 4) {

   $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ησθε";
} else if ($verb_selector[1] == 5) {

   $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ωνται";
 }

  } else if ((substr("$principal_parts[2]", -4) == "ον") or (substr("$principal_parts[2]", -9) == "όμην") or (substr("$principal_parts[2]", -4) == "κα")) {

   if (substr("$principal_parts[2]", -4) == "ον") {
       $stem = substr("$principal_parts[2]", 0, -4);
   } else if (substr("$principal_parts[2]", -4) == "κα") {
       $stem = substr("$principal_parts[2]", 0, -6);
   } else {
       $stem = substr("$principal_parts[2]", 0, -9);
   }
   if ($principal_parts[2] == "εἶδον") {
      $stem = "ἴδ";
   } else {
      $stem = remove_augment($stem);
   }
$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
   $build_a_verb = acute_ult_stem($stem, $revarray);
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."ῶμαι";
     } else {
        $build_a_verb = $build_a_verb."ωμαι";
     }
} else if ($verb_selector[1] == 1) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ωκα") {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."ῷ";
     } else {
        $build_a_verb = $build_a_verb."ῳ";
     }
   } else {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."ῇ";
     } else {
        $build_a_verb = $build_a_verb."ῃ";
     }
   }
} else if ($verb_selector[1] == 2) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ωκα") {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."ῶται";
     } else {
        $build_a_verb = $build_a_verb."ωται";
     }
   } else {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."ῆται";
     } else {
        $build_a_verb = $build_a_verb."ηται";
     }
   }
} else if ($verb_selector[1] == 3) {

   $build_a_verb = accent_clear($stem, $revarray);
   $build_a_verb = $build_a_verb."ώμεθα";
} else if ($verb_selector[1] == 4) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ωκα") {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."ῶσθε";
     } else {
        $build_a_verb = $build_a_verb."ωσθε";
     }
   } else {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."ῆσθε";
     } else {
        $build_a_verb = $build_a_verb."ησθε";
     }
   }
} else if ($verb_selector[1] == 5) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."ῶνται";
     } else {
        $build_a_verb = $build_a_verb."ωνται";
     }
   }

} else if (substr("$principal_parts[2]", -2) == "ν")  {


$unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));
$revarray = accent_scanner(substr($unaugmented_stem, 0, -2));
$build_a_verb = $build_a_verb.accent_clear(substr($unaugmented_stem, 0, -2), $revarray);

if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.'ῶ';
} else if ($verb_selector[1] == 1) {

  if (substr($unaugmented_stem, -2) == "α") {
    $build_a_verb = $build_a_verb.'ᾷς';
  } else if (substr($unaugmented_stem, -2) == "η") {
    $build_a_verb = $build_a_verb.'ῇς';
  } else if (substr($unaugmented_stem, -2) == "υ") {
    $build_a_verb = $build_a_verb.'υῖς';
  } else if (substr($unaugmented_stem, -2) == "ω") {
    $build_a_verb = $build_a_verb.'ῷς';
  }
} else if ($verb_selector[1] == 2) {

  if (substr($unaugmented_stem, -2) == "α") {
    $build_a_verb = $build_a_verb.'ᾷ';
  } else if (substr($unaugmented_stem, -2) == "η") {
    $build_a_verb = $build_a_verb.'ῇ';
  } else if (substr($unaugmented_stem, -2) == "υ") {
    $build_a_verb = $build_a_verb.'υῖ';
  } else if (substr($unaugmented_stem, -2) == "ω") {
    $build_a_verb = $build_a_verb.'ῷ';
  }
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb.'ῶμεν';
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb.'ῶτε';
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb.'ῶσι';
}

}


} else {


  if (substr("$principal_parts[5]", -4) == "ην") {

   $unaugmented_stem = remove_augment(substr("$principal_parts[5]", 0, -4));
   $revarray = accent_scanner($unaugmented_stem);  

if ($verb_selector[1] == 0) {
   $build_a_verb = accent_clear($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ῶ";
} else if ($verb_selector[1] == 1) {

   $build_a_verb = accent_clear($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ῇς";
} else if ($verb_selector[1] == 2) {

   $build_a_verb = accent_clear($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ῇ";
} else if ($verb_selector[1] == 3) {

   $build_a_verb = accent_clear($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ῶμεν";
} else if ($verb_selector[1] == 4) {

   $build_a_verb = accent_clear($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ῆτε";
} else if ($verb_selector[1] == 5) {

   $build_a_verb = accent_clear($unaugmented_stem, $revarray);
   $build_a_verb = $build_a_verb."ῶσι";
   }
}
}

  } else if ($verb_mood == "OPT") {

if ($verb_voice == "MID") {


if ($principal_parts[2] == "ἧκα") {
if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."εἵμην";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."εἷο";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."εἷτο";
} else if ($verb_selector[1] == 3) {
  $build_a_verb = $build_a_verb."εἵμεθα";
} else if ($verb_selector[1] == 4) {
  $build_a_verb = $build_a_verb."εἷσθε";
} else if ($verb_selector[1] == 5) {
  $build_a_verb = $build_a_verb."εἷντο";
}
} else if ((substr("$principal_parts[2]", -2) == "α") and (substr("$principal_parts[2]", -4) != "κα" or substr("$principal_parts[2]", -6) == "γκα") or (substr("$principal_parts[2]", -9) == "άμην")) {

  if (substr("$principal_parts[2]", -2) == "α") {
    $stem = substr("$principal_parts[2]", 0, -2);
  } else {
    $stem = substr("$principal_parts[2]", 0, -9);
  }

$unaugmented_stem = remove_augment($stem);
 $revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αίμην";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αιο";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αιτο";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αίμεθα";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αισθε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αιντο";
  }

  } else if ((substr("$principal_parts[2]", -4) == "ον") or (substr("$principal_parts[2]", -9) == "όμην") or (substr("$principal_parts[2]", -4) == "κα")) {

   if (substr("$principal_parts[2]", -4) == "ον") {
       $stem = substr("$principal_parts[2]", 0, -4);
   } else if (substr("$principal_parts[2]", -4) == "κα") {
       $stem = substr("$principal_parts[2]", 0, -6);
   } else {
       $stem = substr("$principal_parts[2]", 0, -9);
   }
   if ($principal_parts[2] == "εἶδον") {
      $stem = "ἴδ";
   } else {
      $stem = remove_augment($stem);
   }
$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ηκα") {
      $build_a_verb = $build_a_verb."είμην";
   } else {
      $build_a_verb = $build_a_verb."οίμην";
   }
} else if ($verb_selector[1] == 1) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ηκα") {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."εῖο";
     } else {
        $build_a_verb = $build_a_verb."ειο";
     }
   } else {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."οῖο";
     } else {
        $build_a_verb = $build_a_verb."οιο";
     }
   }
} else if ($verb_selector[1] == 2) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ηκα") {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."εῖτο";
     } else {
        $build_a_verb = $build_a_verb."ειτο";
     }
   } else {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."οῖτο";
     } else {
        $build_a_verb = $build_a_verb."οιτο";
     }
   }
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ηκα") {
      $build_a_verb = $build_a_verb."είμεθα";
   } else {
      $build_a_verb = $build_a_verb."οίμεθα";
   }
} else if ($verb_selector[1] == 4) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ηκα") {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."εῖσθε";
     } else {
        $build_a_verb = $build_a_verb."εισθε";
     }
   } else {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."οῖσθε";
     } else {
        $build_a_verb = $build_a_verb."οισθε";
     }
   }
} else if ($verb_selector[1] == 5) {

   $build_a_verb = acute_ult_stem($stem, $revarray);
   if (substr("$principal_parts[2]", -6) == "ηκα") {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."εῖντο";
     } else {
        $build_a_verb = $build_a_verb."ειντο";
     }
   } else {
     if (count($revarray) == 0) {
        $build_a_verb = $build_a_verb."οῖντο";
     } else {
        $build_a_verb = $build_a_verb."οιντο";
     }
   }
  }
} else if (substr("$principal_parts[2]", -2) == "ν") {

     $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));

if ((substr($unaugmented_stem, -2) == "α") or (substr($unaugmented_stem, -2) == "η")) {
  $unaugmented_stem = substr($unaugmented_stem, 0, -2);
  if (($principal_parts[2] == "ἔστην") or ($principal_parts[2] == "ἔφθην") or ($principal_parts[2] == "ἔβην")) {
      $unaugmented_stem = $unaugmented_stem."αι";
   } else {
      $unaugmented_stem = $unaugmented_stem."ει";
   }
} else if (substr($unaugmented_stem, -2) == "ω") {
  $unaugmented_stem = substr($unaugmented_stem, 0, -2);
  $unaugmented_stem = $unaugmented_stem."οι";
}

$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
$build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ην";
} else if ($verb_selector[1] == 1) {

$build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ης";
} else if ($verb_selector[1] == 2) {

$build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."η";
} else if ($verb_selector[1] == 3) {

$build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."μεν";
} else if ($verb_selector[1] == 4) {

$build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."τε";
} else if ($verb_selector[1] == 5) {

$build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."εν";
  }
}


} else {


if (substr("$principal_parts[5]", -4) == "ην") {

$unaugmented_stem = remove_augment(substr("$principal_parts[5]", 0, -4));
$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."είην";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."είης";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."είη";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."εῖμεν";
} else if ($verb_selector[1] == 4) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."εῖτε";
} else if ($verb_selector[1] == 5) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."εῖεν";
  }
}
}
} else if ($verb_mood == "INF") {

if ($verb_voice == "MID") {


if ($principal_parts[2] == "ἧκα") {
  $build_a_verb = $build_a_verb."ἕσθαι";
  
} else if ((substr("$principal_parts[2]", -2) == "α") and (substr("$principal_parts[2]", -4) != "κα" or substr("$principal_parts[2]", -6) == "γκα") or (substr("$principal_parts[2]", -9) == "άμην")) {

  if (substr("$principal_parts[2]", -2) == "α") {
    $stem = substr("$principal_parts[2]", 0, -2);
  } else {
    $stem = substr("$principal_parts[2]", 0, -9);
  }

$unaugmented_stem = remove_augment($stem);
 $revarray = accent_scanner($unaugmented_stem);

  $build_a_verb = acute_ult_stem($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ασθαι";
  

  } else if ((substr("$principal_parts[2]", -4) == "ον") or (substr("$principal_parts[2]", -9) == "όμην") or (substr("$principal_parts[2]", -4) == "κα")) {

   if (substr("$principal_parts[2]", -4) == "ον") {
       $stem = substr("$principal_parts[2]", 0, -4);
   } else if (substr("$principal_parts[2]", -4) == "κα") {
       $stem = substr("$principal_parts[2]", 0, -6);
   } else {
       $stem = substr("$principal_parts[2]", 0, -9);
   }
   if ($principal_parts[2] == "εἶδον") {
      $stem = "ἴδ";
   } else {
      $stem = remove_augment($stem);
   }
$revarray = accent_scanner($stem);

  $build_a_verb = accent_clear($stem, $revarray);
  if (substr("$principal_parts[2]", -6) == "ωκα") {
     $build_a_verb = $build_a_verb."όσθαι";
   } else {
     $build_a_verb = $build_a_verb."έσθαι";
  }
  
} else if ((substr("$principal_parts[2]", -2) == "ν")) {

  $unaugmented_stem = remove_augment(substr("$principal_parts[2]", 0, -2));

  $revarray = accent_scanner($unaugmented_stem);

  $build_a_verb = circumflex_stem_if_long($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ναι";
  
}

} else {


$unaugmented_stem = remove_augment(substr("$principal_parts[5]", 0, -4));
$revarray = accent_scanner($unaugmented_stem);

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."ῆναι";
  
}

} else if ($verb_mood == "PART") {

if ($verb_voice == "MID") {


if ($principal_parts[2] == "ἧκα") {
if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb."ἕμενος";
} else if ($verb_selector[1] == 1) {
  $build_a_verb = $build_a_verb."ἑμένη";
} else if ($verb_selector[1] == 2) {
  $build_a_verb = $build_a_verb."ἕμενον";
}
} else if ((substr("$principal_parts[2]", -2) == "α") and (substr("$principal_parts[2]", -4) != "κα" or substr("$principal_parts[2]", -6) == "γκα") or (substr("$principal_parts[2]", -9) == "άμην")) {

  if (substr("$principal_parts[2]", -2) == "α") {
    $stem = substr("$principal_parts[2]", 0, -2);
  } else {
    $stem = substr("$principal_parts[2]", 0, -9);
  }

$unaugmented_stem = remove_augment($stem);
 $revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."άμενος";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."αμένη";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."άμενον";
  }

  } else if ((substr("$principal_parts[2]", -4) == "ον") or (substr("$principal_parts[2]", -9) == "όμην") or (substr("$principal_parts[2]", -4) == "κα")) {

   if (substr("$principal_parts[2]", -4) == "ον") {
       $stem = substr("$principal_parts[2]", 0, -4);
   } else if (substr("$principal_parts[2]", -4) == "κα") {
       $stem = substr("$principal_parts[2]", 0, -6);
   } else {
       $stem = substr("$principal_parts[2]", 0, -9);
   }
   if ($principal_parts[2] == "εἶδον") {
      $stem = "ἴδ";
   } else {
      $stem = remove_augment($stem);
   }
$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  if (substr("$principal_parts[2]", -6) == "ηκα") {
     $build_a_verb = $build_a_verb."έμενος";
   } else {
     $build_a_verb = $build_a_verb."όμενος";
  }
 } else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($stem, $revarray);
  if (substr("$principal_parts[2]", -6) == "ηκα") {
     $build_a_verb = $build_a_verb."εμένη";
   } else {
     $build_a_verb = $build_a_verb."ομένη";
  }
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($stem, $revarray);
  if (substr("$principal_parts[2]", -6) == "ηκα") {
     $build_a_verb = $build_a_verb."έμενον";
   } else {
     $build_a_verb = $build_a_verb."όμενον";
  }
  }

} else if (substr("$principal_parts[2]", -2) == "ν") {

$stem = remove_augment(substr("$principal_parts[2]", 0, -2));
   if (substr("$principal_parts[2]", -4, 2) == "η") {
         if (($stem == "βη") or ($stem == "στη") or ($stem == "φθη")) {
             $stem = substr($stem, 0, -2)."α";
         } else {
              $stem = substr($stem, 0, -2)."ε";
        }
    } else if (substr("$principal_parts[2]", -4, 2) == "ω") {
        $stem = substr($stem, 0, -2)."ο";
    }
   
$revarray = accent_scanner($stem);

if (substr($stem, -2) == "α") {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'άς';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ᾶσα';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'άν';
  }
} else if (substr($stem, -2) == "ε") {
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ίς';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῖσα';
} else if ($verb_selector[1] == 2) {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'έν';
  }
} else if (substr($stem, -2) == "ο") {
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ύς';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῦσα';
} else if ($verb_selector[1] == 2) {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'όν';
  }
} else if (substr("$principal_parts[2]", -4, 2) == "υ") {
  $stem = substr($stem, 0, -2);
  $revarray = accent_scanner($stem);
if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ύς';
} else if ($verb_selector[1] == 1) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ῦσα';
} else if ($verb_selector[1] == 2) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb.'ύν';
  }
}

}



} else {


$unaugmented_stem = remove_augment(substr("$principal_parts[5]", 0, -4));
$revarray = accent_scanner($unaugmented_stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."είς";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."εῖσα";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($unaugmented_stem, $revarray);
  $build_a_verb = $build_a_verb."έν";
  }

}
}

} else if (($verb_tense == "PER") and ($principal_parts[4] != "-") and ((substr("$principal_parts[0]", -6) != "μαι") or ($verb_voice == "MID"))) {


if ($verb_mood == "IND") {

 $stem = substr("$principal_parts[4]", 0, -6);
 $revarray = accent_scanner($stem);


  if  (substr("$stem", -2) == "γ") {

  $stem =  (substr("$stem", 0, -2));

  if ($verb_selector[1] == 0) {
    $build_a_verb = $build_a_verb.$stem;
    $build_a_verb = $build_a_verb."γμαι";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ξαι";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."κται";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb."γμεθα";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."χθε";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."γμένοι εἰσί";
  
  }

} else if  (substr("$stem", -2) == "μ") {

  $stem =  (substr("$stem", 0, -2));

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."μμαι";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ψαι";
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."πται";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb."μμεθα";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."φθε";
  } else if ($verb_selector[1] == 5) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."μμένοι εἰσί";
  
  }
} else {

  if ($verb_selector[1] == 0) {
  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."μαι";
  } else if ($verb_selector[1] == 1) {

  $build_a_verb = $build_a_verb.$stem;
  if  (substr("$stem", -2) == "σ") {
    $build_a_verb = $build_a_verb."αι";
   } else {
   $build_a_verb = $build_a_verb."σαι";
   } 
  } else if ($verb_selector[1] == 2) {

  $build_a_verb = $build_a_verb.$stem;
  $build_a_verb = $build_a_verb."ται";
  } else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($stem, $revarray);
  $build_a_verb = $build_a_verb."μεθα";
  } else if ($verb_selector[1] == 4) {

  $build_a_verb = $build_a_verb.$stem;
  if  (substr("$stem", -2) == "σ" || substr("$stem", -2) == "λ") {
  $build_a_verb = $build_a_verb."θε";
  } else {
  $build_a_verb = $build_a_verb."σθε";
  } 
  } else if ($verb_selector[1] == 5) {


  if  (substr("$stem", -2) == "σ" || substr("$stem", -2) == "λ") {
    $build_a_verb = accent_clear($stem, $revarray);
    $build_a_verb = $build_a_verb."μένοι εἰσί";
  } else {
    $build_a_verb = $build_a_verb.$stem;
    $build_a_verb = $build_a_verb."νται";
  }  

  }

}

} else if ($verb_mood == "INF") {

$stem = substr("$principal_parts[4]", 0, -6);
$revarray = accent_scanner($stem);

  if  (substr("$stem", -2) == "γ") {
    $stem =  (substr("$stem", 0, -2));
    $build_a_verb = circumflex_stem_if_long($stem, $revarray);
     $build_a_verb = $build_a_verb."χθαι";
 } else if  (substr("$stem", -2) == "μ") {
    $stem =  (substr("$stem", 0, -2));
    $build_a_verb = circumflex_stem_if_long($stem, $revarray);
    $build_a_verb = $build_a_verb."φθαι";
 } else if  (substr("$stem", -2) == "σ" || substr("$stem", -2) == "λ") {
      $build_a_verb = circumflex_stem_if_long($stem, $revarray);
      $build_a_verb = $build_a_verb."θαι";
  } else {
      $build_a_verb = circumflex_stem_if_long($stem, $revarray);
      $build_a_verb = $build_a_verb."σθαι";
  } 


} else if ($verb_mood == "PART") {


$stem =  substr("$principal_parts[4]", 0, -6);
$revarray = accent_scanner($stem);

if ($verb_selector[1] == 0) {
  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."μένος";
} else if ($verb_selector[1] == 1) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."μένη";
} else if ($verb_selector[1] == 2) {

  $build_a_verb = accent_clear($stem, $revarray);
  $build_a_verb = $build_a_verb."μένον";
  

}
}
} else if (($verb_tense == "PLU") and ($principal_parts[4] != "-") and ((substr("$principal_parts[0]", -6) != "μαι") or ($verb_voice == "MID"))) {

   if ($principal_parts[4] != "εἶρημαι") {
      $augmented_stem = add_augment(substr("$principal_parts[4]", 0, -6));
   } else {
      $augmented_stem = substr("$principal_parts[4]", 0, -6);
   }
$revarray = accent_scanner($augmented_stem);

  if  (substr("$augmented_stem", -2) == "γ") {

  $augmented_stem =  (substr("$augmented_stem", 0, -2));

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."γμην";
} else if ($verb_selector[1] ==1) {
  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ξο";
} else if ($verb_selector[1] == 2) {

  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."κτο";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."γμεθα";
} else if ($verb_selector[1] == 4) {

  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."χθε";
} else if ($verb_selector[1] == 5) {
      $build_a_verb = accent_clear($augmented_stem, $revarray);
     $build_a_verb = $build_a_verb."γμένοι ἦσαν";
}

} else if (substr("$augmented_stem", -2) == "μ") {

  $augmented_stem =  (substr("$augmented_stem", 0, -2));

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."μμην";
} else if ($verb_selector[1] == 1) {

  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."ψο";
} else if ($verb_selector[1] == 2) {

  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."πτο";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."μμεθα";
} else if ($verb_selector[1] == 4) {
  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."φθε";
} else if ($verb_selector[1] == 5) {
   $build_a_verb = accent_clear($augmented_stem, $revarray);
   $build_a_verb = $build_a_verb."μμένοι ἦσαν";
}

} else {

if ($verb_selector[1] == 0) {
  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."μην";
} else if ($verb_selector[1] == 1) {

  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }
if (substr("$augmented_stem", -2) == "σ") {
  $build_a_verb = $build_a_verb."ο";
} else {
  $build_a_verb = $build_a_verb."σο";
}
} else if ($verb_selector[1] == 2) {

  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }
  $build_a_verb = $build_a_verb."το";
} else if ($verb_selector[1] == 3) {

  $build_a_verb = acute_ult_stem($augmented_stem, $revarray);
  $build_a_verb = $build_a_verb."μεθα";
} else if ($verb_selector[1] == 4) {

  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }

if (substr("$augmented_stem", -2) == "σ" || substr("$augmented_stem", -2) == "λ") {
  $build_a_verb = $build_a_verb."θε";
} else {
  $build_a_verb = $build_a_verb."σθε";
}
} else if ($verb_selector[1] == 5) {

  if (count($revarray) > 1) {
      $build_a_verb = acute_penult_stem($augmented_stem, $revarray);
  } else {
      $build_a_verb = circumflex_stem_if_long($augmented_stem, $revarray);
  }
   if (substr("$augmented_stem", -2) == "σ" || substr("$augmented_stem", -2) == "λ") {
      $build_a_verb = accent_clear($augmented_stem, $revarray);
     $build_a_verb = $build_a_verb."μένοι ἦσαν";
   } else {
     $build_a_verb = $build_a_verb."ντο";
   }
}
}
}
}

if ($build_a_verb == "") {
    $build_a_verb = "not a valid form";
}

return $build_a_verb;

}



function circumflex_stem_if_long ($stem, $revarray) {

$build_a_stem = substr($stem, 0, $revarray[1][1]);

  $vowel = $revarray[1][0];

  if (strlen($vowel) > 3) {
     $j = substr($vowel, 0, 2);
     $build_a_stem = $build_a_stem.$j;
     $vowel = substr($vowel, -3);
     if (!is_unmarked_vowel(accent_change($vowel, -1, -1, -1))) {
       $vowel = substr($vowel, -2);
     }
  }

  $vowel = accent_change($vowel, -1, 0, 0);
  $build_a_stem = $build_a_stem.$vowel;

  $where_were_we = $revarray[1][1] + strlen($revarray[1][0]);
  $j = substr($stem, $where_were_we, ($revarray[0][1] - $where_were_we));
     $build_a_stem = $build_a_stem.$j;

  $vowel = $revarray[0][0];

  if (strlen($vowel) > 3) {
     $j = substr($vowel, 0, 2);
     $build_a_stem = $build_a_stem.$j;
     $vowel = substr($vowel, -3);
     if (!is_unmarked_vowel(accent_change($vowel, -1, -1, -1))) {
       $vowel = substr($vowel, -2);
     }
  }

  if ($revarray[0][2] == 1 || $stem == 'λύ' || $stem == 'λύσ' || $stem == 'λυ' || $stem == 'λυσ') {
    $vowel = accent_change($vowel, 2, 0, 0);
  } else {
    $vowel = accent_change($vowel, 1, 0, 0);
  }
   $build_a_stem = $build_a_stem.$vowel;

  $where_were_we = $revarray[0][1] + strlen($revarray[0][0]);

  $j = substr($stem, $where_were_we);
     $build_a_stem = $build_a_stem.$j;

  return $build_a_stem;
}

function acute_penult_stem ($stem, $revarray) {

$build_a_stem = substr($stem, 0, $revarray[1][1]);

  $vowel = $revarray[1][0];

  if (strlen($vowel) > 3) {
     $j = substr($vowel, 0, 2);
     $build_a_stem = $build_a_stem.$j;
     $vowel = substr($vowel, -3);
     if (!is_unmarked_vowel(accent_change($vowel, -1, -1, -1))) {
       $vowel = substr($vowel, -2);
     }
  }

  $vowel = accent_change($vowel, 1, 0, 0);
       $build_a_stem = $build_a_stem.$vowel;

  $where_were_we = $revarray[1][1] + strlen($revarray[1][0]);
  $j = substr($stem, $where_were_we, ($revarray[0][1] - $where_were_we));
     $build_a_stem = $build_a_stem.$j;

  $vowel = $revarray[0][0];

  if (strlen($vowel) > 3) {
     $j = substr($vowel, 0, 2);
     $build_a_stem = $build_a_stem.$j;
     $vowel = substr($vowel, -3);
     if (!is_unmarked_vowel(accent_change($vowel, -1, -1, -1))) {
       $vowel = substr($vowel, -2);
     }
  }

  $vowel = accent_change($vowel, -1, 0, 0);

   $build_a_stem = $build_a_stem.$vowel;

  $where_were_we = $revarray[0][1] + strlen($revarray[0][0]);
  $j = substr($stem, $where_were_we);
     $build_a_stem = $build_a_stem.$j;

return $build_a_stem;
}




function acute_ult_stem ($stem, $revarray) {

$build_a_stem = substr($stem, 0, $revarray[1][1]);

  $vowel = $revarray[1][0];

  if (strlen($vowel) > 3) {
     $j = substr($vowel, 0, 2);
     $build_a_stem = $build_a_stem.$j;
     $vowel = substr($vowel, -3);
     if (!is_unmarked_vowel(accent_change($vowel, -1, -1, -1))) {
       $vowel = substr($vowel, -2);
     }
  }

  $vowel = accent_change($vowel, -1, 0, 0);
  
       $build_a_stem = $build_a_stem.$vowel;

  $where_were_we = $revarray[1][1] + strlen($revarray[1][0]);

  $j = substr($stem, $where_were_we, ($revarray[0][1] - $where_were_we));
     $build_a_stem = $build_a_stem.$j;

  $vowel = $revarray[0][0];

  if (strlen($vowel) > 3) {
     $j = substr($vowel, 0, 2);
     $build_a_stem = $build_a_stem.$j;
     $vowel = substr($vowel, -3);
     if (!is_unmarked_vowel(accent_change($vowel, -1, -1, -1))) {
       $vowel = substr($vowel, -2);
     }
  }

  $vowel = accent_change($vowel, 1, 0, 0);

       $build_a_stem = $build_a_stem.$vowel;


  $where_were_we = $revarray[0][1] + strlen($revarray[0][0]);


  $j = substr($stem, $where_were_we);
     $build_a_stem = $build_a_stem.$j;

return $build_a_stem;
}



function accent_clear ($stem, $revarray) {

$build_a_stem = substr($stem, 0, $revarray[1][1]);

  $vowel = $revarray[1][0];

  if (strlen($vowel) > 3) {
     $j = substr($vowel, 0, 2);
     $build_a_stem = $build_a_stem.$j;
     $vowel = substr($vowel, -3);
     if (!is_unmarked_vowel(accent_change($vowel, -1, -1, -1))) {
       $vowel = substr($vowel, -2);
     }
  }

  $vowel = accent_change($vowel, -1, 0, 0);
       $build_a_stem = $build_a_stem.$vowel;

  $where_were_we = $revarray[1][1] + strlen($revarray[1][0]);
  $j = substr($stem, $where_were_we, ($revarray[0][1] - $where_were_we));
     $build_a_stem = $build_a_stem.$j;

  $vowel = $revarray[0][0];

  if (strlen($vowel) > 3) {
     $j = substr($vowel, 0, 2);
     $build_a_stem = $build_a_stem.$j;
     $vowel = substr($vowel, -3);
     if (!is_unmarked_vowel(accent_change($vowel, -1, -1, -1))) {
       $vowel = substr($vowel, -2);
     }
  }

  $vowel = accent_change($vowel, -1, 0, 0);

       $build_a_stem = $build_a_stem.$vowel;

  $where_were_we = $revarray[0][1] + strlen($revarray[0][0]);
  $j = substr($stem, $where_were_we);
     $build_a_stem = $build_a_stem.$j;

return $build_a_stem;
}



function accent_scanner ($verb) {

$i = 0;
$syllables = 0;

while ($i < strlen($verb)):
if (is_consonant(substr("$verb", $i, 2))) { 
  $diphthong_watch = false;
  $i = $i + 2;
} else if (substr("$verb", $i, 3) == "ῥ") {
  $diphthong_watch = false;
  $i = $i + 3;
} else {
  if (is_unmarked_vowel(substr("$verb", $i, 2))) { 
       $vowel = (substr("$verb", $i, 2));
    } else {
       $vowel = (substr("$verb", $i, 3));
    }
    if ( ( (accent_change($vowel, -1, -1, -1) == "ι") or (accent_change($vowel, -1, -1, -1) == "υ") ) and ($diphthong_watch == true) ) {
       $d = $syllables - 1;
       $vowel_array[$d][0] = $vowel_array[$d][0]."$vowel";
       $vowel_array[$d][2] = 1;
       $accent_test = accent_change($vowel, 0, -1, -1);
       if (($accent_test == "ι") or ($accent_test == "υ")) {
            $vowel_array[$d][3] = 0;
       } else if (($accent_test == "ί") or ($accent_test == "ύ")) {
           $vowel_array[$d][3] = 1;
       } else if (($accent_test == "ῖ") or ($accent_test == "ῦ")) {
           $vowel_array[$d][3] = 2;
       }
       $diphthong_watch = false;
   } else if ( ($vowel == "α") or ($vowel == "ε") or ($vowel == "η") or ($vowel == "ο") or ($vowel == "υ") ) {      
       $diphthong_watch = true;
       $vowel_array[$syllables][0] = $vowel;
       $vowel_array[$syllables][1] = $i;
       if ($vowel == "η") { 
          $vowel_array[$syllables][2] = 1;
       } else {
          $vowel_array[$syllables][2] = 0;
       }
       $vowel_array[$syllables][3] = 0;
       $syllables++;
    } else {
       $vowel_array[$syllables][0] = $vowel;
       $vowel_array[$syllables][1] = $i;
       if ((accent_change($vowel, -1, -1, -1) == "η") or (accent_change($vowel, -1, -1, -1) == "ω") or (accent_change($vowel, -1, -1, 0) == "ᾳ")) { 
          $vowel_array[$syllables][2] = 1;
       } else {
          $vowel_array[$syllables][2] = 0;
       }
       $accent_test = accent_change($vowel, 0, -1, -1);
       if (($accent_test == "α") or ($accent_test == "ε") or ($accent_test == "η") or ($accent_test == "ι") or ($accent_test == "ο") or ($accent_test == "υ") or ($accent_test == "ω")) {
            $vowel_array[$syllables][3] = 0;
       } else if (($accent_test == "ά") or ($accent_test == "έ") or ($accent_test == "ή") or ($accent_test == "ί") or ($accent_test == "ό") or ($accent_test == "ύ") or ($accent_test == "ώ")) {
           $vowel_array[$syllables][3] = 1;
       } else if (($accent_test == "ᾶ") or ($accent_test == "ῆ") or ($accent_test == "ῖ") or ($accent_test == "ῦ") or ($accent_test == "ῶ")) {
           $vowel_array[$syllables][3] = 2;
       }
       $diphthong_watch = false;
       $syllables++;
    }
    if (is_unmarked_vowel(substr("$verb", $i, 2))) { 
       $i = $i + 2;
    } else {
       $i = $i + 3;
    }
}
  endwhile;



  if (count($vowel_array) > 0) {
    $revarray = array_reverse($vowel_array);
  }
  return $revarray;

}


function accent_change ($vowel, $accent, $breath, $iota) {

if ($vowel == "α") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "α";
} else if ($vowel == "ἁ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "α";
} else if ($vowel == "ἀ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "α";
} else if ($vowel == "ά") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "α";
} else if ($vowel == "ἅ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "α";
} else if ($vowel == "ἄ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "α";
} else if ($vowel == "ᾶ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "α";
} else if ($vowel == "ἇ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "α";
} else if ($vowel == "ἆ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "α";
} else if ($vowel == "ᾳ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "α";
} else if ($vowel == "ᾁ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "α";
} else if ($vowel == "ᾀ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "α";
} else if ($vowel == "ᾴ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "α";
} else if ($vowel == "ᾅ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "α";
} else if ($vowel == "ᾄ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "α";
} else if ($vowel == "ᾷ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "α";
} else if ($vowel == "ᾇ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "α";
} else if ($vowel == "ᾆ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "α";
} else if ($vowel == "ε") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "ε";
} else if ($vowel == "ἑ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "ε";
} else if ($vowel == "ἐ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "ε";
} else if ($vowel == "έ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "ε";
} else if ($vowel == "ἕ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "ε";
} else if ($vowel == "ἔ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "ε";
} else if ($vowel == "η") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "η";
} else if ($vowel == "ἡ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "η";
} else if ($vowel == "ἠ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "η";
} else if ($vowel == "ή") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "η";
} else if ($vowel == "ἥ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "η";
} else if ($vowel == "ἤ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "η";
} else if ($vowel == "ῆ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "η";
} else if ($vowel == "ἧ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "η";
} else if ($vowel == "ἦ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "η";
} else if ($vowel == "ῃ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "η";
} else if ($vowel == "ᾑ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "η";
} else if ($vowel == "ᾐ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "η";
} else if ($vowel == "ῄ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "η";
} else if ($vowel == "ᾕ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "η";
} else if ($vowel == "ᾔ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "η";
} else if ($vowel == "ῇ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "η";
} else if ($vowel == "ᾗ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "η";
} else if ($vowel == "ᾖ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "η";
} else if ($vowel == "ι") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "ι";
} else if ($vowel == "ἱ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "ι";
} else if ($vowel == "ἰ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "ι";
} else if ($vowel == "ί") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "ι";
} else if ($vowel == "ἵ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "ι";
} else if ($vowel == "ἴ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "ι";
} else if ($vowel == "ῖ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "ι";
} else if ($vowel == "ἷ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "ι";
} else if ($vowel == "ἶ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "ι";
} else if ($vowel == "ο") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "ο";
} else if ($vowel == "ὁ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "ο";
} else if ($vowel == "ὀ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "ο";
} else if ($vowel == "ό") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "ο";
} else if ($vowel == "ὅ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "ο";
} else if ($vowel == "ὄ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "ο";
} else if ($vowel == "υ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "υ";
} else if ($vowel == "ὑ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "υ";
} else if ($vowel == "ὐ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "υ";
} else if ($vowel == "ύ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "υ";
} else if ($vowel == "ὕ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "υ";
} else if ($vowel == "ὔ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "υ";
} else if ($vowel == "ῦ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = -1;}
  $vowel = "υ";
} else if ($vowel == "ὗ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 1;}
  $vowel = "υ";
} else if ($vowel == "ὖ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 2;}
  $vowel = "υ";
} else if ($vowel == "ω") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "ω";
} else if ($vowel == "ὡ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "ω";
} else if ($vowel == "ὠ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "ω";
} else if ($vowel == "ώ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "ω";
} else if ($vowel == "ὥ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "ω";
} else if ($vowel == "ὤ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "ω";
} else if ($vowel == "ῶ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "ω";
} else if ($vowel == "ὧ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "ω";
} else if ($vowel == "ὦ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = -1;}
  $vowel = "ω";
} else if ($vowel == "ῳ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "ω";
} else if ($vowel == "ᾡ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "ω";
} else if ($vowel == "ᾠ") {
  if ($accent == 0) {$accent = -1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "ω";
} else if ($vowel == "ῴ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "ω";
} else if ($vowel == "ᾥ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "ω";
} else if ($vowel == "ᾤ") {
  if ($accent == 0) {$accent = 1;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "ω";
} else if ($vowel == "ῷ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = -1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "ω";
} else if ($vowel == "ᾧ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 1;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "ω";
} else if ($vowel == "ᾦ") {
  if ($accent == 0) {$accent = 2;}
  if ($breath == 0) {$breath = 2;}
  if ($iota == 0) {$iota = 1;}
  $vowel = "ω";
}




if ($vowel == "α") {
  if ($accent == -1) {
      if ($breath == -1) {
         if ($iota == -1) {
            return "α";
         } else {
            return "ᾳ";
         }
      } else if ($breath == 1) {
         if ($iota == -1) {
            return "ἁ";
         } else {
            return "ᾁ";
         }
     } else if ($breath == 2) {
         if ($iota == -1) {
            return "ἀ";
         } else {
            return "ᾀ";
         }
     }
  } else if ($accent == 1) {
      if ($breath == -1) {
         if ($iota == -1) {
            return "ά";
         } else {
            return "ᾴ";
         }
      } else if ($breath == 1) {
         if ($iota == -1) {
            return "ἅ";
         } else {
            return "ᾅ";
         }
     } else if ($breath == 2) {
         if ($iota == -1) {
            return "ἄ";
         } else {
            return "ᾄ";
         }
     }
  } else if ($accent == 2) {
      if ($breath == -1) {
         if ($iota == -1) {
            return "ᾶ";
         } else {
            return "ᾷ";
         }
      } else if ($breath == 1) {
         if ($iota == -1) {
            return "ἇ";
         } else {
            return "ᾇ";
         }
     } else if ($breath == 2) {
         if ($iota == -1) {
            return "ἆ";
         } else {
            return "ᾆ";
         }
     }
  }
}



if ($vowel == "ε") {
  if ($accent == -1) {
      if ($breath == -1) {
            return "ε";
      } else if ($breath == 1) {
            return "ἑ";
     } else if ($breath == 2) {
            return "ἐ";
     }
  } else if ($accent == 1) {
      if ($breath == -1) {
            return "έ";
      } else if ($breath == 1) {
            return "ἕ";
     } else if ($breath == 2) {
            return "ἔ";
     } 
  }
}



if ($vowel == "η") {
  if ($accent == -1) {
      if ($breath == -1) {
         if ($iota == -1) {
            return "η";
         } else {
            return "ῃ";
         }
      } else if ($breath == 1) {
         if ($iota == -1) {
            return "ἡ";
         } else {
            return "ᾑ";
         }
     } else if ($breath == 2) {
         if ($iota == -1) {
            return "ἠ";
         } else {
            return "ᾐ";
         }
     }
  } else if ($accent == 1) {
      if ($breath == -1) {
         if ($iota == -1) {
            return "ή";
         } else {
            return "ῄ";
         }
      } else if ($breath == 1) {
         if ($iota == -1) {
            return "ἥ";
         } else {
            return "ᾕ";
         }
     } else if ($breath == 2) {
         if ($iota == -1) {
            return "ἤ";
         } else {
            return "ᾔ";
         }
     }
  } else if ($accent == 2) {
      if ($breath == -1) {
         if ($iota == -1) {
            return "ῆ";
         } else {
            return "ῇ";
         }
      } else if ($breath == 1) {
         if ($iota == -1) {
            return "ἧ";
         } else {
            return "ᾗ";
         }
     } else if ($breath == 2) {
         if ($iota == -1) {
            return "ἦ";
         } else {
            return "ᾖ";
         }
     }
  }
}


if ($vowel == "ι") {
  if ($accent == -1) {
      if ($breath == -1) {
            return "ι";
      } else if ($breath == 1) {
            return "ἱ";
     } else if ($breath == 2) {
            return "ἰ";
     }
  } else if ($accent == 1) {
      if ($breath == -1) {
            return "ί";
      } else if ($breath == 1) {
            return "ἵ";
     } else if ($breath == 2) {
            return "ἴ";
     }
  } else if ($accent == 2) {
      if ($breath == -1) {
            return "ῖ";
      } else if ($breath == 1) {
            return "ἷ";
     } else if ($breath == 2) {
            return "ἶ";
     }
  }
}



if ($vowel == "ο") {
  if ($accent == -1) {
      if ($breath == -1) {
            return "ο";
      } else if ($breath == 1) {
            return "ὁ";
     } else if ($breath == 2) {
            return "ὀ";
     }
  } else if ($accent == 1) {
      if ($breath == -1) {
            return "ό";
      } else if ($breath == 1) {
            return "ὅ";
     } else if ($breath == 2) {
            return "ὄ";
     } 
  }
}


if ($vowel == "υ") {
  if ($accent == -1) {
      if ($breath == -1) {
            return "υ";
      } else if ($breath == 1) {
            return "ὑ";
     } else if ($breath == 2) {
            return "ὐ";
     }
  } else if ($accent == 1) {
      if ($breath == -1) {
            return "ύ";
      } else if ($breath == 1) {
            return "ὕ";
     } else if ($breath == 2) {
            return "ὔ";
     }
  } else if ($accent == 2) {
      if ($breath == -1) {
            return "ῦ";
      } else if ($breath == 1) {
            return "ὗ";
     } else if ($breath == 2) {
            return "ὖ";
     }
  }
}



if ($vowel == "ω") {




  if ($accent == -1) {
      if ($breath == -1) {
         if ($iota == -1) {
            return "ω";
         } else {
            return "ῳ";
         }
      } else if ($breath == 1) {
         if ($iota == -1) {
            return "ὡ";
         } else {
            return "ᾡ";
         }
     } else if ($breath == 2) {
         if ($iota == -1) {
            return "ὠ";
         } else {
            return "ᾠ";
         }
     }


  } else if ($accent == 1) {
      if ($breath == -1) {
         if ($iota == -1) {
            return "ώ";
         } else {
            return "ῴ";
         }
      } else if ($breath == 1) {
         if ($iota == -1) {
            return "ὥ";
         } else {
            return "ᾥ";
         }
     } else if ($breath == 2) {
         if ($iota == -1) {
            return "ὤ";
         } else {
            return "ᾤ";
         }
     }

  } else if ($accent == 2) {
      if ($breath == -1) {
         if ($iota == -1) {
            return "ῶ";
         } else {
            return "ῷ";
         }
      } else if ($breath == 1) {
         if ($iota == -1) {
            return "ὧ";
         } else {
            return "ᾧ";
         }
     } else if ($breath == 2) {
         if ($iota == -1) {
            return "ὦ";
         } else {
            return "ᾦ";
         }
     }
  }
}
}



function add_augment ($stem) {
  if (is_consonant(substr("$stem", 0, 2))) { 
   $stem = 'ἐ'.$stem;
   return $stem;
  } else if (substr("$stem", 0, 3) == "ῥ") {
   return 'ἐρρ'.substr("$stem", 3);
  } else if (is_unmarked_vowel(substr("$stem", 0, 2))) { 
   $vowel_to_lengthen = accent_change(substr("$stem", 2, 3), -1, 0, 0);
   $vowel_to_lengthen = substr("$stem", 0, 2).$vowel_to_lengthen; 
if (($vowel_to_lengthen == "αἰ") or ($vowel_to_lengthen == "εἰ")) {
      $augment = "ᾐ";   
   } else if (($vowel_to_lengthen == "αἱ") or ($vowel_to_lengthen == "εἱ")) {
      $augment = "ᾑ";   
   } else if (($vowel_to_lengthen == "αὐ") or ($vowel_to_lengthen == "εὐ")) {
      $augment = "ηὐ";   
   } else if (($vowel_to_lengthen == "αὑ") or ($vowel_to_lengthen == "εὑ")) {
      $augment = "ηὑ";   
   } else if ($vowel_to_lengthen == "οἰ") {
      $augment = "ᾠ";   
   } else if ($vowel_to_lengthen == "οἱ") {
      $augment = "ᾡ";   
   } else {
      $augment = $vowel_to_lengthen;
   }
   $stem = substr("$stem", 5);
   $stem = $augment.$stem;
   return $stem;
  } else { 
   $vowel_to_lengthen =  accent_change(substr("$stem", 0, 3), -1, 0, 0);
   if (($vowel_to_lengthen == "ἀ") or ($vowel_to_lengthen == "ἐ")) {
       if (substr("$stem", 0, 7) == "ἀνα") {
         return "ἀνη".substr("$stem", 7);
       } else if ((substr("$stem", 3) == "χ") or ($stem == "ἐ") or ($stem == "ἕλκ")) {
         $augment = "εἰ";
      } else {
         $augment = "ἠ";
       }
   } else if (($vowel_to_lengthen == "ἁ") or ($vowel_to_lengthen == "ἑ")) {
       if (substr("$stem", 3) == "π" or ($stem == "ἕλκ")) {
         $augment = "εἱ";
       } else {
        $augment = "ἡ";
       }
   } else if ($vowel_to_lengthen == "ᾁ") {
      $augment = "ᾑ";
   } else if ($vowel_to_lengthen == "ᾀ") {
      $augment = "ᾐ";
   } else if ($vowel_to_lengthen == "ὁ") {
      $augment = "ὡ";
   } else if ($vowel_to_lengthen == "ὀ") {
      $augment = "ὠ";
   } else {
      $augment = $vowel_to_lengthen;
   }
   $stem = substr("$stem", 3);
   $stem = $augment.$stem;
   return $stem;
  } 
}

function remove_augment ($stem) {

global $specidictionary;

 if (accent_change(substr("$stem", 0, 3), -1, 0, -1) == "ἐ") {
   $stem = (substr("$stem", 3));
   if (is_consonant(substr("$stem", 0, 2))) {
      if (substr("$stem", 0, 4) == "ρρ") {
        return 'ῥ'.substr($stem, 4);
      } else {
        return $stem;
      }
    } else {
      if (is_unmarked_vowel(substr("$stem", 0, 2))) {
        $vowel_to_deal = accent_change(substr("$stem", 0, 2), 0, 2, 0);
        return $vowel_to_deal.substr("$stem", 2);
      } else {
        $vowel_to_deal = accent_change(substr("$stem", 0, 3), 0, 2, 0);
        return $vowel_to_deal.substr("$stem", 3);
      }
    }
 } else if (is_unmarked_vowel(substr("$stem", 0, 2))) {
    $diphthong_to_deal = accent_change(substr("$stem", 2, 3), -1, 0, 0);
    $diphthong_to_deal = substr("$stem", 0, 2).$diphthong_to_deal;
    if ($diphthong_to_deal == "εἰ") {
          if (substr("$stem", 0, 7) == "εἶπ") {
             return $stem;
          } else {
            $unaugmented_vowel = "ἐ";
          }
    } else if ($diphthong_to_deal == "εἱ") {
            $unaugmented_vowel = "ἑ";
    } else if ($diphthong_to_deal == "ηὐ") {
        if (substr("$specidictionary", 0, 2) == "α") {
             $unaugmented_vowel = "αὐ";
        } else {
              $unaugmented_vowel = "εὐ";
        }
    } else if ($diphthong_to_deal == "ηὑ") {
        if (substr("$specidictionary", 0, 2) == "α") {
             $unaugmented_vowel = "αὑ";
        } else {
              $unaugmented_vowel = "εὑ";
        }
    }
   return $unaugmented_vowel.substr("$stem", 5);
 } else {
    $vowel_to_deal = accent_change(substr("$stem", 0, 3), -1, 0, 0);
   if ($vowel_to_deal == "ἠ") {
        if ((accent_change(substr($specidictionary, 0, 3), -1, -1, -1) == "α") or (substr($specidictionary, 0, 2) == "α")) {
             $unaugmented_vowel = "ἀ";
        } else {
             $unaugmented_vowel = "ἐ";
        }
   } else if ($vowel_to_deal == "ἡ") {
        if ((accent_change(substr($specidictionary, 0, 3), -1, -1, -1) == "α") or (substr($specidictionary, 0, 2) == "α")) {
             $unaugmented_vowel = "ἁ";
        } else {
             $unaugmented_vowel = "ἑ";
        }
   } else if ($vowel_to_deal == "ᾑ") {
        if (substr("$specidictionary", 0, 2) == "α") {
             $unaugmented_vowel = "αἱ";
        } else if (accent_change(substr("$specidictionary", 0, 3), -1, -1, 0) == "ᾳ") {
             $unaugmented_vowel = "ᾁ";
        } else {
             $unaugmented_vowel = "εἱ";
        }
   } else if ($vowel_to_deal == "ᾐ") {
        if (substr("$specidictionary", 0, 2) == "α") {
             $unaugmented_vowel = "αἰ";
        } else if (substr("$specidictionary", 0, 2) == "ε") {
             $unaugmented_vowel = "εἰ";
        } else {
             $unaugmented_vowel = "ᾀ";
        }
   } else if ($vowel_to_deal == "ὡ") {
      $unaugmented_vowel = "ὁ";
   } else if ($vowel_to_deal == "ὠ") {
      $unaugmented_vowel = "ὀ";
   } else if ($vowel_to_deal == "ᾠ") {
      $unaugmented_vowel = "οἰ";
   } else if ($vowel_to_deal == "ᾡ") {
      $unaugmented_vowel = "οἱ";
   } else if ($vowel_to_deal == "ἀ") {
       if (substr("$stem", 0, 8) == "ἀνή") {
         return "ἀνά".substr("$stem", 8);
       } else if (substr("$stem", 0, 7) == "ἀνη") {
         return "ἀνα".substr("$stem", 7);
       } else {
         $unaugmented_vowel = $vowel_to_deal;
       }
   } else {
      $unaugmented_vowel = $vowel_to_deal;
   }   
    return $unaugmented_vowel.substr("$stem", 3);
  }
}



function is_consonant ($letter) {
  if ($letter == "β") {
    return true;
  } else if ($letter == "γ") {
    return true;
  } else if ($letter == "δ") {
    return true;
  } else if ($letter == "ζ") {
    return true;
  } else if ($letter == "θ") {
    return true;
  } else if ($letter == "κ") {
    return true;
  } else if ($letter == "λ") {
    return true;
  } else if ($letter == "μ") {
    return true;
  } else if ($letter == "ν") {
    return true;
  } else if ($letter == "ξ") {
    return true;
  } else if ($letter == "π") {
    return true;
  } else if ($letter == "ρ") {
    return true;
  } else if ($letter == "σ") {
    return true;
  } else if ($letter == "τ") {
    return true;
  } else if ($letter == "φ") {
    return true;
  } else if ($letter == "χ") {
    return true;
  } else if ($letter == "ψ") {
    return true;
  } else {
    return false;
  } 
}


function is_unmarked_vowel ($letter) {
  if ($letter == "α") {
    return true;
  } else if ($letter == "ε") {
    return true;
  } else if ($letter == "η") {
    return true;
  } else if ($letter == "ι") {
    return true;
  } else if ($letter == "ο") {
    return true;
  } else if ($letter == "υ") {
    return true;
  } else if ($letter == "ω") {
    return true;
  } else {
    return false;
  } 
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

} else if ($mood == "PART") {

if ($selector[1] == 0) {
  echo "masculine singular nominative participle";
} else if ($selector[1] == 1) {
  echo "feminine singular nominative participle";
} else if ($selector[1] == 2) {
  echo "neuter singular nominative participle";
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
} else if ($tense == "AOR") {
  echo ('aorist ');
} else if ($tense == "PER") {
  echo ('perfect ');
} else if ($tense == "PLU") {
  echo ('pluperfect ');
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
} else if ($mood == "OPT") {
  echo ('optative ');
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
} else if ($voice == "MID") {
  echo ('middle ');
} else if ($voice == "PASS") {
  echo ('passive ');
}

if ($_POST["voice"] != $_POST["extantvoice"]) {
  echo ("</b>");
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



function url_encode ($to_encode) {
  $l = "";
  for ($i = 0; $i < strlen($to_encode); $i++) {
     $j = ord(substr($to_encode, $i, 1));
     if ($j < 138) {
       $j = $j - 80;
     } else if ($j < 164) {
       $j = $j - 73;
     } else if ($j < 190) {
        $j = $j - 67;
     } else if ($j < 192) {
        $j = $j - 150;
     } else if ($j == 206) {
        $j = 45;
     } else if ($j == 207) {
        $j = 95;
     } else if ($j == 225) {
        $j = 33;
     }
     $k = chr($j);
     $l = "$l"."$k"; 
  }
  return $l;
}

function url_decode ($to_decode) {
  $l = "";
  for ($i = 0; $i < strlen($to_decode); $i++) {
     $j = ord(substr($to_decode, $i, 1));
     if ($j == 33) {
       $j = 225;
     } else if ($j < 42) {
       $j = $j + 150;
     } else if ($j == 45) {
        $j = 206;
     } else if ($j < 58) {
        $j = $j + 80;
     } else if ($j < 91) {
        $j = $j + 73;
     } else if ($j == 95) {
        $j = 207;
     } else if ($j < 190) {
        $j = $j + 67;
     }
     $k = chr($j);
     $l = "$l"."$k"; 
  }
  return $l;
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
<tr><td colspan=3 bgcolor=#663333 cellpadding=0 align=center valign=middle>
<p class=header>
[Greek] <a href=latin.php>[Latin]</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[en] <a href="sphinx-de.php">[de]</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Σφίγξ Classical Grammar Drill&nbsp;&nbsp;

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
if (!isset($_POST['parts6'])) { $_POST['parts6'] = ''; }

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
<a href=sphinx.php>Return to drill</a>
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

$handle = @fopen("principalparts.txt", "r");
if ($handle) {
    while (!feof($handle)) {
       $l = fgets($handle, 4096);
       if (strlen($l) > 0) {
          $stems[count($stems)] = $l;
       }
    }
}

foreach ($stems as $s) { 
        $stem_pieces = explode(",", $s);
        if ($stem_pieces[1] != "spacer") {
          echo '<a href=sphinx.php?paradigm='.url_encode($stem_pieces[0]).' target=_blank>'.$stem_pieces[0].', to '.$stem_pieces[6].'</a><br>'."\n";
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
      if ($v == "W0") {
         $is_licit[0] = true;
      } else if ($v == "W1") {
         $is_licit[1] = true;
       } else if ($v == "W2") {
         $is_licit[2] = true;
       } else if ($v == "OMAI") {
         $is_licit[3] = true;
      } else if ($v == "MI") {
         $is_licit[4] = true;
       } else if ($v == "IRR") {
         $is_licit[5] = true;
       }
  }

$filepos = 0;
$handle = @fopen("principalparts.txt", "r");
if ($handle) {
    while (!feof($handle)) {
      $l = fgets($handle, 4096);
      $lo = substr(trim($l), -1);
      if ($is_licit[$lo]) {
        $stems[count($stems)] = $l;
         $number[count($stems)] = $filepos;
      }
    $filepos++;
    }
}
   $what_number_verb = mt_rand(0, count($stems) - 1); 
   $principal_parts = explode(",", $stems[$what_number_verb]);
   $what_pos = $number[$what_number_verb];

    fclose($handle);

if (($principal_parts[0] == "εἰμί") or ($principal_parts[0] == "εἶμι") or ($principal_parts[0] == "οἶδα") or ($principal_parts[0] == "φημί")) {
   $verb_selector[2] = 0;
} else {

for ($i = 0; $i < 3; $i++) {
   foreach ($voices as $v) {
      if ($v == $i) {
         $possible_voices[count($possible_voices)] = $i;      
      }
  }
}

   $j = count($possible_voices) - 1;
   $j = mt_rand(0, $j); 
   $verb_selector[2] = $possible_voices[$j];


}

for ($i=0; $i < 23; $i++) {
  $is_licit[$i] = true;
}

if (substr($principal_parts[0], -6) == "μαι") {
  if (($verb_selector[2] == 0) and ($principal_parts[3] != "-")) {
     $is_licit[0] = false;
     $is_licit[1] = false;
     $is_licit[2] = false;
     $is_licit[3] = false;     
     $is_licit[4] = false;
     $is_licit[5] = false;
     $is_licit[6] = false;
     $is_licit[7] = false;
     $is_licit[8] = false;
     $is_licit[9] = false;
     $is_licit[10] = false;   
     $is_licit[11] = false;
     $is_licit[12] = false;
     $is_licit[13] = false;
     $is_licit[14] = false;
     $is_licit[15] = false;
     $is_licit[16] = false; 
  } else if (($verb_selector[2] == 2) and ($principal_parts[5] != "-")) {
     $is_licit[0] = false;
     $is_licit[1] = false;
     $is_licit[2] = false;
     $is_licit[3] = false;     
     $is_licit[4] = false;
     $is_licit[5] = false;
     $is_licit[6] = false;
     $is_licit[17] = false;
     $is_licit[18] = false;
     $is_licit[19] = false;
     $is_licit[20] = false;
     $is_licit[21] = false;
     $is_licit[22] = false;     
  } else {
     $verb_selector[2] = 1;
  }
}

if ($verb_selector[2] == 0) { 
   $verb_voice = "ACT";
   if ((substr($principal_parts[1], -6) == "μαι") or ($principal_parts[1] == "-")) {
     $is_licit[7] = false;
     $is_licit[8] = false;
     $is_licit[9] = false;
     $is_licit[10] = false;
  }
   if (($principal_parts[2] == "-") or (substr($principal_parts[2], -6) == "μην")) {
     $is_licit[11] = false;
     $is_licit[12] = false;
     $is_licit[13] = false;
     $is_licit[14] = false;
     $is_licit[15] = false;
     $is_licit[16] = false;
   }
   if ($principal_parts[3] == "-") {
     $is_licit[17] = false;
     $is_licit[18] = false;
     $is_licit[19] = false;
     $is_licit[20] = false;
     $is_licit[21] = false;
     $is_licit[22] = false;
   }
} else if ($verb_selector[2] == 1) { 
   $verb_voice = "MID";
   $is_licit[18] = false;
   $is_licit[19] = false;
   if ($principal_parts[1] == "-") {
     $is_licit[7] = false;
     $is_licit[8] = false;
     $is_licit[9] = false;
     $is_licit[10] = false;
  }
   if ($principal_parts[2] == "-") {
     $is_licit[11] = false;
     $is_licit[12] = false;
     $is_licit[13] = false;
     $is_licit[14] = false;
     $is_licit[15] = false;
     $is_licit[16] = false;
   }
   if ($principal_parts[4] == "-") {
     $is_licit[17] = false;
     $is_licit[20] = false;
     $is_licit[21] = false;
     $is_licit[22] = false;
   }
} else if ($verb_selector[2] == 2) { 
   $verb_voice = "PASS";
   $is_licit[18] = false;
   $is_licit[19] = false;
   if ($principal_parts[5] == "-") {
     $is_licit[7] = false;
     $is_licit[8] = false;
     $is_licit[9] = false;
     $is_licit[10] = false;
     $is_licit[11] = false;
     $is_licit[12] = false;
     $is_licit[13] = false;
     $is_licit[14] = false;
     $is_licit[15] = false;
     $is_licit[16] = false;
   }
   if ($principal_parts[4] == "-") {
     $is_licit[17] = false;
     $is_licit[20] = false;
     $is_licit[21] = false;
     $is_licit[22] = false;
   }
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
      } else if ($t == "AOR") {
         $is_extant[3] = true;
      } else if ($t == "PER") {
         $is_extant[4] = true;
      } else if ($t == "PLU") {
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
      } else if ($m == "OPT") {
         $is_extant[9] = true;
      } else if ($m == "INF") {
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
}

if ($is_extant[2] == false) {
  for ($i = 7; $i < 11; $i++) {
     $is_licit[$i] = false;
  }
}

if ($is_extant[3] == false) {
  for ($i = 11; $i < 17; $i++) {
     $is_licit[$i] = false;
  }
}

if ($is_extant[4] == false) {
  for ($i = 17; $i < 22; $i++) {
     $is_licit[$i] = false;
  }
}

if ($is_extant[5] == false) {
     $is_licit[22] = false;
}

if ($is_extant[6] == false) {
     $is_licit[0] = false;
     $is_licit[6] = false;
     $is_licit[7] = false;
     $is_licit[11] = false;
     $is_licit[17] = false;
     $is_licit[22] = false;
}

if ($is_extant[7] == false) {
     $is_licit[1] = false;
     $is_licit[12] = false;
}

if ($is_extant[8] == false) {
     $is_licit[2] = false;
     $is_licit[13] = false;
     $is_licit[18] = false;
}

if ($is_extant[9] == false) {
     $is_licit[3] = false;
     $is_licit[8] = false;
     $is_licit[14] = false;
     $is_licit[19] = false;
}

if ($is_extant[10] == false) {
     $is_licit[4] = false;
     $is_licit[9] = false;
     $is_licit[15] = false;
     $is_licit[20] = false;
}

if ($is_extant[11] == false) {
     $is_licit[5] = false;
     $is_licit[10] = false;
     $is_licit[16] = false;
     $is_licit[21] = false;
}

for ($i = 0; $i < 23; $i++) {
   if ($is_licit[$i] == true) {
       $possible_tenses[count($possible_tenses)] = $i;      
   }
}


$j = count($possible_tenses) - 1;
$j = mt_rand(0, $j); 
$verb_selector[0] = $possible_tenses[$j];


if ($verb_selector[0] < 6) { 
   $verb_tense = "PRES";
} else if ($verb_selector[0] < 7) { 
   $verb_tense = "IMP";
} else if ($verb_selector[0] < 11) { 
   $verb_tense = "FUT";
} else if ($verb_selector[0] < 17) { 
   $verb_tense = "AOR";
} else if ($verb_selector[0] < 22) { 
   $verb_tense = "PER";
} else {
   $verb_tense = "PLU";
}

if (($verb_selector[0] == 5) or ($verb_selector[0] == 10) or ($verb_selector[0] == 16) or ($verb_selector[0] == 21)) {
   $verb_mood = "PART";
   $verb_selector[1] = mt_rand(0, 2);
} else if (($verb_selector[0] == 1) or ($verb_selector[0] == 12)) {
   $verb_mood = "IMP";
   $verb_selector[1] = mt_rand(0, 1);
} else {
   $verb_selector[1] = mt_rand(0, 5);
   if (($verb_selector[0] == 4) or ($verb_selector[0] == 9) or ($verb_selector[0] == 15) or ($verb_selector[0] == 20)) {
       $verb_mood = "INF";
   } else if (($verb_selector[0] == 2) or ($verb_selector[0] == 13) or ($verb_selector[0] == 18)) {
       $verb_mood = "SUB";
   } else if (($verb_selector[0] == 3) or ($verb_selector[0] == 8) or ($verb_selector[0] == 14) or ($verb_selector[0] == 19)) {
       $verb_mood = "OPT";
   } else {
       $verb_mood = "IND";
   }
}

echo ('<p>');
echo ('<font size=+2>');

$random_verb = return_verb_form ($verb_voice, $verb_tense, $verb_mood, $verb_selector, $principal_parts);

echo $random_verb;

echo ('</font>');

echo '<input type="hidden" name="thatoldverb" value="'.url_encode($random_verb).'">';
} else {
$principal_parts = array($_POST["parts0"], $_POST["parts1"], $_POST["parts2"], $_POST["parts3"], $_POST["parts4"], $_POST["parts5"], $_POST["parts6"]);

}

?>

<p>



<?PHP if ($_POST["op"] == "ds") { ?>


<?PHP if ($_POST["current_state"] == "question") { ?>
<input type="hidden" name="current_state" value="answer">



<?PHP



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

$that_old_verb = url_decode($_POST["thatoldverb"]);

$iii = 0;
$handle = @fopen("principalparts.txt", "r");
if ($handle) {
    while (!feof($handle)) {
      $l = fgets($handle, 4096);
      $ls = explode(",", $l);
      if ($ls[0] == $_POST["dictionary_form"] || $iii == $_POST["dictionary_form"]) {
          $your_principal_parts = $ls;
        }
      $iii++;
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


report_render ($_POST["extantvoice"], $_POST["extanttense"], $_POST["extantmood"], $extant_selector, $_POST["parts0"], $_POST["parts6"]);
echo (".");
echo ('<p>');

if ($that_old_verb != $your_verb) {
  echo ("You selected the ");
    report_render ($_POST["voice"], $_POST["tense"], $_POST["mood"], $your_selector, $your_principal_parts[0], $your_principal_parts[6]);
  echo (", which is ");
  echo "<b>".$your_verb."</b>.";

} else {
  if (($_POST["extantvoice"] != $_POST["voice"]) or ($_POST["extanttense"] != $_POST["tense"]) or ($_POST["extantmood"] != $_POST["mood"]) or (($extant_selector[1] != $your_selector[1]) and ($_POST["extantmood"] != "INF"))) {
    echo ("You selected the identical ");
    report_render ($_POST["voice"], $_POST["tense"], $_POST["mood"], $your_selector, $your_principal_parts[0], $your_principal_parts[6]);
    echo (", which is also ");
    echo "<b>".$your_verb."</b>.";
  }
}
?>

<p>

<?PHP
echo '<b><a href=sphinx.php?paradigm='.$_POST["dictionary_form"].' target="_blank">View paradigm: ';
echo $your_principal_parts[0];

if ($_POST["dictionary_form"] != ($_POST["what_pos"]+1)) {
   echo '</a></b></p>';
   echo '<p><b><a href=sphinx.php?paradigm='.($_POST["what_pos"]+1).' target="_blank">View paradigm: ';
   echo $_POST["parts0"];
}
?>
</a></b>
<p>


<input type="submit" value="next verb" name="submit">


<p>



<input type="hidden" name="verbs[]" value="8nll">
<input type="hidden" name="tenses[]" value="8nll">
<input type="hidden" name="voices[]" value="8nll">
<input type="hidden" name="moods[]" value="8nll"> 


<?PHP } else { ?>

</font><p>

<input type="hidden" name="current_state" value="question">

<select name=person length=15>
<option value=0> 1st singular</option>
<option value=1> 2nd singular</option>
<option value=2> 3rd singular</option>
<option value=3> 1st plural</option>
<option value=4> 2nd plural</option>
<option value=5> 3rd plural</option>
<option>--Participles---
<option value=0> masc. nom. sing.</option>
<option value=1> fem. nom. sing.</option>
<option value=2> neut. nom. sing.</option>
</select>
person;
<br>

<select name=tense length=15>
<option value="PRES"> present</option>
<option value="FUT"> future</option>
<option value="IMP"> imperfect</option>
<option value="AOR"> aorist</option>
<option value="PER"> perfect</option>
<option value="PLU"> pluperfect</option>
</select>
tense;
<br>

<select name=mood length=15>
<option value="IND"> indicative</option>
<option value = "IMP"> imperative</option>
<option value="SUB"> subjunctive</option>
<option value="OPT"> optative</option>
<option value="INF"> infinitive</option>
<option value="PART"> participle</option>
</select>
mood;
<br>

<select name=voice length=15>
<option value="ACT"> active</option>
<option value="PASS"> passive</option>
<option value="MID"> middle</option>
</select>
voice
<p>
of dictionary form 

<select name=dictionary_form length=20>
<?PHP
$ii == 0;
foreach ($stems as $s) { 
         $ii++;
        $stem_pieces = explode(",", $s);
         if (strlen($stem_pieces[0]) > 0) {
            echo '<option value="'.$number[$ii].'">'.$stem_pieces[0]."</option>\n";
         }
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
<input type="hidden" name="parts6" value="<?PHP echo $principal_parts[6]; ?>">
<input type="hidden" name="what_pos" value="<?php echo $what_pos; ?>">
<input type="submit" value="submit" name="submit">

<input type="hidden" name="verbs[]" value="8nll">
<input type="hidden" name="tenses[]" value="8nll">
<input type="hidden" name="voices[]" value="8nll">
<input type="hidden" name="moods[]" value="8nll"> 

<?PHP } } else { ?>

<input type="submit" value="begin drill" name="submit">
<input type="hidden" name="current_state" value="answer">

<?PHP } ?>
</td>
<td width=50></td>
<img src=sphinx.gif border=0 width=50 height=1><br>
<td class=menu>
<img src=sphinx.gif border=0 width=250 height=1><br>
<p class=menu>
<a href=sphinx.php?paradigms target=_top>View all paradigms</a>
<p class=menu>
<a href=sphinx_help.html target=_top>About this site</a>
<p class=menu>
Include in drill:<p class=menu>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "W0") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="W0"> verbs in ω (vowel stems, uncontracted)<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "W1") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="W1"> verbs in ω (vowel stems, contracted)<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "W2") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="W2">  verbs in ω (consonant stems)<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "OMAI") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="OMAI"> verbs in ομαι<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "MI") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="MI"> verbs in μι and μαι<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($verbs as $v) { if ($v == "IRR") { echo ("checked"); } } } else { echo ("checked"); }?> name="verbs[]" value="IRR"> irregular verbs (εἰμί, οἶδα, etc.)<br>
<p class=menu>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "PRE") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="PRE"> present<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "IMP") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="IMP"> imperfect<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "FUT") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="FUT"> future<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "AOR") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="AOR"> aorist<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "PER") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="PER"> perfect<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($tenses as $t) { if ($t == "PLU") { echo ("checked"); } } } else { echo ("checked"); }?> name="tenses[]" value="PLU"> pluperfect<br>
<p class=menu>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($voices as $v) { if ($v == "0") { echo ("checked"); } } } else { echo ("checked"); }?> name="voices[]" value="0"> active<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($voices as $v) { if ($v == "1") { echo ("checked"); } } } else { echo ("checked"); }?> name="voices[]" value="1"> middle<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($voices as $v) { if ($v == "2") { echo ("checked"); } } } else { echo ("checked"); }?> name="voices[]" value="2"> passive<br>
<p class=menu>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "IND") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="IND"> indicative<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "IMP") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="IMP"> imperative<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "SUB") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="SUB"> subjunctive<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "OPT") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="OPT"> optative<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "INF") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="INF"> infinitive<br>
<input type="checkbox" <?PHP if ($_POST['op'] == "ds") { foreach ($moods as $m) { if ($m == "PAR") { echo ("checked"); } } } else { echo ("checked"); }?> name="moods[]" value="PAR"> participles<br>

</form>
</table>


</body>

<?PHP

}

} else if (substr($targent, 0, 8) == "paradigm") {

$targent = substr($targent, 9);

$dictionary_form = url_decode($targent);

$handle = @fopen("principalparts.txt", "r");

$i=0;

if ($handle) {
    while (!feof($handle)) {
      $l = fgets($handle, 4096);
      $ls = explode(",", $l);
        if ($ls[0] == $dictionary_form || $i == $targent) {
          $principal_parts = $ls;
        }
      $i++;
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
<p class=header>Σφίγξ Classical Grammar Drill&nbsp;&nbsp;
</table>

<p>Verb Paradigm: 

<?PHP

echo $principal_parts[0].', to '.$principal_parts[6].'<br>';

echo '('.$principal_parts[0].', '.$principal_parts[1].', '.$principal_parts[2].', '.$principal_parts[3].', '.$principal_parts[4].', '.$principal_parts[5].')';

?>

<p>

<table border=0 cellpadding=10 cellspacing=0>

<?PHP 

if ((substr($principal_parts[0], -6) != "μαι") or ($principal_parts[3] != "-")) {

echo '<tr><td colspan=6 bgcolor=#000000 class=voicetitle><b>ACTIVE VOICE</b></td>'."\n";

}

if (substr($principal_parts[0], -6) != "μαι") {

echo '<tr><td width=140 valign=top bgcolor=#f0d8c8><span class=tensehead>Present <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PRES", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}



echo '<td width=140 valign=top bgcolor=#f0e0d4><span class=tensehead>Present <br>subjunctive</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PRES", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td width=140 valign=top bgcolor=#f0e8e0><span class=tensehead>Present <br>optative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PRES", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td width=140 valign=top bgcolor=#f0e0d4><span class=tensehead>Present <br>infinitive</span><p>'."\n";

  $n = return_verb_form ("ACT", "PRES", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td width=140 valign=top bgcolor=#f0e8e0><span class=tensehead>Present <br>participles</span><p>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PRES", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td width=140 valign=top bgcolor=#f0e0d4><span class=tensehead>Present <br>imperative</span><p>'."\n";


for ($i = 0; $i < 2; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PRES", "IMP", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

}


if (((substr($principal_parts[0], -6) != "μαι") or ($principal_parts[0] == "ἔρχομαι")) and ($principal_parts[2] != "-") and (substr($principal_parts[2], -6) != "μην")) {

echo '<tr><td valign=top bgcolor=#e8e0c8><span class=tensehead>Aorist <br> indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "AOR", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Aorist <br> subjunctive</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "AOR", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead>Aorist <br>optative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "AOR", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Aorist <br>infinitive</span><p>'."\n";

  $n = return_verb_form ("ACT", "AOR", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead>Aorist <br>participles</span><p>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "AOR", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Aorist<br>imperative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "AOR", "IMP", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}
}


if ((substr($principal_parts[1], -6) != "μαι") and ($principal_parts[1] != "-")) {

echo '<tr><td valign=top bgcolor=#d0e8d0><span class=tensehead>Future <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "FUT", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#d8ecd8><p>'."\n";


echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Future <br>optative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "FUT", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#d8ecd8><span class=tensehead>Future <br>infinitive</span><p>'."\n";

  $n = return_verb_form ("ACT", "FUT", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Future <br>participles</span><p>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "FUT", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

} else {

  if (substr($principal_parts[0], -6) != "μαι") {
     echo '<tr><td colspan=5><p>'."\n";
  }

}

if (substr($principal_parts[0], -6) != "μαι") {

echo '<td bgcolor=d8c8f0 valign=top><span class=tensehead>Imperfect <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "IMP", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

}

if ($principal_parts[3] != "-") {

echo '<tr><td valign=top bgcolor=#c8e0e8><span class=tensehead>Perfect <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PER", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#d0e4ec><span class=tensehead>Perfect <br>subjunctive</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PER", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#d8e0f0><span class=tensehead>Perfect <br>optative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PER", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#d0e4ec><span class=tensehead>Perfect <br>infinitive</span><p>'."\n";

  $n = return_verb_form ("ACT", "PER", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#d8e0f0><span class=tensehead>Perfect <br>participles</span><p>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PER", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#e0c0f0><span class=tensehead>Pluperfect <br>indicative</span><p>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("ACT", "PLU", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

}

if (($principal_parts[0] != "εἶμι") and ($principal_parts[0] != "φημί")) {


echo '<tr><td colspan=6 bgcolor=#000070 class=voicetitle>MIDDLE VOICE</td>'."\n";


if (($principal_parts[0] != "εἰμί") and ($principal_parts[0] != "οἶδα")) {
echo '<tr><td valign=top bgcolor=#f0d8c8><span class=tensehead>Present <br>indicative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "PRES", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#f0e0d4><span class=tensehead>Present <br>subjunctive</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "PRES", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e8e0><span class=tensehead>Present <br>optative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "PRES", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#f0e0d4><span class=tensehead>Present <br>infinitive</span><p class=blue>'."\n";

  $n = return_verb_form ("MID", "PRES", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#f0e8e0><span class=tensehead>Present <br>participles</span><p class=blue>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "PRES", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e0d4><span class=tensehead>Present <br>imperative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "PRES", "IMP", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}



if (($principal_parts[2] != "-") and ($principal_parts[2] != "ἦλθον")) {

echo '<tr><td valign=top bgcolor=#e8e0c8><span class=tensehead>Aorist <br>indicative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "AOR", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Aorist <br>subjunctive</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "AOR", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead>Aorist <br>optative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "AOR", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Aorist <br> infinitive</span><p class=blue>'."\n";

  $n = return_verb_form ("MID", "AOR", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead>Aorist <br> participles</span><p class=blue>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "AOR", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Aorist <br> imperative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "AOR", "IMP", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

}
}

if ($principal_parts[1] != "-") {

echo '<tr><td valign=top bgcolor=#d0e8d0><span class=tensehead>Future <br>indicative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "FUT", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#d8ecd8><p>'."\n";


echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Future <br>optative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "FUT", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#d8ecd8><span class=tensehead>Future <br>infinitive</span><p class=blue>'."\n";

  $n = return_verb_form ("MID", "FUT", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Future <br>participles</span><p class=blue>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "FUT", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

} else {

echo '<tr><td colspan=5><p>'."\n";

}


if (($principal_parts[0] != "εἰμί") and ($principal_parts[0] != "οἶδα")) {
echo '<td bgcolor=d8c8f0 valign=top><span class=tensehead>Imperfect <br>indicative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "IMP", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}
}

if ($principal_parts[4] != "-") {

echo '<tr><td valign=top bgcolor=#c8e0e8><span class=tensehead>Perfect <br>indicative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "PER", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#d0e4ec><p>'."\n";


echo '<td valign=top bgcolor=#d8e0f0><p>'."\n";


echo '<td valign=top bgcolor=#d0e4ec><span class=tensehead>Perfect <br>infinitive</span><p class=blue>'."\n";

  $n = return_verb_form ("MID", "PER", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#d8e0f0><span class=tensehead>Perfect <br>participles</span><p class=blue>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "PER", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#e0c0f0><span class=tensehead>Pluperfect <br>indicative</span><p class=blue>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("MID", "PLU", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

}


if (((substr($principal_parts[0], -6) != "μαι") or ($principal_parts[5] != "-")) and ($principal_parts[0] != "εἰμί") and ($principal_parts[0] != "οἶδα")) {
echo '<tr><td colspan=6 bgcolor=#700000 class=voicetitle>PASSIVE VOICE</td>'."\n";

}

if ((substr($principal_parts[0], -6) != "μαι") and ($principal_parts[0] != "εἰμί") and ($principal_parts[0] != "οἶδα")) {
echo '<tr><td valign=top bgcolor=#f0d8c8><span class=tensehead>Present <br>indicative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PRES", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}



echo '<td valign=top bgcolor=#f0e0d4><span class=tensehead>Present <br>subjunctive</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PRES", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e8e0><span class=tensehead>Present <br>optative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PRES", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#f0e0d4><span class=tensehead>Present <br>infinitive</span><p class=red>'."\n";

  $n = return_verb_form ("PASS", "PRES", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#f0e8e0><span class=tensehead>Present <br>participles</span><p class=red>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PRES", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e0d4><span class=tensehead>Present <br>imperative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PRES", "IMP", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

}


if ($principal_parts[5] != "-") {

echo '<tr><td valign=top bgcolor=#e8e0c8><span class=tensehead>Aorist <br>indicative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "AOR", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}



echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Aorist <br>subjunctive</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "AOR", "SUB", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead>Aorist <br>optative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "AOR", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Aorist <br>infinitive</span><p class=red>'."\n";

  $n = return_verb_form ("PASS", "AOR", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#f0e8d8><span class=tensehead>Aorist <br>participles</span><p class=red>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "AOR", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

echo '<td valign=top bgcolor=#ece4d0><span class=tensehead>Aorist <br>imperative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "AOR", "IMP", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


}


if ($principal_parts[5] != "-") {

echo '<tr><td valign=top bgcolor=#d0e8d0><span class=tensehead>Future <br>indicative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "FUT", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#d8ecd8><p>'."\n";


echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Future <br>optative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "FUT", "OPT", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#d8ecd8><span class=tensehead>Future <br>infinitive</span><p class=red>'."\n";

  $n = return_verb_form ("PASS", "FUT", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#e0f0e0><span class=tensehead>Future <br>participles</span><p class=red>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "FUT", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

} else {

echo '<tr><td colspan=5><p>'."\n";

}

if ((substr($principal_parts[0], -6) != "μαι") and ($principal_parts[0] != "εἰμί") and ($principal_parts[0] != "οἶδα")) {

echo '<td bgcolor=d8c8f0 valign=top><span class=tensehead>Imperfect <br>indicative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "IMP", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}

}


if ((substr($principal_parts[0], -6) != "μαι") and ($principal_parts[4] != "-")) {

echo '<tr><td valign=top bgcolor=#c8e0e8><span class=tensehead>Perfect <br>indicative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PER", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#d0e4ec><p>'."\n";


echo '<td valign=top bgcolor=#d8e0f0><p>'."\n";


echo '<td valign=top bgcolor=#d0e4ec><span class=tensehead>Perfect <br>infinitive</span><p class=red>'."\n";

  $n = return_verb_form ("PASS", "PER", "INF", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";


echo '<td valign=top bgcolor=#d8e0f0><span class=tensehead>Perfect <br>participles</span><p class=red>'."\n";

for ($i = 0; $i < 3; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PER", "PART", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


echo '<td valign=top bgcolor=#e0c0f0><span class=tensehead>Pluperfect <br>indicative</span><p class=red>'."\n";

for ($i = 0; $i < 6; $i++) {
  $j = array(0, $i, 0);
  $n = return_verb_form ("PASS", "PLU", "IND", $j, $principal_parts);
  if ($n == "not a valid form") { $n = " "; }
  echo ''.$n.'<br>'."\n";
}


}

}



?>

</table>

</body>


<?PHP } ?>

</html>

