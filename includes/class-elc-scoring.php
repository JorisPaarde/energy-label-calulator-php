<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * PHP port of the scoring logic from src/utils/energyLabelCalculator.js
 * This aims for parity with the algorithm structure, not exact 1:1 mapping.
 */
class ELC_Scoring {
    public static function compute( array $form ) : array {
        // Normalize inputs
        $get = function($k, $default = null) use ($form) { return isset($form[$k]) ? $form[$k] : $default; };

        // Base mappings
        $year_map = [
            'Voor 1945' => 30, '1945-1964' => 40, '1965-1974' => 60, '1975-1987' => 80,
            '1988-1999' => 120, '2000-2005' => 180, '2006-2012' => 240, '2013-2020' => 300, '2021 en later' => 350
        ];
        $house_type_map = [ 'Vrijstaand'=>80, 'Twee-onder-een-kap'=>60, 'Hoekwoning'=>50, 'Tussenwoning'=>40, 'Appartement'=>30 ];
        $apartment_type_map = [ 'Portiek'=>10, 'Galerij'=>15, 'Maisonnette'=>20, 'Benedenwoning'=>25, 'Bovenwoning'=>25 ];

        $size_ranges = [
            [ 'min'=>0,   'max'=>50,  'value'=>0.6 ],
            [ 'min'=>50,  'max'=>100, 'value'=>0.8 ],
            [ 'min'=>100, 'max'=>150, 'value'=>1.0 ],
            [ 'min'=>150, 'max'=>200, 'value'=>1.1 ],
            [ 'min'=>200, 'max'=>300, 'value'=>1.15 ],
            [ 'min'=>300, 'max'=>null,'value'=>1.2 ],
        ];

        $insulation_questions = [
            'Dakisolatie' => [ 'Geen'=>0, 'Matig'=>40, 'Goed'=>80, 'Zeer goed'=>110 ],
            'Muur/Gevel isolatie' => [ 'Geen'=>0, 'Spouw'=>50, 'Gevel'=>100 ],
            'Vloerisolatie' => [ 'Geen'=>0, 'Matig'=>30, 'Goed'=>60 ],
            'Overig isolatie' => [ 'Geen'=>0, 'Aanwezig'=>20 ],
        ];

        $installation_questions = [
            'Verwarming' => [ 'CV-ketel'=>60, 'Hybride warmtepomp'=>110, 'Warmtepomp'=>160 ],
            'Ventilatie' => [ 'Natuurlijk'=>10, 'Mechanisch'=>20, 'Gebalanceerde ventilatie'=>40, 'Gebalanceerde ventilatie met WTW'=>60 ],
        ];

        $renewable_questions = [
            'Zonnepanelen' => [ 'Nee'=>0, 'Ja'=>120 ],
            'Warm water'   => [ 'CV-ketel'=>0, 'Elektrisch'=>20, 'Zonneboiler'=>60 ],
        ];

        $get_val = function($map, $key) { return isset($map[$key]) ? (int)$map[$key] : 0; };

        // Base score
        $base = 0;
        $base += $get_val($year_map, $get('building_year')) * 0.7;
        $base += $get_val($house_type_map, $get('house_type'));
        if ($get('house_type') === 'Appartement') {
            $base += $get_val($apartment_type_map, $get('apartment_type'));
        }
        // Size factor
        $size = (int)$get('size_m2', 90);
        $factor = 1.0; foreach ($size_ranges as $r) { if (($r['min']===null || $size >= $r['min']) && ($r['max']===null || $size < $r['max'])) { $factor = $r['value']; break; } }
        $base = $base * $factor * 0.8; // overall reduction

        // Insulation score (weighted)
        $ins_roof = $get_val($insulation_questions['Dakisolatie'], $get('ins_roof'));
        $ins_wall = $get_val($insulation_questions['Muur/Gevel isolatie'], $get('ins_wall'));
        $ins_floor= $get_val($insulation_questions['Vloerisolatie'], $get('ins_floor'));
        $ins_other= $get_val($insulation_questions['Overig isolatie'], $get('ins_other'));

        $insulation = ($ins_roof * 0.4) + ($ins_wall * 0.4) + ($ins_floor * 0.2) + $ins_other;
        // year factor
        $year_factor = 1.0 + ( $get_val($year_map, $get('building_year')) / 350 ) * 0.1; // light dependence
        $insulation *= $year_factor * 1.8;

        // Installation
        $heating = $get_val($installation_questions['Verwarming'], $get('heating'));
        $vent    = $get_val($installation_questions['Ventilatie'], $get('ventilation'));
        $ins_quality = $insulation / 200.0;
        $ins_factor  = 0.5 + $ins_quality; // 0.5 - 1.5
        $installation = $heating + $vent;
        if ($get('heating')==='Warmtepomp' && $get('ventilation')==='Gebalanceerde ventilatie met WTW') {
            $installation *= 1.4 * $ins_factor;
        } elseif ($get('heating')==='Warmtepomp' && $get('ventilation')==='Gebalanceerde ventilatie') {
            $installation *= 1.25 * $ins_factor;
        } elseif ($get('heating')==='Hybride warmtepomp') {
            $installation *= 1.15 * $ins_factor;
        } else {
            $installation *= 1.0 * $ins_factor;
        }
        $installation *= 1.6;

        // Renewable
        $renewable = $get_val($renewable_questions['Zonnepanelen'], $get('solar_panels'));
        $ww = $get('hot_water');
        if ($ww === 'Zonneboiler') {
            $bonus = 30; if (in_array($get('heating'), ['Warmtepomp','Hybride warmtepomp'], true)) $bonus = (int)round($bonus*1.2);
            $renewable += $bonus;
        }
        $renewable *= 1.2;

        $total = (int) round( $base + $insulation + $installation + $renewable );
        // Label thresholds (parity with JS)
        $label = 'G';
        if ($total >= 1400) $label='A++++';
        elseif ($total >= 1200) $label='A+++';
        elseif ($total >= 1000) $label='A++';
        elseif ($total >= 800)  $label='A+';
        elseif ($total >= 600)  $label='A';
        elseif ($total >= 500)  $label='B';
        elseif ($total >= 400)  $label='C';
        elseif ($total >= 300)  $label='D';
        elseif ($total >= 200)  $label='E';
        elseif ($total >= 100)  $label='F';

        return [ 'label'=>$label, 'score'=>$total ];
    }
}

<?php
if (!defined('ABSPATH')) { exit; }

/*
 * PHP port of src/utils/energyLabelCalculator.js (simplified but faithful)
 */
class ELC_Scoring {
  public static function calculate(array $responses): array {
    $details = [];

    $getAnswerValue = function(array $questionMap, $answer) {
      if (!isset($questionMap[$answer])) return 0;
      return is_numeric($questionMap[$answer]) ? floatval($questionMap[$answer]) : 0;
    };

    // Maps approximated from JS logic; tune as needed
    $yearScores = [
      'Voor 1945' => -80, '1945-1964' => -60, '1965-1974' => -40,
      '1975-1989' => -20, '1990-2005' => 0, '2006-2012' => 80,
      '2013-2021' => 140, '2022 of later' => 220
    ];
    $houseTypeScores = [
      'Vrijstaande woning' => 40, 'Hoekwoning' => 25, 'Tussenwoning' => 20,
      '2-onder-1-kap' => 35, 'Appartement' => 10
    ];
    $apartmentTypeScores = [
      'Portiekwoning' => -10, 'Galerijflat' => 0, 'Maisonnette' => 10, 'Penthouse' => 20
    ];
    $sizeRanges = [
      ['max'=>50,  'value'=>0.8],
      ['max'=>100, 'value'=>1.0],
      ['max'=>150, 'value'=>1.1],
      ['max'=>200, 'value'=>1.2],
      ['max'=>300, 'value'=>1.25],
      ['max'=>null,'value'=>1.3]
    ];
    $insulationFactorsByYear = [
      'Voor 1945'=>0.6,'1945-1964'=>0.7,'1965-1974'=>0.8,
      '1975-1989'=>0.9,'1990-2005'=>1.0,'2006-2012'=>1.1,'2013-2021'=>1.2,'2022 of later'=>1.3
    ];
    $insulationScores = [
      'Dakisolatie - Geen' => -40, 'Dakisolatie - Matig' => 0, 'Dakisolatie - Goed' => 50,
      'Muurisolatie - Geen' => -40,'Muurisolatie - Matig'=>0,'Muurisolatie - Goed'=>60,
      'Vloerisolatie - Geen' => -25,'Vloerisolatie - Matig'=>0,'Vloerisolatie - Goed'=>40,
    ];
    $installationScores = [
      'Verwarming - CV-ketel' => 0,
      'Verwarming - Hybride warmtepomp' => 90,
      'Verwarming - Warmtepomp' => 160,
      'Ventilatie - Natuurlijk' => 0,
      'Ventilatie - Mechanisch' => 20,
      'Ventilatie - Gebalanceerde ventilatie' => 40,
      'Ventilatie - Gebalanceerde ventilatie met WTW' => 60,
    ];
    $renewableScores = [
      'Zonnepanelen - Nee' => 0,
      'Zonnepanelen - Ja' => 120,
      'Warmwater - CV-ketel' => 0,
      'Warmwater - Zonneboiler' => 60,
      'Warmwater - (Hybride) Warmtepompboiler' => 80,
    ];

    $getResp = function($key) use ($responses) {
      return isset($responses[$key]) ? $responses[$key] : null;
    };

    // Base score
    $year = $getResp('year');
    $houseType = $getResp('house_type');
    $apartmentType = $getResp('apartment_type');
    $size = floatval($getResp('size_m2'));

    $baseScore = 0;
    $baseScore += $getAnswerValue($yearScores, $year) * 0.7; // reduced impact
    $baseScore += $getAnswerValue($houseTypeScores, $houseType);
    if ($houseType === 'Appartement' && !empty($apartmentType)) {
      $baseScore += $getAnswerValue($apartmentTypeScores, $apartmentType);
    }
    // size factor
    $sizeFactor = 1.0;
    foreach ($sizeRanges as $r) {
      if ($r['max'] === null || $size < $r['max']) { $sizeFactor = $r['value']; break; }
    }
    $baseScore *= $sizeFactor * 0.8; // overall moderation
    $details[] = 'Basisscore: ' . round($baseScore);

    // Insulation
    $insulationYearFactor = isset($insulationFactorsByYear[$year]) ? $insulationFactorsByYear[$year] : 1.0;
    $roof = $getAnswerValue($insulationScores, $getResp('roof_insulation'));
    $wall = $getAnswerValue($insulationScores, $getResp('wall_insulation'));
    $floor= $getAnswerValue($insulationScores, $getResp('floor_insulation'));
    $insulationScore = ($roof*0.4 + $wall*0.4 + $floor*0.2) * $insulationYearFactor * 1.8;
    $details[] = 'Isolatie: ' . round($insulationScore);

    // Installation
    $heating = $getResp('heating');
    $vent = $getResp('ventilation');
    $installationScore = 0;
    $installationScore += $getAnswerValue($installationScores, 'Verwarming - ' . $heating);
    $installationScore += $getAnswerValue($installationScores, 'Ventilatie - ' . $vent);
    if ($heating === 'Warmtepomp' && $vent === 'Gebalanceerde ventilatie met WTW') {
      $installationScore *= 1.4 * min(1.5, max(0.5, $insulationScore/200));
    } elseif ($heating === 'Warmtepomp' && $vent === 'Gebalanceerde ventilatie') {
      $installationScore *= 1.25 * min(1.5, max(0.5, $insulationScore/200));
    } elseif ($heating === 'Hybride warmtepomp') {
      $installationScore *= 1.15 * min(1.5, max(0.5, $insulationScore/200));
    }
    $installationScore *= 1.6;
    $details[] = 'Installatie: ' . round($installationScore);

    // Renewable
    $pv = $getResp('solar_panels');
    $water = $getResp('water_heating');
    $renewableScore = 0;
    $renewableScore += $getAnswerValue($renewableScores, 'Zonnepanelen - ' . ($pv === 'Ja' ? 'Ja' : 'Nee'));
    if ($water === 'Zonneboiler') {
      $renewableScore += 30; // bonus
      if ($heating === 'Warmtepomp' || $heating === 'Hybride warmtepomp') {
        $renewableScore += 6; // synergy
      }
    } elseif ($water === '(Hybride) Warmtepompboiler') {
      $renewableScore += 60;
    }
    $renewableScore *= 1.2;
    $details[] = 'Duurzame energie: ' . round($renewableScore);

    $total = round($baseScore + $insulationScore + $installationScore + $renewableScore);
    // Thresholds (mirroring JS)
    $label = 'G';
    if ($total >= 1400) $label = 'A++++';
    elseif ($total >= 1200) $label = 'A+++';
    elseif ($total >= 1000) $label = 'A++';
    elseif ($total >= 800)  $label = 'A+';
    elseif ($total >= 600)  $label = 'A';
    elseif ($total >= 500)  $label = 'B';
    elseif ($total >= 400)  $label = 'C';
    elseif ($total >= 300)  $label = 'D';
    elseif ($total >= 200)  $label = 'E';
    elseif ($total >= 100)  $label = 'F';

    return [
      'label' => $label,
      'score' => $total,
      'details' => implode("\n", $details),
    ];
  }
}


