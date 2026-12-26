<?php

declare(strict_types=1);

// CLASS BoschHeatpump
class BoschHeatpump extends IPSModuleStrict
{
    // =========================================================================
    // Boiler Entitaeten: Ident => [Name, Typ, Profil, Schreibbar, EMS-Key, Kategorie]
    // =========================================================================
    const BOILER_ENTITIES = [
        'B_HeizenAbschalten'        => ['Heizen abschalten',                   VARIABLETYPE_BOOLEAN, '~Switch',           true,  'heatingoff',          'Status'],
        'B_HeizenAktiv'             => ['Heizen aktiv',                         VARIABLETYPE_BOOLEAN, '~Switch',           false, 'heatingactive',       'Status'],
        'B_WarmwasserAktiv'         => ['Warmwasser aktiv',                     VARIABLETYPE_BOOLEAN, '~Switch',           false, 'tapwateractive',      'Status'],
        'B_HeizbetriebAktiviert'    => ['Heizbetrieb aktiviert',               VARIABLETYPE_BOOLEAN, '~Switch',           true,  'heatingactivated',    'Status'],
        'B_Notbetrieb'              => ['Notbetrieb',                           VARIABLETYPE_BOOLEAN, '~Switch',           true,  'emergencyops|emergencyop',         'Status'],
        'B_LetzterFehler'           => ['Letzter Fehler',                        VARIABLETYPE_STRING,  '',                 false, 'lastcode',            'Status'],
        'B_Heizungspumpe'           => ['Pumpe PC0 WP-Kreis',                        VARIABLETYPE_BOOLEAN, '~Switch',           false, 'heatingpump',         'Status'],
        'B_PumpePC1'                => ['Pumpe PC1 Heizkreis',                  VARIABLETYPE_BOOLEAN, '~Switch',           false, 'pc1on',               'Status'],
        'B_KompressorAktiv'         => ['WP Kompressor aktiv',                  VARIABLETYPE_BOOLEAN, '~Switch',           false, 'hpcompon',            'Status'],
        'B_KompressorAktivitaet'    => ['Kompressoraktivität',                 VARIABLETYPE_STRING,  '',                  false, 'hpactivity',          'Status'],
        'B_VierWegeVentil'          => ['4-Wege-Ventil VR4',                   VARIABLETYPE_BOOLEAN,  '~Switch',                  false, 'hp4way|hpvr4',               'Status'],
        'B_Zusatzheizerstatus'      => ['Zusatzheizerstatus',                   VARIABLETYPE_STRING,  '',                  false, 'auxheaterstatus|auxstatus',           'Status'],
        'B_Zusatzheizer'            => ['Zusatzheizer',                         VARIABLETYPE_BOOLEAN, '~Switch',           false, 'auxheater',           'Status'],
        'B_MischventilZusatz'       => ['Mischventil Zusatzheizer',             VARIABLETYPE_INTEGER, 'BHP.Percent',                  false, 'auxheatmix|auxmixervalve',       'Status'],
        'B_ModulationHeizpumpe'     => ['Modulation Pumpe PC0',             VARIABLETYPE_INTEGER, 'BHP.Percent',       false, 'heatingpumpmod|pumpmod',             'Status'],
        'B_Aussentemperatur'        => ['Außentemperatur',                     VARIABLETYPE_FLOAT,   '~Temperature',      false, 'outdoortemp',         'Temperaturen'],
        'B_VorlaufAktuell'          => ['Vorlauf Heizkreis T0',           VARIABLETYPE_FLOAT,   '~Temperature',      false, 'curflowtemp',         'Temperaturen'],
        'B_Ruecklauftemperatur'     => ['Rücklauf WP-Kreis TC0',                  VARIABLETYPE_FLOAT,   '~Temperature',      false, 'rettemp',             'Temperaturen'],
        'B_HydrWeiche'              => ['Hydr Weiche',                          VARIABLETYPE_FLOAT,   '~Temperature',      false, 'switchtemp|mixertemp',           'Temperaturen'],
        'B_VorlaufGewaehlt'         => ['Gewählte Vorlauftemperatur',          VARIABLETYPE_FLOAT,   '~Temperature',      true,  'selflowtemp',         'Temperaturen'],
        'B_Heiztemperatur'          => ['Heiztemperatur Sollwert',              VARIABLETYPE_FLOAT,   '~Temperature',      true,  'heatingtemp|heattemp',            'Temperaturen'],
        'B_Notfalltemperatur'       => ['Notfalltemperatur',                    VARIABLETYPE_FLOAT,   '~Temperature',      true,  'emergencytemp',       'Temperaturen'],
        'B_Systemdruck'             => ['Systemdruck',                          VARIABLETYPE_FLOAT,   'BHP.Bar',           false, 'syspress|syspressure',         'Temperaturen'],
        'B_TC0'                     => ['Wärmeträger Rücklauf TC0',            VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptc0|tc0',                 'Kaeltekreis'],
        'B_TC1'                     => ['Wärmeträger Vorlauf TC1',              VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptc1|tc1',                 'Kaeltekreis'],
        'B_TC3'                     => ['Wärmeträgerausgang TC3',            VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptc3|tc3',                 'Kaeltekreis'],
        'B_TR1'                     => ['Kompressortemperatur TR1',             VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptr1|tr1',                 'Kaeltekreis'],
        'B_TR3'                     => ['Kältemittel flüssig TR3',            VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptr3|tr3',                 'Kaeltekreis'],
        'B_TR4'                     => ['Verdampfereingang TR4',                VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptr4|tr4',                 'Kaeltekreis'],
        'B_TR5'                     => ['Kompressoreingang TR5',                VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptr5|tr5',                 'Kaeltekreis'],
        'B_TR6'                     => ['Kompressorausgang TR6',                VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptr6|tr6',                 'Kaeltekreis'],
        'B_TR7'                     => ['Kältemittel gasförmig TR7',           VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptr7|tr7',                 'Kaeltekreis'],
        'B_TL2'                     => ['Außenlufteintritt TL2',               VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hptl2|tl2',                 'Kaeltekreis'],
        'B_PL1'                     => ['Niederdrucktemperatur PL1',            VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hppl1|pl1',                 'Kaeltekreis'],
        'B_PH1'                     => ['Hochdrucktemperatur PH1',              VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hpph1|ph1',                 'Kaeltekreis'],
        'B_TA4'                     => ['Kondensatwanne TA4',                 VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hpta4|ta4',                 'Kaeltekreis'],
        'B_TW1'                     => ['WW Speicher TW1',                       VARIABLETYPE_FLOAT,   '~Temperature',     false, 'hptw1',               'Kaeltekreis'],
        'B_ExpVentilVR0'            => ['Expansionsventil VR0',                  VARIABLETYPE_INTEGER, 'BHP.Percent',      false, 'recvalve',            'Kaeltekreis'],
        'B_ExpVentilVR1'            => ['Expansionsventil VR1',                  VARIABLETYPE_INTEGER, 'BHP.Percent',      false, 'expvalve',            'Kaeltekreis'],
        'B_Kompressordrehzahl'      => ['Kompressordrehzahl',                   VARIABLETYPE_INTEGER, 'BHP.Percent',           false, 'hpcompspd',           'Kompressor'],
        'B_KompressorZieldrehzahl'  => ['Kompressor Zieldrehzahl',               VARIABLETYPE_INTEGER, 'BHP.Percent',      false, 'hptargetspd',         'Kompressor'],
        'B_Luefterdrehzahl'         => ['Lüfterdrehzahl',                       VARIABLETYPE_INTEGER, 'BHP.Percent',      false, 'fanspd',              'Kompressor'],
        'B_Kompressorleistung'      => ['Wärmeleistung Kompressor',                   VARIABLETYPE_FLOAT,   'BHP.kW',            false, 'hppower',             'Kompressor'],
        'B_AktKompressorleistung'   => ['Elektrische Leistung Kompressor',               VARIABLETYPE_INTEGER, 'BHP.Watt',          false, 'hpcurrpower|hpcomppower',         'Kompressor'],
        'B_KompressorStarts'        => ['Gesamtkompressorstarts',               VARIABLETYPE_INTEGER, '',                  false, 'totalcompstarts|hpstarts', 'Kompressor'],
        'B_KompressorStartsHeute'   => ['Kompressorstarts heute',               VARIABLETYPE_INTEGER, '',                  false, '',                    'Kompressor'],
        'B_KompressorStartsWWHeute' => ['Kompressorstarts heute Warmwasser',    VARIABLETYPE_INTEGER, '',                  false, '',                    'Kompressor'],
        'B_AbtauHeute'              => ['Abtauvorgänge heute',                 VARIABLETYPE_INTEGER, '',                  false, '',                    'Kompressor'],
        'B_AbtauGestern'            => ['Abtauvorgänge gestern',               VARIABLETYPE_INTEGER, '',                  false, '',                    'Kompressor'],
        'B_AbtauGesamt'             => ['Abtauvorgänge gezählt',              VARIABLETYPE_INTEGER, '',                  false, '',                    'Kompressor'],
        'B_AbtauDauer'              => ['Dauer letzter Abtauvorgang',           VARIABLETYPE_INTEGER, 'BHP.Minutes',       false, '',                    'Kompressor'],
        'B_AbtauUeberschwingen'     => ['Überschwingen nach letztem Abtauen',   VARIABLETYPE_FLOAT,   'BHP.TempDiff',      false, '',                    'Kompressor'],
        'B_Zirkpumpendrehzahl'      => ['Drehzahl Heizungspumpe PC0',           VARIABLETYPE_INTEGER, 'BHP.Percent',       false, 'hpcircspd|circpumpspd',         'Kompressor'],
        'B_Pumpensolldruck'         => ['Pumpensolldruck',                      VARIABLETYPE_INTEGER, 'BHP.mbar',          true,  'hpsetdiffpress|pumpsetpressure',     'Kompressor'],
        'B_Schaltventil'            => ['Schaltventil',                         VARIABLETYPE_BOOLEAN, '~Switch',           false, 'hpswitchvalve|switchvalve',         'Kompressor'],
        'B_Durchfluss1'             => ['Durchfluss PC1',                       VARIABLETYPE_FLOAT,   'BHP.lh',            false, 'pc1flow|pc1flowrate',         'Kompressor'],
        'B_DurchflussPC0'           => ['Durchfluss PC0',                       VARIABLETYPE_FLOAT,   'BHP.lh',            false, 'pc0flow',             'Kompressor'],
        'B_DurchflussPC0Berechnet'  => ['Durchfluss PC0 berechnet',             VARIABLETYPE_FLOAT,   'BHP.lh',            false, '',                    'Kompressor'],
        'B_AnlageGesamtlaufzeit'    => ['Anlagengesamtlaufzeit',                VARIABLETYPE_FLOAT,   'BHP.Hours',         false, 'ubauptime',           'Betriebszeiten'],
        'B_WPGesamtbetriebszeit'    => ['Gesamtbetriebszeit WP',               VARIABLETYPE_FLOAT,   'BHP.Hours',         false, 'uptimetotal|hptotalcomptime',     'Betriebszeiten'],
        'B_BetriebszeitHeizen'      => ['Betriebszeit Heizen',                  VARIABLETYPE_FLOAT,   'BHP.Hours',         false, 'uptimecontrol|hpheattime',          'Betriebszeiten'],
        'B_BetriebszeitKompHeizen'  => ['Betriebszeit Kompressor Heizen',       VARIABLETYPE_FLOAT,   'BHP.Hours',         false, 'uptimecompheating|hpcompheattime',      'Betriebszeiten'],
        'B_BetriebszeitKompKuehlen' => ['Betriebszeit Kompressor Kühlen',      VARIABLETYPE_FLOAT,   'BHP.Hours',         false, 'uptimecompcooling|hpcompcooltime',      'Betriebszeiten'],
        'B_BetriebszeitKompWWK'     => ['WWK Betriebszeit Kompressor',          VARIABLETYPE_FLOAT,   'BHP.Hours',         false, 'dhw.uptimecomp|hpdhwtime',           'Betriebszeiten'],
        'B_HeizbetriebStarts'       => ['Heizungsregelungstarts',               VARIABLETYPE_INTEGER, '',                  false, 'heatingstarts|hpheatstarts',        'Betriebszeiten'],
        'B_KuehlbetriebStarts'      => ['Kühlregelungstarts',                  VARIABLETYPE_INTEGER, '',                  false, 'coolingstarts|hpcoolstarts',        'Betriebszeiten'],
        'B_WWKStartsWP'             => ['WWK Anzahl Starts WP',                 VARIABLETYPE_INTEGER, '',                  false, 'dhw.startshp|hpdhwstarts',         'Betriebszeiten'],
        'B_GesamtEnergie'           => ['Gesamtenergie Wärme',                 VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'nrgtotal',            'EnergieAbgabe'],
        'B_WWKEnergie'              => ['WWK Energie Wärme',                   VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'dhw.nrg|nrgww',               'EnergieAbgabe'],
        'B_HeizenEnergie'           => ['Energie Heizen',                       VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'nrgheat',             'EnergieAbgabe'],
        'B_KuehlenEnergie'          => ['Energie Kühlen',                      VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'nrgcool',             'EnergieAbgabe'],
        'B_GesamtVerbrauch'         => ['Gesamtverbrauch Strom',                VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'metertotal|nrgconstotal|nrgconsumtotal',      'EnergieVerbrauch'],
        'B_VerbrauchKompressor'     => ['Verbrauch Kompressor',                 VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'metercomp|nrgconscomptotal|nrgconsumcomp',       'EnergieVerbrauch'],
        'B_VerbrauchEHeizer'        => ['Verbrauch E-Heizstab',                VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'metereheatheat|auxelecheatnrgconsheating|nrgconsumeheat',      'EnergieVerbrauch'],
        'B_VerbrauchKompHeizen'     => ['Verbrauch Kompressor Heizen',          VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'meterheat|nrgconscompheating|nrgconsumheat',       'EnergieVerbrauch'],
        'B_VerbrauchKompKuehlen'    => ['Verbrauch Kompressor Kühlen',         VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'metercool|nrgconscompcooling|nrgconsumcool',       'EnergieVerbrauch'],
        'B_VerbrauchKompWWK'        => ['WWK Verbrauch Kompressor',             VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'dhw.meter|dhw.nrgconscomp|nrgconsumwwcomp',     'EnergieVerbrauch'],
        'B_VerbrauchEHeizerGesamt'  => ['Verbrauch E-Heizstab gesamt',         VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'metereheat|auxelecheatnrgconstotal|nrgconsumeheattotal', 'EnergieVerbrauch'],
        'B_VerbrauchEHeizerWWK'     => ['WWK Verbrauch E-Heizstab',            VARIABLETYPE_FLOAT,   'BHP.kWh',           false, 'dhw.metereheat|dhw.auxelecheatnrgcons|nrgconsumwweheat',    'EnergieVerbrauch'],
        'B_COP'                     => ['Arbeitszahl gesamt',                        VARIABLETYPE_FLOAT,   'BHP.COP',           false, '',                    'EnergieVerbrauch'],
        'B_COPAktuell'              => ['COP aktuell',                          VARIABLETYPE_FLOAT,   'BHP.COP',           false, '',                    'EnergieVerbrauch'],
        'B_COPStunde'               => ['Arbeitszahl letzte Stunde',            VARIABLETYPE_FLOAT,   'BHP.COP',           false, '',                    'EnergieVerbrauch'],
        'B_WWKInternTemp'           => ['WWK interne Temperatur',               VARIABLETYPE_FLOAT,   '~Temperature',      false, 'dhw.curtemp|wwcurtmp',            'Warmwasser'],
        'B_WWKExternTemp'           => ['WWK externe Temperatur TW1',           VARIABLETYPE_FLOAT,   '~Temperature',      false, 'dhw.curtemp2|wwcurtmp2',           'Warmwasser'],
        'B_WWKSolltemperatur'       => ['WWK Solltemperatur',                   VARIABLETYPE_FLOAT,   '~Temperature',      false, 'dhw.settemp|wwsettmp',            'Warmwasser'],
        'B_WWKGewaehltTemp'         => ['WWK gewählte Temperatur',             VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.seltemp|wwseltemp',           'Warmwasser'],
        'B_WWKUntereTemp'           => ['WWK untere Temperatur',                VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.seltemplow|wwseltemplower',      'Warmwasser'],
        'B_WWKECOPlusTemp'          => ['WWK ECO Plus Temperatur',              VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.tempecoplus|wwselecotemp',        'Warmwasser'],
        'B_WWKEinmalladungTemp'     => ['WWK Einmalladungstemperatur',          VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.seltempsingle|wwoncetmp',           'Warmwasser'],
        'B_WWKDesinfektionTemp'     => ['WWK Desinfektionstemperatur',          VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.disinfectiontemp|wwdisinfecttemp',     'Warmwasser'],
        'B_WWKDurchfluss'           => ['WWK aktueller Durchfluss',             VARIABLETYPE_FLOAT,   'BHP.lmin',          false, 'dhw.curflow|wwflow',              'Warmwasser'],
        'B_WWKAktiviert'            => ['WWK aktiviert',                        VARIABLETYPE_BOOLEAN, '~Switch',           true,  'dhw.activated|wwactivated',         'Warmwasser'],
        'B_WWKEinmalladung'         => ['WWK Einmalladung',                     VARIABLETYPE_BOOLEAN, '~Switch',           true,  'dhw.onetime|wwonetime',           'Warmwasser'],
        'B_WWKDesinfizieren'        => ['WWK Desinfizieren',                    VARIABLETYPE_BOOLEAN, '~Switch',           true,  'dhw.disinfecting|wwdisinfecting',      'Warmwasser'],
        'B_WWKLaden'                => ['WWK Laden',                            VARIABLETYPE_BOOLEAN, '~Switch',           false, 'dhw.charging|wwcharging',          'Warmwasser'],
        'B_WWKNachladen'            => ['WWK Nachladen',                        VARIABLETYPE_BOOLEAN, '~Switch',           false, 'dhw.recharging|wwrecharge',          'Warmwasser'],
        'B_WWKTempOK'               => ['WWK Temperatur ok',                    VARIABLETYPE_BOOLEAN, '~Switch',           false, 'dhw.tempok|wwtempok',            'Warmwasser'],
        'B_WWKDreiWegeAktiv'        => ['WWK 3-Wege-Ventil aktiv',              VARIABLETYPE_BOOLEAN, '~Switch',           false, 'dhw.3wayvalve|ww3wayvalve',         'Warmwasser'],
        'B_WWKAnzahlStarts'         => ['WWK Anzahl Starts',                    VARIABLETYPE_INTEGER, '',                  false, 'dhw.starts|wwstarts',            'Warmwasser'],
        'B_WWKAktiveZeit'           => ['WWK aktive Zeit',                      VARIABLETYPE_FLOAT,   'BHP.Hours',         false, 'dhw.workm|wwworkm',             'Warmwasser'],
        'B_WWKZirkPumpe'            => ['WWK Zirkulationspumpe',                VARIABLETYPE_BOOLEAN, '~Switch',           true,  'dhw.circpump|wwcircpump',          'Warmwasser'],
        'B_WWKZirkAktiv'            => ['WWK Zirkulation aktiv',                VARIABLETYPE_BOOLEAN, '~Switch',           true,  'dhw.circ|wwcirc',              'Warmwasser'],
        'B_WWKZirkModus'            => ['WWK Zirkulationspumpenmodus',          VARIABLETYPE_INTEGER, 'BHP.CircMode',      true,  'dhw.circmode|wwcircmode',          'Warmwasser'],
        'B_WWKWechselbetrieb'       => ['WWK Wechselbetrieb',                   VARIABLETYPE_BOOLEAN, '~Switch',           true,  'dhw.alternatingop|wwaltop',             'Warmwasser'],
        'B_WWKHeizVorWW'            => ['WWK Heizen vor WW',                   VARIABLETYPE_INTEGER, 'BHP.Minutes',       true,  'dhw.altopprioheat|wwaltopprioheat',     'Warmwasser'],
        'B_WWKVorHeizen'            => ['WWK vor Heizen',                       VARIABLETYPE_INTEGER, 'BHP.Minutes',       true,  'dhw.altopprio|wwaltoppriodhw',      'Warmwasser'],
        'B_WWKKomfortModus'         => ['WWK Komfort Modus',                    VARIABLETYPE_INTEGER, 'BHP.WWKComfort',    true,  'dhw.comfort1|wwcomfort',           'Warmwasser'],
        'B_WWKAubheizVorlauf'       => ['WWK Anhebung Vorlauftemperatur',       VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.flowtempoffset|wwflowtempboost',     'Warmwasser'],
        'B_WWKEcoPlusAus'           => ['WWK ECO Plus Ausschalttemp',           VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.ecoplusoff|wwecoofftemp',        'Warmwasser'],
        'B_WWKKomfortDiff'          => ['WWK Komfort Differenztemp',            VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'dhw.comfdiff|wwcomfortdiff',       'Warmwasser'],
        'B_WWKEcoDiff'              => ['WWK ECO Differenztemp',                VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'dhw.ecodiff|wwecodiff',           'Warmwasser'],
        'B_WWKEcoPlusDiff'          => ['WWK ECO Plus Differenztemp',           VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'dhw.ecoplusdiff|wwecoecodiff',        'Warmwasser'],
        'B_WWKKomfortStopp'         => ['WWK Komfort Stopptemp',                VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.comfstop|wwcomfortstoptemp',   'Warmwasser'],
        'B_WWKEcoStopp'             => ['WWK ECO Stopptemp',                    VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.ecostop|wwecostoptemp',       'Warmwasser'],
        'B_WWKEcoPlusStopp'         => ['WWK ECO Plus Stopptemp',               VARIABLETYPE_FLOAT,   '~Temperature',      true,  'dhw.ecoplusstop|wwecoecostoptemp',    'Warmwasser'],
        'B_WWKEinschaltDiff'        => ['WWK Einschalttemperaturdifferenz',VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'dhw.hyston|wwdeltap1',           'Warmwasser'],
        'B_WWKAusschaltDiff'        => ['WWK Ausschalttemperaturdifferenz',VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'dhw.hystoff|wwdeltap2',           'Warmwasser'],
        'B_WWKHeizstabLimit'        => ['WWK Heizstab Limit für WW',          VARIABLETYPE_INTEGER, 'BHP.HeatLimit4',   true,  'dhw.maxheat|wwmaxpower',          'Warmwasser'],
        'B_NurZusatzheizer'         => ['Nur Zusatzheizer',                     VARIABLETYPE_BOOLEAN, '~Switch',           true,  'auxheateronly',       'Zusatzheizer'],
        'B_ZusatzheiterDeaktiv'     => ['Zusatzheizer deaktivieren',            VARIABLETYPE_BOOLEAN, '~Switch',           true,  'auxheateroff',        'Zusatzheizer'],
        'B_ZusatzVerzoegert'        => ['Zusatzheizer verzögert',              VARIABLETYPE_INTEGER, 'BHP.Kmin',          true,  'auxheaterdelay|auxdelaytime',        'Zusatzheizer'],
        'B_ZusatzMaxGrenze'         => ['Zusatzheizer max Grenze',              VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'auxmaxlimit|auxlimit',            'Zusatzheizer'],
        'B_ZusatzGrenzeStart'       => ['Zusatzheizer Grenze Start',            VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'auxlimitstart',       'Zusatzheizer'],
        'B_ZusatzheizungsModus'     => ['Zusatzheizungsmodus',                  VARIABLETYPE_INTEGER, 'BHP.AuxMode',       true,  'auxheatrmode|auxmode',             'Zusatzheizer'],
        'B_QuelleZusatzheizer'      => ['Quelle Zusatzheizer',                   VARIABLETYPE_STRING,  '',                 false, 'auxheatersource',     'Zusatzheizer'],
        'B_HeizstabKompressor'      => ['Heizstab Limit mit Kompressor',        VARIABLETYPE_INTEGER, 'BHP.HeatLimit4',   true,  'maxheatcomp|heatlimitpower2',     'Zusatzheizer'],
        'B_HeizstabLeistung'        => ['Heizstab Limit Leistung',              VARIABLETYPE_INTEGER, 'BHP.HeatLimit3',   true,  'maxheatheat|heatlimitpower',      'Zusatzheizer'],
        'B_HeizstabParallel'        => ['Heizstab Parallelbetrieb',             VARIABLETYPE_FLOAT,   '~Temperature',      true,  'tempparmode|auxparallelmode',     'Zusatzheizer'],
        'B_ElHeizerStufe1'          => ['El Heizer Stufe 1',                    VARIABLETYPE_BOOLEAN, '~Switch',           true,  'elHeatStep1',         'Zusatzheizer'],
        'B_ElHeizerStufe2'          => ['El Heizer Stufe 2',                    VARIABLETYPE_BOOLEAN, '~Switch',           true,  'elHeatStep2',         'Zusatzheizer'],
        'B_ElHeizerStufe3'          => ['El Heizer Stufe 3',                    VARIABLETYPE_BOOLEAN, '~Switch',           true,  'elHeatStep3',         'Zusatzheizer'],
        'B_Silentmodus'             => ['Silentmodus',                          VARIABLETYPE_INTEGER, 'BHP.SilentMode',    true,  'silentmode',          'WPSteuerung'],
        'B_SilentMinAussen'         => ['Minimale Außentemp Silentmodus',     VARIABLETYPE_FLOAT,   '~Temperature',      true,  'mintempsilent|silentmodeminext',    'WPSteuerung'],
        'B_SilentStart'             => ['Silentmodus Start',                     VARIABLETYPE_INTEGER, 'BHP.Minutes',      true,  'silentfrom',          'WPSteuerung'],
        'B_SilentEnde'              => ['Silentmodus Ende',                      VARIABLETYPE_INTEGER, 'BHP.Minutes',      true,  'silentto',            'WPSteuerung'],
        'B_Leistungsverringerung'   => ['Leistungsverringerung Silentmodus',     VARIABLETYPE_INTEGER, 'BHP.Percent',      true,  'powerreduction',      'WPSteuerung'],
        'B_PVMaxKompressor'         => ['PV max Kompressorleistung',             VARIABLETYPE_FLOAT,   'BHP.kW',           true,  'pvmaxcomp',           'WPSteuerung'],
        'B_PrimaererWPModus'        => ['Primärer WP Modus',                  VARIABLETYPE_INTEGER, 'BHP.PrimaryMode',   true,  'hppumpmode|hpmode',              'WPSteuerung'],
        'B_KuehlenNurPV'            => ['Kühlen nur mit PV',                  VARIABLETYPE_BOOLEAN, '~Switch',           true,  'pvCooling',           'WPSteuerung'],
        'B_TempDiffHeizen'          => ['Tempdiff TC3 TC0 Heizen',             VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'tempdiffheat|hptcdiffheat',        'WPSteuerung'],
        'B_TempDiffKuehlen'         => ['Tempdiff TC3 TC0 Kühlen',            VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'tempdiffcool|hptcdiffcool',        'WPSteuerung'],
        'B_VentilKuehlen'           => ['Ventil Pumpe für Kühlen',           VARIABLETYPE_BOOLEAN, '~Switch',           true,  'vpcooling|coolvalve',           'WPSteuerung'],
        'B_Heizband'                => ['Heizband',                             VARIABLETYPE_BOOLEAN, '~Switch',           true,  'heatCable',           'WPSteuerung'],
        'B_VC0Ventil'               => ['VC0 Ventil',                           VARIABLETYPE_BOOLEAN, '~Switch',           true,  'vc0Valve',            'WPSteuerung'],
        'B_DreiWegeVentil'          => ['3 Wege Ventil',                        VARIABLETYPE_BOOLEAN, '~Switch',           true,  'hp3way|3wayvalve',           'WPSteuerung'],
        'B_ManuelleEnteisung'       => ['Manuelle Enteisung',                   VARIABLETYPE_BOOLEAN, '~Switch',           true,  'manDefrost',          'WPSteuerung'],
        'B_KesselpumpeCharakt'      => ['Charakteristik Kesselpumpe',           VARIABLETYPE_STRING,  '',                  true,  'pumpcharacter|pumpcharact',         'WPSteuerung'],
        'B_KondensatwanneHeizung'   => ['Heizung Kondensatwanne EA0',           VARIABLETYPE_BOOLEAN, '~Switch',           false, 'hpea0|heatdrainpan|condensdrainheater',  'WPSteuerung'],
        'B_StatusEingang1'          => ['Status Eingang 1',                     VARIABLETYPE_BOOLEAN, '~Switch',           false, 'hpin1|in1',                 'Eingaenge'],
        'B_EinstellungEingang1'     => ['Einstellung Eingang 1',                VARIABLETYPE_STRING,  '',                  true,  'hpin1opt|in1set',              'Eingaenge'],
        'B_StatusEingang2'          => ['Status Eingang 2',                     VARIABLETYPE_BOOLEAN, '~Switch',           false, 'hpin2|in2',                 'Eingaenge'],
        'B_EinstellungEingang2'     => ['Einstellung Eingang 2',                VARIABLETYPE_STRING,  '',                  true,  'hpin2opt|in2set',              'Eingaenge'],
        'B_StatusEingang3'          => ['Status Eingang 3',                     VARIABLETYPE_BOOLEAN, '~Switch',           false, 'hpin3|in3',                 'Eingaenge'],
        'B_EinstellungEingang3'     => ['Einstellung Eingang 3',                VARIABLETYPE_STRING,  '',                  true,  'hpin3opt|in3set',              'Eingaenge'],
        'B_StatusEingang4'          => ['Status Eingang 4',                     VARIABLETYPE_BOOLEAN, '~Switch',           false, 'hpin4|in4',                 'Eingaenge'],
        'B_EinstellungEingang4'     => ['Einstellung Eingang 4',                VARIABLETYPE_STRING,  '',                  true,  'hpin4opt|in4set',              'Eingaenge'],
    ];

    // =========================================================================
    // Thermostat Entitaeten
    // =========================================================================
    // =========================================================================
    // Berechnete Werte: externe Stromzaehler (X_) und Ersparnis (S_)
    // =========================================================================
    const CALC_ENTITIES = [
        'X_StromInnen'        => ['Strom Innenmodul (Zähler)',          VARIABLETYPE_FLOAT,   'BHP.kWh',     false, '', 'StromExtern'],
        'X_StromAussen'       => ['Strom Außenmodul (Zähler)',         VARIABLETYPE_FLOAT,   'BHP.kWh',     false, '', 'StromExtern'],
        'X_LeistungInnen'     => ['Leistung Innenmodul',                 VARIABLETYPE_INTEGER, 'BHP.Watt',    false, '', 'StromExtern'],
        'X_LeistungAussen'    => ['Leistung Außenmodul',                VARIABLETYPE_INTEGER, 'BHP.Watt',    false, '', 'StromExtern'],
        'X_COPExtern'         => ['Arbeitszahl (externer Zähler)',      VARIABLETYPE_FLOAT,   'BHP.COP',     false, '', 'StromExtern'],
        'X_COPJetztExtern'    => ['COP aktuell (externer Zähler)',      VARIABLETYPE_FLOAT,   'BHP.COP',     false, '', 'StromExtern'],
        'S_ErsparnisGesamt'   => ['Ersparnis gegenueber Oel gesamt',     VARIABLETYPE_FLOAT,   'BHP.Euro',    false, '', 'Ersparnis'],
        'S_ErsparnisJahr'     => ['Ersparnis gegenueber Oel dieses Jahr', VARIABLETYPE_FLOAT,  'BHP.Euro',    false, '', 'Ersparnis'],
        'S_ErsparnisHeute'    => ['Ersparnis gegenueber Oel heute',      VARIABLETYPE_FLOAT,   'BHP.Euro',    false, '', 'Ersparnis'],
        'S_KostenWP'          => ['Stromkosten Waermepumpe gesamt',      VARIABLETYPE_FLOAT,   'BHP.Euro',    false, '', 'Ersparnis'],
        'S_KostenOel'         => ['Kosten mit Oelheizung gesamt',        VARIABLETYPE_FLOAT,   'BHP.Euro',    false, '', 'Ersparnis'],
        'S_ErsparnisOptimierung' => ['Ersparnis durch Optimierungen',    VARIABLETYPE_FLOAT,   'BHP.Euro',    false, '', 'Ersparnis'],
        'S_OptimierungProzent'   => ['Heizstrom je Gradtag gegenueber vorher', VARIABLETYPE_FLOAT, 'BHP.ProzentF', false, '', 'Ersparnis'],
    ];

    const THERMOSTAT_ENTITIES = [
        'T_DatumZeit'               => ['Datum Zeit',                           VARIABLETYPE_STRING,  '',                  true,  'datetime',            'System'],
        'T_KorrekturInternTemp'     => ['Korrektur interne Temperatur',         VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'intoffset|inttempcal',          'System'],
        'T_Estrichtrocknung'        => ['Estrichtrocknung',                     VARIABLETYPE_STRING,  '',                  false, 'floordry|screeddrying',        'System'],
        'T_EstrichtrocknungTemp'    => ['Estrichtrocknungstemperatur',          VARIABLETYPE_FLOAT,   '~Temperature',      false, 'floordrytemp|screedtemp',          'System'],
        'T_Gebaeudetyp'             => ['Gebäudetyp',                          VARIABLETYPE_INTEGER, 'BHP.Gebaeudetyp',   true,  'building',            'System'],
        'T_MinAussentemperatur'     => ['Min Außentemperatur',                 VARIABLETYPE_FLOAT,   '~Temperature',      true,  'minexttemp',          'System'],
        'T_DaempfungAussen'         => ['Dämpfung Außentemperatur',           VARIABLETYPE_BOOLEAN, '~Switch',           true,  'damping',             'System'],
        'T_Solar'                   => ['Solar',                                VARIABLETYPE_BOOLEAN, '~Switch',           true,  'solar',               'System'],
        'T_Abwesend'                => ['Abwesend',                             VARIABLETYPE_BOOLEAN, '~Switch',           true,  'absent',              'System'],
        'T_GedaempfteAussen'        => ['Gedämpfte Außentemperatur',          VARIABLETYPE_FLOAT,   '~Temperature',      false, 'dampedoutdoortemp',   'System'],
        'T_KuehlenAb'               => ['Kühlbetrieb ab',           VARIABLETYPE_FLOAT,   '~Temperature',     true, 'coolstart',           'System'],
        'T_ZusatzheizerModus'       => ['Zusatzheizer Funktion',                    VARIABLETYPE_INTEGER,  'BHP.AusAnAuto',                 true, 'auxheatermode',       'System'],
        'T_Sofortstart'             => ['Sofortstart',                           VARIABLETYPE_FLOAT,   'BHP.TempDiff',     true,  'instantstart',        'System'],
        'T_EinVerzHeizen'           => ['Einschaltverzögerung Heizen',          VARIABLETYPE_INTEGER, 'BHP.HoursInt',     true,  'heatondelay',         'System'],
        'T_AusVerzHeizen'           => ['Ausschaltverzögerung Heizen',          VARIABLETYPE_INTEGER, 'BHP.HoursInt',     true,  'heatoffdelay',        'System'],
        'T_EinVerzKuehlen'          => ['Einschaltverzögerung Kühlen',         VARIABLETYPE_INTEGER, 'BHP.HoursInt',     true,  'coolondelay',         'System'],
        'T_AusVerzKuehlen'          => ['Ausschaltverzögerung Kühlen',         VARIABLETYPE_INTEGER, 'BHP.HoursInt',     true,  'cooloffdelay',        'System'],
        'T_WWAnhebungPV'            => ['WW Anhebung mit PV',                   VARIABLETYPE_BOOLEAN, '~Switch',           true,  'pvenabledhw|wwactivateheat',      'PVIntegration'],
        'T_AnhebungHeizenPV'        => ['Anhebung Heizen mit PV',               VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'pvraiseheat|heatpvraise',         'PVIntegration'],
        'T_AbsenkungKuehlenPV'      => ['Absenkung Kühlen mit PV',             VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'pvlowercool|coolpvlower',         'PVIntegration'],
        'T_HK1Betriebsart'          => ['HK1 Betriebsart',                      VARIABLETYPE_INTEGER, 'BHP.OperatingMode', true,  'hc1.mode|hc1mode',             'HK1Grundeinstellungen'],
        'T_HK1WPModus'              => ['HK1 WP Modus',                         VARIABLETYPE_INTEGER, 'BHP.HPMode',        true,  'hc1.hpmode|hc1hpmode',           'HK1Grundeinstellungen'],
        'T_HK1Modustyp'             => ['HK1 Modustyp',                         VARIABLETYPE_STRING,  '',                  false, 'hc1.modetype|hc1modetype',         'HK1Grundeinstellungen'],
        'T_HK1Steuermodus'          => ['HK1 Steuermodus',                      VARIABLETYPE_INTEGER, 'BHP.Steuermodus',   true,  'hc1.controlmode|hc1controlmode',      'HK1Grundeinstellungen'],
        'T_HK1Programm'             => ['HK1 Programm',                         VARIABLETYPE_INTEGER, 'BHP.Programm',      true,  'hc1.program|hc1prog',             'HK1Grundeinstellungen'],
        'T_HK1Heizungstyp'          => ['HK1 Heizungstyp',                      VARIABLETYPE_INTEGER, 'BHP.Heizungstyp',   true,  'hc1.heatingtype|hc1htype',            'HK1Grundeinstellungen'],
        'T_HK1Fernsteuerung'        => ['HK1 Fernsteuerung',                    VARIABLETYPE_STRING,  '',                  true,  'hc1.control|hc1remotecontrol',    'HK1Grundeinstellungen'],
        'T_HK1Urlaubsmodus'         => ['HK1 Urlaubsmodus',                     VARIABLETYPE_BOOLEAN, '~Switch',           false, 'hc1.vacationmode|hc1vacation',         'HK1Grundeinstellungen'],
        'T_HK1GewaehltRaumTemp'     => ['HK1 gewählte Raumtemperatur',         VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.seltemp|hc1seltemp',          'HK1Temperaturen'],
        'T_HK1EcoTemp'              => ['HK1 eco Temperatur',                   VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.ecotemp|hc1ecotemp',          'HK1Temperaturen'],
        'T_HK1ManuelleTemp'         => ['HK1 manuelle Temperatur',              VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.manualtemp|hc1manualtemp',       'HK1Temperaturen'],
        'T_HK1Komforttemperatur'    => ['HK1 Komforttemperatur',                VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.comforttemp|hc1comforttemp',      'HK1Temperaturen'],
        'T_HK1Sommertemperatur'     => ['HK1 Sommertemperatur',                 VARIABLETYPE_FLOAT,   '~Temperature',      true,  'summertemp|hc1.summertemp|hc1summertemp',       'HK1Temperaturen'],
        'T_HK1Auslegungstemperatur' => ['HK1 Auslegungstemperatur',             VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.designtemp|hc1designtemp',       'HK1Temperaturen'],
        'T_HK1Fusspunkt'            => ['HK1 Basis Vorlauftemperatur',                         VARIABLETYPE_FLOAT,   '~Temperature',     true,  'hc1.baseflowtemp',    'HK1Temperaturen'],
        'T_HK1Temperaturanhebung'   => ['HK1 Temperaturanhebung',               VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'hc1.offsettemp|hc1tempadjust',       'HK1Temperaturen'],
        'T_HK1MinVorlauf'           => ['HK1 min Vorlauftemperatur',            VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.minflowtemp|hc1minflowtemp',      'HK1Temperaturen'],
        'T_HK1MaxVorlauf'           => ['HK1 max Vorlauftemperatur',            VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.maxflowtemp|hc1maxflowtemp',      'HK1Temperaturen'],
        'T_HK1BerechneteVorlauf'    => ['HK1 berechnete Vorlauftemperatur',     VARIABLETYPE_FLOAT,   '~Temperature',      false, 'hc1.targetflowtemp|hc1calcflowtemp',     'HK1Temperaturen'],
        'T_HK1TempSollAuto'         => ['HK1 Solltemperatur Automodus',         VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.tempautotemp|hc1tempauto',         'HK1Temperaturen'],
        'T_HK1Kuehltemperatur'      => ['HK1 Kühltemperatur',                  VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.cooltemp|hc1cooltemp',         'HK1Temperaturen'],
        'T_HK1WPMinVorlauf'         => ['HK1 WP minimale Vorlauftemperatur',    VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.hpminflowtemp|hc1hpminflowtemp',    'HK1Temperaturen'],
        'T_HK1Taupunktdiff'         => ['HK1 Taupunktdifferenz',                VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'hc1.dewoffset|hc1dewpoint',         'HK1Temperaturen'],
        'T_HK1Raumtempdiff'         => ['HK1 Raumtemperaturdifferenz',          VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'hc1.roomtempdiff|hc1roomtempdiff',     'HK1Temperaturen'],
        'T_HK1Solareinfluss'        => ['HK1 Solareinfluss',                    VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'hc1.solarinfl|hc1solarinfl',        'HK1Temperaturen'],
        'T_HK1AktSolareinfluss'     => ['HK1 akt Solareinfluss',               VARIABLETYPE_FLOAT,   'BHP.TempDiff',      false, 'hc1.currsolarinfl|hc1actualsolarinfl',  'HK1Temperaturen'],
        'T_HK1Raumeinfluss'         => ['HK1 Raumeinfluss',                     VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'hc1.roominfluence|hc1roominfluence',    'HK1Raumeinfluss'],
        'T_HK1Raumeinflussfaktor'   => ['HK1 Raumeinflussfaktor',               VARIABLETYPE_INTEGER, '',                  true,  'hc1.roominflfactor|hc1roominfluencefact','HK1Raumeinfluss'],
        'T_HK1AktRaumeinfluss'      => ['HK1 aktueller Raumeinfluss',           VARIABLETYPE_FLOAT,   'BHP.TempDiff',      false, 'hc1.curroominfl|hc1currroominfluence','HK1Raumeinfluss'],
        'T_HK1RaumtempRemote'       => ['HK1 Raumtemperatur Remote',            VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.remotetemp|hc1remoteroomtemp',   'HK1Raumeinfluss'],
        'T_HK1RaumfeuchteRemote'    => ['HK1 Raumfeuchte Remote',               VARIABLETYPE_INTEGER, 'BHP.Percent',       true,  'hc1.remotehum|hc1remotehumidity',   'HK1Raumeinfluss'],
        'T_HK1SommerEinstellung'    => ['WP Betriebsmodus',        VARIABLETYPE_INTEGER, 'BHP.SommerModus',   true,  'hpoperatingmode',       'HK1SommerWinter'],
        'T_HK1Sommerbetrieb'        => ['HK1 Sommerbetrieb',                    VARIABLETYPE_STRING,  '',                  false, 'hc1.summermode|hc1summer',           'HK1SommerWinter'],
        'T_HK1WPStatus'             => ['HK1 WP Betriebszustand',               VARIABLETYPE_STRING,  '',                  false, 'hc1.hpoperatingstate', 'HK1SommerWinter'],
        'T_HK1Absenkmodus'          => ['HK1 Absenkmodus',                      VARIABLETYPE_INTEGER, 'BHP.Absenkmodus',   true,  'hc1.reducemode|hc1nightmode',        'HK1SommerWinter'],
        'T_HK1DurchheizenUnter'     => ['HK1 Durchheizen unter',                VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.noreducetemp',      'HK1SommerWinter'],
        'T_HK1AbsenkmUnter'         => ['HK1 Absenkmodus unter',                VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.reducetemp|hc1nighttemp',        'HK1SommerWinter'],
        'T_HK1Absenkschwelle'       => ['HK1 Absenkschwelle',                   VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.redthreshold|hc1switchofftemp',    'HK1SommerWinter'],
        'T_HK1FrostschutzmModus'    => ['HK1 Frostschutzmodus',                 VARIABLETYPE_INTEGER, 'BHP.Frostmodus',    true,  'hc1.nofrostmode|hc1frostmode',        'HK1SommerWinter'],
        'T_HK1Frostschutztemp'      => ['HK1 Frostschutztemperatur',            VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.nofrosttemp|hc1frostprottemp',    'HK1SommerWinter'],
        'T_HK1SchnellAufheizen'     => ['HK1 schnelles Aufheizen',              VARIABLETYPE_INTEGER, 'BHP.Percent',       true,  'hc1.fastheatup|hc1fastheatup',       'HK1Optimierung'],
        'T_HK1KomfortpunktAnhebung' => ['HK1 Komfortpunkt Anhebung',            VARIABLETYPE_FLOAT,   'BHP.TempDiff',      true,  'hc1.comfoffset',      'HK1Optimierung'],
        'T_HK1KomfortpunktTemp'     => ['HK1 Komfortpunkt Temperatur',          VARIABLETYPE_FLOAT,   '~Temperature',      true,  'hc1.comftemp',        'HK1Optimierung'],
        'T_HK1Einschaltoptimierung' => ['HK1 Einschaltoptimierung',             VARIABLETYPE_BOOLEAN, '~Switch',           true,  'hc1.switchonoptimization|hc1switchonoptim',    'HK1Optimierung'],
        'T_HK1Boost'                => ['HK1 Boost',                            VARIABLETYPE_BOOLEAN, '~Switch',           true,  'hc1.boost|hc1boost',            'HK1Optimierung'],
        'T_HK1BoostDauer'           => ['HK1 Boost Dauer',                      VARIABLETYPE_INTEGER, 'BHP.HoursInt',      true,  'hc1.boosttime|hc1boosttime',        'HK1Optimierung'],
        'T_HK1SchaltprogrammModus'  => ['HK1 Schaltprogrammmodus',              VARIABLETYPE_INTEGER, 'BHP.SchaltModus',   true,  'hc1.switchprogmode|hc1switchprogmode',   'HK1Optimierung'],
        'T_HK1WPKuehlen'            => ['HK1 WP Kühlen',                       VARIABLETYPE_BOOLEAN, '~Switch',           true,  'hc1.hpcooling|hc1hpcooling',        'HK1Optimierung'],
        'T_HK1KuehlungAn'           => ['HK1 Kühlung an',                      VARIABLETYPE_BOOLEAN, '~Switch',           false, 'hc1.coolingon|hc1cooling',          'HK1Optimierung'],
        'T_WWKBetriebsart'          => ['WWK Betriebsart',                      VARIABLETYPE_INTEGER, 'BHP.DHWMode',       true,  'dhw.mode|wwmode',              'WWKThermostat'],
        'T_WWKModustyp'             => ['WWK Modustyp',                          VARIABLETYPE_STRING,  '',                 false, 'dhw.modetype',        'WWKThermostat'],
        'T_WWKZirkModus'            => ['WWK Zirkulationspumpenmodus',          VARIABLETYPE_INTEGER, 'BHP.CircModeTH',    true,  'dhw.circmode|wwcircmode',          'WWKThermostat'],
        'T_WWKLadedauer'            => ['WWK Ladedauer',                        VARIABLETYPE_INTEGER, 'BHP.Minutes',       true,  'dhw.chargeduration|wwtankcapacity',      'WWKThermostat'],
        'T_WWKLaden'                => ['WWK Laden',                            VARIABLETYPE_BOOLEAN, '~Switch',           true,  'dhw.charge|wwload',              'WWKThermostat'],
        'T_WWKExtra'                => ['WWK Extra',                            VARIABLETYPE_BOOLEAN, '~Switch',           false, 'dhw.extra|wwextra',             'WWKThermostat'],
        'T_WWKDesinfizieren'        => ['WWK Desinfizieren',                    VARIABLETYPE_BOOLEAN, '~Switch',           true,  'dhw.disinfecting|wwdisinfecting',      'WWKThermostat'],
        'T_WWKDesinfektionstag'     => ['WWK Desinfektionstag',                  VARIABLETYPE_INTEGER, 'BHP.Wochentag',     true,  'dhw.disinfectday|wwdisinfectday',      'WWKThermostat'],
        'T_WWKDesinfektionszeit'    => ['WWK Desinfektionszeit',                VARIABLETYPE_INTEGER, 'BHP.Minutes',       true,  'dhw.disinfecttime|wwdisinfecttime',     'WWKThermostat'],
        'T_WWKTaeglHeizen'          => ['WWK täglich Heizen',                  VARIABLETYPE_BOOLEAN, '~Switch',           true,  'dhw.dailyheating|wwdailyheating',      'WWKThermostat'],
        'T_WWKTaeglHeizzeit'        => ['WWK tägliche Heizzeit',              VARIABLETYPE_INTEGER, 'BHP.Minutes',       true,  'dhw.dailyheattime|wwdailyheatingtime',  'WWKThermostat'],
    ];

    // MQTT Datenfluss (IP-Symcon MQTT Server / Client)
    private const MQTT_TX = '{043EA491-0325-4ADD-8FC2-A30C8EEB4D3F}';
    private const REMOVED_IDENTS = [
        'B_Durchfluss0', 'T_EnergieKostenVerh', 'T_HK1WWVorrang',
        // Luft/Wasser-WP: Sole- und Brennerwerte immer 0, curburnpow doppelt zu hpcompspd
        'B_SoleIn', 'B_SoleAus', 'B_Solepumpendrehzahl', 'B_BrennerStarts', 'B_BrennerLaufzeit', 'B_HeizlaufzeitMin', 'B_AktuelleBrennerLeist', 'B_MaxBrennerLeistung', 'B_MaxKesselpumpe', 'B_MinKesselpumpe', 'B_Hauptpumpe', 'B_ModulationHauptpumpe',
    ];
    private const BILANZ_TAKT = 900;          // Sekunden: Energie- und Kostenbilanz (Viertelstunde, passt zu dynamischen Tarifen)
    private const ABGLEICH_TAKT = 600;        // Sekunden zwischen zwei Messungen der Raumtemperaturen
    private const ABGLEICH_EINSCHWINGEN = 6;  // Stunden nach einer Aenderung, die nicht mitgezaehlt werden
    private const ABGLEICH_MAX_ALTER = 3;     // Stunden: aeltere Fuehlerwerte gelten als ausgefallen
    private const ARCHIV_MODUL = '{43192F0B-135B-4CE7-A0A7-1475603F3060}';   // Archivsteuerung
    private const ARCHIV_TAGE_ABGLEICH = 14;  // Tage, die der Abgleich hoechstens zurueckschaut
    private const ARCHIV_TAGE_BILANZ = 730;   // Tage, die die Energie-Bilanz hoechstens nachfuellt
    private const MQTT_SERVER = '{C6D2AEB3-6E1F-4B2E-8E69-3A1A00246850}';

    // Name => [Typ, Icon, Suffix, Min, Max, Schritt, Nachkommastellen]
    private const PROFILES_NUMERIC = [
        'BHP.Bar'      => [VARIABLETYPE_FLOAT,   'Gauge',       ' bar',   0,   6,      0.1,  1],
        'BHP.kWh'      => [VARIABLETYPE_FLOAT,   'Electricity', ' kWh',   0,   999999, 0.1,  1],
        'BHP.kW'       => [VARIABLETYPE_FLOAT,   'Electricity', ' kW',    0,   20,     0.1,  2],
        'BHP.Watt'     => [VARIABLETYPE_INTEGER, 'Electricity', ' W',     0,   9000,   1,    0],
        'BHP.COP'      => [VARIABLETYPE_FLOAT,   'Graph',       '',       0,   10,     0.01, 2],
        'BHP.Hours'    => [VARIABLETYPE_FLOAT,   'Clock',       ' h',     0,   999999, 1,    0],
        'BHP.HoursInt' => [VARIABLETYPE_INTEGER, 'Clock',       ' h',     0,   48,     1,    0],
        'BHP.Minutes'  => [VARIABLETYPE_INTEGER, 'Clock',       ' min',   0,   3810,   1,    0],
        'BHP.Percent'  => [VARIABLETYPE_INTEGER, 'Intensity',   ' %',     0,   100,    1,    0],
        'BHP.RPM'      => [VARIABLETYPE_INTEGER, 'Gear',        ' rpm',   0,   9000,   1,    0],
        'BHP.mbar'     => [VARIABLETYPE_INTEGER, 'Gauge',       ' mbar',  0,   1000,   10,   0],
        'BHP.lh'       => [VARIABLETYPE_FLOAT,   'Drops',       ' l/h',   0,   5000,   1,    0],
        'BHP.lmin'     => [VARIABLETYPE_FLOAT,   'Drops',       ' l/min', 0,   100,    0.1,  1],
        'BHP.Kmin'     => [VARIABLETYPE_INTEGER, 'Clock',       ' Kmin',  0,   1000,   10,   0],
        'BHP.TempDiff' => [VARIABLETYPE_FLOAT,   'Temperature', ' K',     -20, 20,     0.5,  1],
        'BHP.Euro'     => [VARIABLETYPE_FLOAT,   'Euro',        ' €',     -99999, 99999, 0.01, 2],
        'BHP.ProzentF' => [VARIABLETYPE_FLOAT,   'Intensity',   ' %',     -100, 100,   0.1,  1],
    ];

    // Name => [[Wert, Text, Farbe], ...]
    private const PROFILES_ENUM = [
        'BHP.SilentMode'    => [[0, 'Aus', 0x888888], [1, 'Auto', 0x0066CC], [2, 'An', 0x00AA44]],
        'BHP.PrimaryMode'   => [[0, 'Auto', 0x0066CC], [1, 'Kontinuierlich', 0xFF6600]],
        // Werte = Index der EMS-ESP-Auswahlliste
        'BHP.HeatLimit4'    => [[0, '0 kW', 0x888888], [1, '3 kW', 0xFF8800], [2, '6 kW', 0xFF4400], [3, '9 kW', 0xFF0000]],
        'BHP.HeatLimit3'    => [[0, '3 kW', 0xFF8800], [1, '6 kW', 0xFF4400], [2, '9 kW', 0xFF0000]],
        'BHP.OperatingMode' => [[0, 'Aus', 0x888888], [1, 'Manuell', 0xFF6600], [2, 'Auto', 0x00AA44]],
        'BHP.HPMode'        => [[0, 'Heizen', 0xFF4400], [1, 'Kühlen', 0x0066CC], [2, 'Heizen & Kühlen', 0x9900CC]],
        'BHP.DHWMode'       => [[0, 'Aus', 0x888888], [1, 'Eco+', 0x00CC66], [2, 'Eco', 0x00AA44], [3, 'Komfort', 0xFF6600], [4, 'Auto', 0x0066CC]],
        'BHP.CircMode'      => [[0, 'Aus', 0x888888], [1, '1x3 min', 0xAACC00], [2, '2x3 min', 0x88CC00], [3, '3x3 min', 0x66BB00], [4, '4x3 min', 0x44AA00], [5, '5x3 min', 0x229900], [6, '6x3 min', 0x008800], [7, 'Kontinuierlich', 0xFF6600]],
        'BHP.CircModeTH'    => [[0, 'Aus', 0x888888], [1, 'An', 0x00AA44], [2, 'Nach Warmw.-Zeitprogramm', 0xFF6600], [3, 'Auto', 0x0066CC]],
        'BHP.AuxMode'       => [[0, 'Eco', 0x00AA44], [1, 'Komfort', 0xFF6600]],
        'BHP.WWKComfort'    => [[0, 'Gehobener Komfort', 0xFF6600], [1, 'Eco', 0x00AA44]],
        'BHP.Gebaeudetyp'   => [[0, 'Leicht', 0x66AAFF], [1, 'Mittel', 0xFFAA00], [2, 'Schwer', 0xFF4400]],
        'BHP.Heizungstyp'   => [[0, 'Aus', 0x888888], [1, 'Heizkörper', 0xFF6600], [2, 'Konvektor', 0xFFAA00], [3, 'Fußboden', 0x00AA44]],
        'BHP.SommerModus'   => [[0, 'Sommer', 0xFFDD00], [1, 'Auto', 0x0066CC], [2, 'Winter', 0x4488FF]],
        'BHP.Absenkmodus'   => [[0, 'Außen', 0x4488FF], [1, 'Raum', 0xFF6600], [2, 'Reduziert', 0x888888]],
        'BHP.Frostmodus'    => [[0, 'Aus', 0x888888], [1, 'Raum', 0xFF6600], [2, 'Außen', 0x4488FF], [3, 'Raum + Außen', 0x9900CC]],
        'BHP.AusAnAuto'     => [[0, 'Aus', 0x888888], [1, 'An', 0x00AA44], [2, 'Auto', 0x0066CC]],
        'BHP.Steuermodus'   => [[0, 'Wetter kompensiert', 0x0066CC], [1, 'Basispunkt Außentemp.', 0xFF6600], [2, 'n/a', 0x888888], [3, 'Raum', 0x00AA44], [4, 'Leistung', 0xFFAA00], [5, 'Konstant', 0xFF4400]],
        'BHP.Programm'      => [[0, 'Prog 1', 0x0066CC], [1, 'Prog 2', 0xFF6600]],
        'BHP.SchaltModus'   => [[0, 'Level', 0x0066CC], [1, 'Absolut', 0xFF6600]],
        'BHP.Wochentag'     => [[0, 'Mo', 0x0066CC], [1, 'Di', 0x0066CC], [2, 'Mi', 0x0066CC], [3, 'Do', 0x0066CC], [4, 'Fr', 0x0066CC], [5, 'Sa', 0xFF6600], [6, 'So', 0xFF4400], [7, 'Alle', 0x00AA44]],
    ];

    public function Create(): void
    {
        //Never delete this line!
        parent::Create();

        $this->RegisterPropertyString('TopicPrefix', 'ems-esp');
        $this->RegisterPropertyBoolean('EnableBoiler', true);
        $this->RegisterPropertyBoolean('EnableThermostat', true);
        $this->RegisterPropertyBoolean('EnableEnergy', true);
        $this->RegisterPropertyInteger('UpdateInterval', 0);
        $this->RegisterPropertyBoolean('Animations', true);
        $this->RegisterPropertyBoolean('UseArchive', true);
        $this->RegisterAttributeInteger('AbgleichNeustart', 0);
        $this->RegisterTimer('ArchivTimer', 0, 'BHP_ArchivEinlesen($_IPS[\'TARGET\']);');
        // Hydraulischer Abgleich: [{"Name":"…","Variable":12345,"Target":20.5}, …] – Target 0 = Raumsollwert der Heizung
        $this->RegisterPropertyString('Rooms', '[]');
        $this->RegisterPropertyInteger('BalanceHours', 48);
        // Externe Stromzaehler: [{"Name":"…","Role":0|1 (Innen|Aussen),"Energy":id,"Unit":0|1 (kWh|Wh),"Power":id}]
        $this->RegisterPropertyString('Meters', '[]');
        $this->RegisterPropertyInteger('PowerSource', 0);          // 0 = EMS-ESP, 1 = externe Zaehler
        // Ersparnis gegenueber Oelheizung
        $this->RegisterPropertyInteger('PriceElectricityVar', 0);
        $this->RegisterPropertyInteger('PriceElectricityUnit', 0);  // 0 = €/kWh, 1 = ct/kWh
        $this->RegisterPropertyInteger('PriceOilVar', 0);
        $this->RegisterPropertyInteger('PriceOilUnit', 0);          // 0 = €/Liter, 1 = ct/Liter, 2 = ct/kWh, 3 = €/100 Liter
        $this->RegisterPropertyFloat('OilEfficiency', 85.0);        // Jahresnutzungsgrad der alten Oelheizung in %
        $this->RegisterPropertyFloat('OilCalorific', 10.0);         // kWh je Liter Heizoel EL
        // 0 = jeden Liter zum aktuellen Preis, 1 = Tankfuellung zum guenstigsten Tagespreis seit der letzten Fuellung
        $this->RegisterPropertyInteger('OilPurchaseMode', 1);
        $this->RegisterPropertyInteger('OilFillLiters', 2500);
        // Sicherheitsabschlag auf die Waermemenge: Bosch berechnet die Waerme aus Betriebsdaten, sie ist nicht gemessen
        $this->RegisterPropertyFloat('HeatSafety', 5.0);
        $this->RegisterAttributeString('Bilanz', '{}');
        $this->RegisterAttributeString('Tage', '{}');
        $this->RegisterAttributeString('SpreizungBins', '{}');
        $this->RegisterTimer('BilanzTimer', 0, 'BHP_BilanzTick($_IPS[\'TARGET\']);');
        $this->RegisterAttributeString('Abgleich', '{}');
        // Verlauf uebernommener Aenderungen: [{"t":…, "art":"kurve"|"ventil", "raum":…, "var":…, "stufen":…, "text":…}]
        $this->RegisterAttributeString('AbgleichLog', '[]');
        // Empfehlungen der letzten fertigen Messrunde (bleiben waehrend der naechsten Runde abhakbar)
        $this->RegisterAttributeString('AbgleichLetzte', '{}');
        $this->RegisterTimer('AbgleichTimer', 0, 'BHP_AbgleichSample($_IPS[\'TARGET\']);');

        // Zaehlerstaende zu Tagesbeginn fuer "Starts heute": {"tag":"2026-12-06","gesamt":..,"ww":..}
        $this->RegisterAttributeString('StartsTag', '{}');
        $this->RegisterAttributeString('Abtau', '{}');
        $this->RegisterAttributeString('SzStat', '{}');     // Spreizung lernen: Messwerte je Spreizung und Aussentemperatur
        $this->RegisterAttributeString('SzLernen', '{}');
        $this->RegisterAttributeString('SzVersion', '');
        $this->RegisterAttributeString('SollStand', '{}');
        $this->RegisterAttributeString('PC0Kennlinie', '{}');   // gelernte Pumpenkennlinie PC0: je 5-%-Stufe der Modulation Summe Durchfluss² und Anzahl   // Heizkurve + Raum-Soll und wann sie zuletzt geaendert wurden (auch ohne Archiv)   // Stand der Messdaten: bei Rechenfehlern alte Daten einmalig verwerfen   // Spreizung lernen: Zustand des Wechselversuchs   // laeuft, Beginn, Tag der Zaehlung heute
        $this->RegisterAttributeString('Laufband', '{}'); // Laufzeiten der letzten 26 h fuer die Zeitachse der Kachel
        $this->RegisterAttributeString('Nachlauf', '{}'); // Vorlauf, Kompressor und Heizstab nach dem Abtauen (laufende Beobachtung und letzte 7 Tage)
        $this->RegisterTimer('DayTimer', 0, 'BHP_NewDay($_IPS[\'TARGET\']);');

        $this->RegisterTimer('UpdateTimer', 0, 'BHP_RequestUpdate($_IPS[\'TARGET\']);');

        // Kachel-Visualisierung ueber HTML-SDK (module_kachel.html)
        $this->SetVisualizationType(1);
    }

    /** IPSModuleStrict: Verbindung zum MQTT-Server (ersetzt ConnectParent) */
    public function GetCompatibleParents(): string
    {
        return json_encode(['type' => 'connect', 'moduleIDs' => [self::MQTT_SERVER]]);
    }

    public function Destroy(): void
    {
        //Never delete this line!
        parent::Destroy();
    }

    public function ApplyChanges(): void
    {
        //Never delete this line!
        parent::ApplyChanges();

        $this->RegisterProfiles();
        $this->MigrateCategories();

        // In frueheren Versionen angelegte Werte, die EMS-ESP bei dieser Anlage nicht liefert
        foreach (self::REMOVED_IDENTS as $ident) {
            $this->MaintainVariable($ident, $ident, VARIABLETYPE_INTEGER, '', 0, false);
        }

        $position = 0;
        $this->MaintainEntities(self::BOILER_ENTITIES, $this->ReadPropertyBoolean('EnableBoiler'), $position);
        $this->MaintainEntities(self::THERMOSTAT_ENTITIES, $this->ReadPropertyBoolean('EnableThermostat'), $position);
        $extern = count($this->Zaehler()) > 0;
        $preise = $this->ReadPropertyInteger('PriceElectricityVar') > 0 && $this->ReadPropertyInteger('PriceOilVar') > 0;
        foreach (self::CALC_ENTITIES as $ident => [$name, $type, $profile]) {
            $position++;
            $this->MaintainVariable($ident, $this->Translate($name), $type, $profile, $position, str_starts_with($ident, 'X_') ? $extern : $preise);
        }
        $this->BilanzTimerSetzen();

        // Empfangsfilter: Symcon kann "/" im JSON als "\/" escapen, daher optionaler Backslash
        // EMS-ESP sendet auf <base>/boiler_data, <base>/thermostat_data (verschachtelt)
        // bzw. <base>/boiler_data_dhw, <base>/thermostat_data_hc1 ... (Einzel-Topics)
        $filters = [];
        if ($this->ReadPropertyBoolean('EnableBoiler')) {
            $filters[] = $this->TopicPattern('boiler_data') . '(_[a-z0-9]+)?';
        }
        if ($this->ReadPropertyBoolean('EnableThermostat')) {
            $filters[] = $this->TopicPattern('thermostat_data') . '(_[a-z0-9]+)?';
        }
        // Ohne aktive Geraete nichts empfangen (leerer Filter wuerde ALLES durchlassen)
        $this->SetReceiveDataFilter(empty($filters) ? '.*"Topic":"\x00NONE\x00".*' : '.*"Topic":"(' . implode('|', $filters) . ')".*');

        $this->ScheduleNewDay();
        $this->SetTimerInterval('AbgleichTimer', count($this->AbgleichRooms()) > 0 ? self::ABGLEICH_TAKT * 1000 : 0);
        // Verlauf aus dem Archiv kurz nach dem Speichern einlesen (nicht im ApplyChanges selbst: kann einige Sekunden dauern)
        $this->SetBuffer('AbgleichArchiv', '');
        $this->SetTimerInterval('ArchivTimer', $this->ReadPropertyBoolean('UseArchive') ? 30 * 1000 : 0);

        $this->SzMigrieren();

        $interval = $this->ReadPropertyInteger('UpdateInterval');
        $this->SetTimerInterval('UpdateTimer', $interval > 0 ? $interval * 1000 : 0);

        if (trim($this->ReadPropertyString('TopicPrefix')) === '') {
            $this->SetStatus(201);
            return;
        }
        $this->SetStatus(102);
    }

    public function ReceiveData(string $JSONString): string
    {
        $data = json_decode($JSONString, true);
        if (!is_array($data) || !isset($data['Topic'], $data['Payload'])) {
            return '';
        }

        $payload = $this->DecodePayload((string) $data['Payload']);
        if (!is_array($payload)) {
            $this->SendDebug(__FUNCTION__, 'Payload kein JSON: ' . $data['Topic'], 0);
            return '';
        }
        $this->SendDebug(__FUNCTION__, $data['Topic'] . ' => ' . json_encode($payload), 0);

        $prefix = preg_quote($this->ReadPropertyString('TopicPrefix'), '/');
        $topic = str_replace('\\/', '/', (string) $data['Topic']);
        if (!preg_match('/^' . $prefix . '\/(boiler|thermostat)_data(?:_([a-z0-9]+))?$/', $topic, $m)) {
            return '';
        }
        if ($m[1] === 'boiler' && !$this->ReadPropertyBoolean('EnableBoiler')) {
            return '';
        }
        if ($m[1] === 'thermostat' && !$this->ReadPropertyBoolean('EnableThermostat')) {
            return '';
        }
        // Datenfrische fuer die Kachel: Zeit der letzten Nachricht, an die Kachel hoechstens einmal je Minute
        $jetzt = time();
        $this->SetBuffer('DatenZeit', (string) $jetzt);
        if ($jetzt - (int) $this->GetBuffer('DatenPush') >= 60) {
            $this->SetBuffer('DatenPush', (string) $jetzt);
            $this->UpdateVisualizationValue(json_encode(['__daten' => $jetzt]));
        }
        // Einzel-Topic (z.B. thermostat_data_hc1) wie verschachteltes Objekt behandeln
        if (($m[2] ?? '') !== '') {
            $payload = [$m[2] => $payload];
        }
        $this->ProcessData($this->Flatten($payload), $m[1] === 'boiler' ? self::BOILER_ENTITIES : self::THERMOSTAT_ENTITIES);
        return '';
    }

    public function RequestAction(string $Ident, mixed $Value): void
    {
        $this->SendDebug(__FUNCTION__, $Ident . ' => ' . json_encode($Value), 0);
        if ($Ident === 'AbgleichReset') {
            $this->AbgleichNeuStarten();
            return;
        }
        if ($Ident === 'BilanzKostenNeu') {
            $this->BilanzKostenNeu();
            return;
        }
        if ($Ident === 'SpreizungLernen') {
            $this->SzSteuern((string) $Value);
            return;
        }
        if ($Ident === 'AbgleichUebernehmen') {
            $this->AbgleichUebernehmen(is_string($Value) ? $Value : json_encode($Value));
            return;
        }

        if (isset(self::BOILER_ENTITIES[$Ident]) && self::BOILER_ENTITIES[$Ident][3]) {
            $device = 'boiler';
            $emsKey = self::BOILER_ENTITIES[$Ident][4];
        } elseif (isset(self::THERMOSTAT_ENTITIES[$Ident]) && self::THERMOSTAT_ENTITIES[$Ident][3]) {
            $device = 'thermostat';
            $emsKey = self::THERMOSTAT_ENTITIES[$Ident][4];
        } else {
            throw new Exception('Invalid Ident: ' . $Ident);
        }
        if ($emsKey === '') {
            return;
        }
        $this->SendEntity($Ident, $Value);
    }

    /**
     * HTML-SDK: liefert die Kachel. Metadaten und aktuelle Werte werden direkt eingebettet,
     * spaetere Aenderungen kommen ueber UpdateVisualizationValue -> handleMessage().
     */
    public function GetVisualizationTile(): string
    {
        $meta = [];
        foreach ([self::BOILER_ENTITIES, self::THERMOSTAT_ENTITIES, self::CALC_ENTITIES] as $entities) {
            foreach ($entities as $ident => [$name, $type, $profile, $writable, , $category]) {
                if (!$this->Hat($ident)) {
                    continue;
                }
                $meta[$ident] = ['n' => $this->Translate($name), 't' => $type, 'p' => $profile, 'w' => $writable, 'c' => $category];
            }
        }
        $profiles = ['~Temperature' => ['s' => ' °C', 'min' => 5, 'max' => 80, 'step' => 0.5, 'd' => 1]];
        foreach (self::PROFILES_NUMERIC as $name => [, , $suffix, $min, $max, $step, $digits]) {
            $profiles[$name] = ['s' => $suffix, 'min' => $min, 'max' => $max, 'step' => $step, 'd' => $digits];
        }
        foreach (self::PROFILES_ENUM as $name => $entries) {
            $profiles[$name] = ['e' => array_map(fn (array $e): array => [$e[0], $this->Translate($e[1])], $entries)];
        }

        $init = json_encode([
            'anim'     => $this->ReadPropertyBoolean('Animations'),
            'meta'     => $meta,
            'profiles' => $profiles,
            'ids'      => array_combine(array_keys($meta), array_map(fn (string $i): int => $this->GetIDForIdent($i), array_keys($meta))),
            'values'   => $this->CollectValues(array_keys($meta)) + ['__ab' => $this->AbgleichAuswertung(), '__sp' => $this->SparAuswertung(), '__sz' => $this->SpreizungAuswertung(), '__szl' => $this->SzAuswertung()] + $this->LaufWerte(),
        ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);

        $html = (string) file_get_contents(__DIR__ . '/module_kachel.html');
        // Schriften der Lichtsteuerung (Figtree, Bricolage Grotesque) eingebettet, damit die Kachel ohne Internet gleich aussieht
        $html = str_replace('/*BHP_FONTS*/', (string) @file_get_contents(__DIR__ . '/fonts.css'), $html);
        return str_replace('/*BHP_INIT*/null', $init, $html);
    }

    // =========================================================================
    // Oeffentliche Funktionen (BHP_*)
    // =========================================================================

    public function SetupVariables(): void
    {
        IPS_ApplyChanges($this->InstanceID);
        echo 'Variablen angelegt: ' . (count(self::BOILER_ENTITIES) + count(self::THERMOSTAT_ENTITIES)) . "\n";
    }

    public function RequestUpdate(): void
    {
        if (!$this->HasActiveParent()) {
            return;
        }
        // EMS-ESP-Systembefehl "publish": sendet alle Werte sofort neu
        $this->SendPacket($this->ReadPropertyString('TopicPrefix') . '/system/publish', '');
    }

    // =========================================================================
    // Hydraulischer Abgleich ueber Raumtemperaturen (thermischer Abgleich)
    // Vorgehen wie in der Bosch/Buderus-WP-Doku: Thermostate offen, ueber mehrere Tage messen,
    // Heizkurve auf den kaeltesten Raum einstellen, waermere Raeume am Ventil drosseln.
    // =========================================================================

    /** Timer (alle 10 min): Raumtemperaturen aufsummieren, solange geheizt wird */
    public function AbgleichSample(): void
    {
        $rooms = $this->AbgleichRooms();
        if (!$rooms) {
            return;
        }
        $data = json_decode($this->ReadAttributeString('Abgleich'), true) ?: [];
        // Heizkurve geaendert -> neue Messrunde (die alten Werte gelten fuer die alte Kurve)
        $kurve = $this->AbgleichKurve();
        // Version 3: Absenkphasen (nur im Automatikbetrieb) und ungueltige Sollwerte zaehlen nicht mehr mit -> aeltere Messungen neu beginnen
        if (!isset($data['start']) || ($data['kurve'] ?? null) !== $kurve || ($data['v'] ?? 1) < 3) {
            $data = ['v' => 3, 'start' => time(), 'kurve' => $kurve, 'n' => 0, 'aussen' => 0.0, 'raeume' => []];
        }
        unset($data['pause'], $data['einschwingen'], $data['absenkung']);
        // Nacht-/Eco-Absenkung: die Raeume kuehlen nur langsam aus und brauchen danach Zeit zum Aufheizen.
        // In dieser Zeit sagt die Abweichung zum (abgesenkten) Soll nichts ueber den Abgleich aus.
        if ($this->Absenkung()) {
            $data['absenkBis'] = time() + max(2, intdiv($this->Einschwingzeit(), 4)) * 3600;
        }
        if (!$this->AbgleichHeizzeit()) {
            $data['pause'] = true;
        } elseif (time() < (int) ($data['absenkBis'] ?? 0)) {
            $data['absenkung'] = true;
        } elseif (time() - $data['start'] < $this->Einschwingzeit() * 3600) {
            // nach einer Aenderung braucht das Haus einige Stunden, bis sich die Raumtemperaturen einpendeln
            $data['einschwingen'] = true;
        } else {
            $data['n']++;
            $data['aussen'] += $this->Hat('B_Aussentemperatur') ? (float) $this->GetValue('B_Aussentemperatur') : 0.0;
            foreach ($rooms as $room) {
                $id = (int) $room['Variable'];
                // ausgefallener Fuehler (Batterie, Funk): alten Wert nicht mitzaehlen
                if (time() - (int) IPS_GetVariable($id)['VariableUpdated'] > self::ABGLEICH_MAX_ALTER * 3600) {
                    continue;
                }
                $key = (string) $id;
                $ist = (float) GetValue($id) + (float) ($room['Offset'] ?? 0);   // Fuehlerkorrektur
                $data['raeume'][$key] ??= ['summe' => 0.0, 'abw' => 0.0, 'soll' => 0.0, 'n' => 0];
                $data['raeume'][$key]['summe'] += $ist;
                // Abweichung zum Soll, das zu diesem Zeitpunkt galt (Heizungs-Soll kann sich aendern)
                $soll = $this->RaumSoll($room);
                if ($soll < 5 || $soll > 30) {
                    continue;   // Heizungs-Soll noch nicht empfangen oder unplausibel
                }
                $data['raeume'][$key]['abw'] = ($data['raeume'][$key]['abw'] ?? 0.0) + $ist - $soll;
                $data['raeume'][$key]['soll'] = ($data['raeume'][$key]['soll'] ?? 0.0) + $soll;
                $data['raeume'][$key]['n']++;
            }
        }
        $this->WriteAttributeString('Abgleich', json_encode($data));
        $this->UpdateVisualizationValue(json_encode(['__ab' => $this->AbgleichAuswertung()], JSON_UNESCAPED_UNICODE));
    }

    /** Nach jeder Aenderung an Ventilen: Messung von vorn beginnen */
    public function AbgleichNeuStarten(): void
    {
        $e = $this->AbgleichAuswertung();
        if (($e['status'] ?? '') === 'fertig') {
            $this->WriteAttributeString('AbgleichLetzte', json_encode(['t' => time(), 'kurve' => $e['kurve'] ?? null,
                'raeume' => array_map(static fn ($r) => array_intersect_key($r, array_flip(['name', 'var', 'stufe', 'empf'])), $e['raeume'])]));
        }
        $this->WriteAttributeString('Abgleich', '{}');
        $this->WriteAttributeInteger('AbgleichNeustart', time());
        $this->SetBuffer('AbgleichArchiv', '');
        $this->AbgleichSample();
    }

    /**
     * Vorschlag uebernehmen. {"art":"kurve"} sendet die vorgeschlagene Auslegungstemperatur an die Anlage,
     * {"art":"ventil","var":12345} vermerkt, dass das Ventil dieses Raums wie empfohlen gedrosselt wurde.
     * Beides wird im Verlauf gespeichert, danach beginnt die Messung neu.
     */
    public function AbgleichUebernehmen(string $Vorschlag): void
    {
        $v = json_decode($Vorschlag, true) ?: [];
        $ergebnis = $this->AbgleichAuswertung();
        if ($ergebnis['status'] !== 'fertig') {
            $ergebnis = $ergebnis['letzte'] ?? [];
        }
        $eintrag = null;
        if (($v['art'] ?? '') === 'kurve') {
            $richtung = (int) ($ergebnis['kurve']['richtung'] ?? 0);
            if (isset($ergebnis['offen']) && !in_array('kurve', $ergebnis['offen'], true)) {
                return;
            }
            if ($richtung === 0 || !$this->Hat('T_HK1Auslegungstemperatur')) {
                return;
            }
            $alt = (float) $this->GetValue('T_HK1Auslegungstemperatur');
            $neu = round($alt) + $richtung;
            $this->SendEntity('T_HK1Auslegungstemperatur', $neu);
            $eintrag = ['art' => 'kurve', 'text' => sprintf('Auslegungstemperatur %s → %s °C', round($alt), $neu)];
        } elseif (($v['art'] ?? '') === 'ventil') {
            foreach ($ergebnis['raeume'] ?? [] as $raum) {
                if ((int) ($raum['var'] ?? 0) === (int) ($v['var'] ?? -1) && ($raum['stufe'] ?? 0) > 0
                    && (!isset($ergebnis['offen']) || in_array((int) $raum['var'], $ergebnis['offen'], true))) {
                    $eintrag = ['art' => 'ventil', 'raum' => $raum['name'], 'var' => $raum['var'], 'stufen' => $raum['stufe'],
                        'text' => sprintf('%s: Voreinstellung %d %s zu', $raum['name'], $raum['stufe'], $raum['stufe'] === 1 ? 'Stufe' : 'Stufen')];
                }
            }
        }
        if ($eintrag === null) {
            return;
        }
        $this->AbgleichLog($eintrag);
        if ($eintrag['art'] === 'kurve') {
            // Kurve steht schon im Verlauf -> die automatische Erkennung soll sie nicht noch einmal eintragen
            $this->KurveMerken();
        }
        $this->AbgleichNeuStarten();
    }

    private function AbgleichLog(array $eintrag): void
    {
        $log = json_decode($this->ReadAttributeString('AbgleichLog'), true) ?: [];
        $log[] = ['t' => time()] + $eintrag;
        $this->WriteAttributeString('AbgleichLog', json_encode(array_slice($log, -50)));
        $this->SendDebug('Abgleich', $eintrag['text'], 0);
    }

    /** Auswertung als Array (fuer Kachel und Skripte) */
    public function AbgleichErgebnis(): string
    {
        return json_encode($this->AbgleichAuswertung(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    /** Tageswechsel (Timer um Mitternacht): Starts heute auf 0 */
    public function NewDay(): void
    {
        $this->WriteAttributeString('StartsTag', '{}');
        $this->PushValues(array_merge($this->CalculateStartsToday(), $this->AbtauTagWechsel()));
        $this->SzNeuerTag();
        if ($this->Archiv() > 0) {
            $this->ArchivTageNachfuellen();   // Tage ergaenzen, an denen Symcon nicht lief
        }
        $this->ScheduleNewDay();
    }

    public function DHWOneTimeCharge(): void
    {
        $this->SendEntity('B_WWKEinmalladung', true);
    }

    public function SetHK1Mode(int $Mode): void
    {
        $this->SendEntity('T_HK1Betriebsart', $Mode);
    }

    public function SetHPMode(int $Mode): void
    {
        $this->SendEntity('T_HK1WPModus', $Mode);
    }

    public function SetDHWMode(int $Mode): void
    {
        $this->SendEntity('T_WWKBetriebsart', $Mode);
    }

    public function SetSilentMode(int $Mode): void
    {
        $this->SendEntity('B_Silentmodus', $Mode);
    }

    public function SetFlowTemp(float $Temperature): void
    {
        $this->SendEntity('B_VorlaufGewaehlt', $Temperature);
    }

    public function SetDHWTemp(float $Temperature): void
    {
        $this->SendEntity('B_WWKGewaehltTemp', $Temperature);
    }

    public function SetAbsent(bool $Value): void
    {
        $this->SendEntity('T_Abwesend', $Value);
    }

    // =========================================================================
    // Private Methoden
    // =========================================================================

    /**
     * Existiert die Variable mit diesem Ident unter der Instanz? Fehlende Variablen sind gewollt (Geraet abgeschaltet,
     * keine externen Zaehler, keine Preise). Je nach Symcon-Version meldet GetIDForIdent dann eine Warnung oder wirft –
     * deshalb hier ohne Warnung und ohne Abbruch pruefen.
     */
    private function Hat(string $ident): bool
    {
        try {
            return @IPS_GetObjectIDByIdent($ident, $this->InstanceID) !== false;
        } catch (Throwable $e) {
            return false;
        }
    }

    private function TopicPattern(string $device): string
    {
        $parts = explode('/', $this->ReadPropertyString('TopicPrefix') . '/' . $device);
        return implode('\\\\?/', array_map(static fn (string $p): string => preg_quote($p, '/'), $parts));
    }

    private function DecodePayload(string $raw): mixed
    {
        // IPSModuleStrict: Datenfluss ist hex-kodiert (bin2hex/hex2bin); Klartext als Rueckfall
        if ($raw !== '' && strlen($raw) % 2 === 0 && ctype_xdigit($raw)) {
            $decoded = json_decode((string) hex2bin($raw), true);
            if (is_array($decoded)) {
                $this->SetBuffer('PayloadHex', '1');
                return $decoded;
            }
        }
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $this->SetBuffer('PayloadHex', '0');
            return $decoded;
        }
        return null;
    }

    private function ProcessData(array $payload, array $entities): void
    {
        // Feld 4 enthaelt den EMS-ESP-Namen, ggf. mit Ausweichnamen aelterer Firmware: "dhw.seltemp|wwseltemp"
        $keyMap = [];
        foreach ($entities as $ident => $def) {
            foreach (array_values(array_filter(explode('|', $def[4]))) as $rank => $key) {
                $keyMap[strtolower($key)] ??= [$ident, $rank];
            }
        }
        $changed = [];
        $bestRank = [];
        foreach ($payload as $key => $value) {
            [$ident, $rank] = $keyMap[strtolower((string) $key)] ?? [null, 0];
            if ($ident === null || $value === null || !$this->Hat($ident)) {
                continue;
            }
            // z.B. metertotal (2 Nachkommastellen) vor nrgconstotal, wenn beide geliefert werden
            if (isset($bestRank[$ident]) && $bestRank[$ident] <= $rank) {
                continue;
            }
            $bestRank[$ident] = $rank;
            $this->SetVarValue($ident, $value, $entities[$ident][1], $entities[$ident][2]);
            $changed[] = $ident;
        }
        $changed = array_values(array_unique($changed));
        $changed = array_merge($changed, $this->AbtauMerken());
        $this->SzMessen();
        $this->LaufbandMerken();
        $changed = array_merge($changed, $this->NachlaufMerken());
        if (array_intersect($changed, ['B_Kompressorleistung', 'B_AktKompressorleistung', 'B_TC0', 'B_TC1', 'B_TC3', 'B_KompressorAktiv', 'B_KompressorAktivitaet'])) {
            $changed = array_merge($changed, $this->CalculateFlowPC0(), $this->CalculateCOPNow());
        }
        $changed = array_merge($changed, $this->CalculateCOPStunde());
        if (array_intersect($changed, ['B_KompressorStarts', 'B_WWKStartsWP'])) {
            $changed = array_merge($changed, $this->CalculateStartsToday());
        }
        if ($this->ReadPropertyBoolean('EnableEnergy')) {
            $this->CalculateCOP();
            $changed[] = 'B_COP';
        }
        $this->PushValues($changed);
    }

    private function CollectValues(array $idents): array
    {
        $values = [];
        foreach ($idents as $ident) {
            if ($this->Hat($ident)) {
                $values[$ident] = $this->GetValue($ident);
            }
        }
        return $values;
    }

    private function PushValues(array $idents): void
    {
        $values = $this->CollectValues(array_unique($idents));
        if (!empty($values)) {
            $values += $this->LaufWerte();
            $this->UpdateVisualizationValue(json_encode($values, JSON_UNESCAPED_UNICODE));
        }
    }

    private function SetVarValue(string $ident, mixed $value, int $type, string $profile = ''): void
    {
        // Auswahlwerte kommen je nach EMS-ESP-Einstellung "Enum Format" als Index oder als Text
        if ($type === VARIABLETYPE_INTEGER && isset(self::PROFILES_ENUM[$profile]) && is_string($value) && !is_numeric($value)) {
            $this->SetBuffer('EnumAsText', '1');
            $index = $this->EnumIndex($profile, $value);
            if ($index === null) {
                $this->SendDebug(__FUNCTION__, $ident . ': unbekannter Auswahlwert ' . json_encode($value), 0);
                return;
            }
            $value = $index;
        } elseif ($type === VARIABLETYPE_INTEGER && isset(self::PROFILES_ENUM[$profile])) {
            $this->SetBuffer('EnumAsText', '0');
        }
        switch ($type) {
            case VARIABLETYPE_BOOLEAN:
                $v = is_string($value)
                    ? in_array(strtolower($value), ['1', 'true', 'on', 'yes', 'an', 'ein', 'aktiv'], true)
                    : (bool) $value;
                $this->SetValue($ident, $v);
                break;
            case VARIABLETYPE_INTEGER:
            case VARIABLETYPE_FLOAT:
                if (is_string($value)) {
                    $value = str_replace(',', '.', $value);
                }
                if (!is_numeric($value) && !is_bool($value)) {
                    $this->SendDebug(__FUNCTION__, $ident . ': nicht numerisch: ' . json_encode($value), 0);
                    return;
                }
                // EMS-ESP liefert Laufzeiten in Minuten, angezeigt werden Stunden
                if ($profile === 'BHP.Hours') {
                    $value = round((float) $value / 60, 1);
                }
                $this->SetValue($ident, $type === VARIABLETYPE_INTEGER ? (int) round((float) $value) : (float) $value);
                break;
            default:
                // Kompressoraktivitaet / Zusatzheizerstatus kommen bei "Enum Format: Index" als Zahl – in Text umsetzen,
                // damit Anzeige und Erkennung (z. B. Abtauen) gleich funktionieren (Reihenfolge laut EMS-ESP)
                if (in_array($ident, ['B_KompressorAktivitaet', 'B_Zusatzheizerstatus'], true) && is_numeric($value)) {
                    $value = ['aus', 'Heizen', 'Kühlen', 'Warmwasser', 'Pool', 'Pool heizen', 'Abtauen', 'Kompressoralarm'][(int) $value] ?? (string) $value;
                }
                $this->SetValue($ident, is_bool($value) ? ($value ? 'true' : 'false') : (string) $value);
                break;
        }
    }

    /**
     * Schreibt einen Wert ueber EMS-ESP: Topic <base>/<geraet>, Payload {"cmd":..,"data":..[,"hc":n]}
     * Heizkreis-Werte (hc1.xxx) werden ueber "hc" adressiert, Warmwasser als "dhw.xxx".
     */
    private function SendEntity(string $ident, mixed $value): void
    {
        if (isset(self::BOILER_ENTITIES[$ident])) {
            [$device, $def] = ['boiler', self::BOILER_ENTITIES[$ident]];
        } elseif (isset(self::THERMOSTAT_ENTITIES[$ident])) {
            [$device, $def] = ['thermostat', self::THERMOSTAT_ENTITIES[$ident]];
        } else {
            throw new Exception('Invalid Ident: ' . $ident);
        }
        $key = explode('|', $def[4])[0];
        if ($key === '') {
            return;
        }
        $value = match ($def[1]) {
            VARIABLETYPE_BOOLEAN => (bool) $value,
            VARIABLETYPE_INTEGER => (int) $value,
            VARIABLETYPE_FLOAT   => (float) $value,
            default              => (string) $value,
        };

        $data = $value;
        if ($def[1] === VARIABLETYPE_INTEGER && isset(self::PROFILES_ENUM[$def[2]]) && $this->GetBuffer('EnumAsText') === '1') {
            // EMS-ESP liefert Texte -> auch als Text senden (EMS-ESP versteht Index und Text)
            foreach (self::PROFILES_ENUM[$def[2]] as $e) {
                if ($e[0] === $value) {
                    $data = $e[1];
                }
            }
        }
        $command = ['cmd' => $key, 'data' => $data];
        if (preg_match('/^hc(\d+)\.(.+)$/', $key, $m)) {
            $command = ['cmd' => $m[2], 'data' => $data, 'hc' => (int) $m[1]];
        }
        $this->SendPacket($this->ReadPropertyString('TopicPrefix') . '/' . $device, json_encode($command, JSON_UNESCAPED_UNICODE));

        $this->SetValue($ident, $value);
        $this->PushValues([$ident]);
    }

    /** Verschachtelte EMS-ESP-Daten flach machen: {"hc1":{"mode":..}} -> {"hc1.mode":..} */
    private function Flatten(array $data, string $prefix = ''): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $result += $this->Flatten($value, $prefix . $key . '.');
            } else {
                $result[$prefix . $key] = $value;
            }
        }
        return $result;
    }

    /** Auswahltext von EMS-ESP ("Basispunkt Außentemp.", "prog 1", "Eco+") dem Profilwert zuordnen */
    private function EnumIndex(string $profile, string $text): ?int
    {
        $norm = static fn (string $t): string => preg_replace('/[^\p{L}\p{N}]/u', '', str_replace(['+', 'ß', '&'], ['plus', 'ss', 'und'], mb_strtolower($t)));
        $wanted = $norm($text);
        foreach (self::PROFILES_ENUM[$profile] as $e) {
            if ($norm($e[1]) === $wanted || $norm($this->Translate($e[1])) === $wanted) {
                return $e[0];
            }
        }
        return null;
    }

    private function SendPacket(string $topic, string $payload): void
    {
        if (!$this->HasActiveParent()) {
            $this->SendDebug(__FUNCTION__, 'Kein aktiver MQTT-Parent', 0);
            return;
        }
        $this->SendDataToParent(json_encode([
            'DataID'           => self::MQTT_TX,
            'PacketType'       => 3,
            'QualityOfService' => 0,
            'Retain'           => false,
            'Topic'            => $topic,
            // wie empfangen senden; ohne Empfang Standard von IPSModuleStrict (hex)
            'Payload'          => $this->GetBuffer('PayloadHex') === '0' ? $payload : bin2hex($payload),
        ]));
        $this->SendDebug(__FUNCTION__, $topic . ' => ' . $payload, 0);
    }

    /**
     * PC0 (Waermepumpenkreis bis zum Speicher): EMS-ESP liefert pc0flow nicht bei jeder Anlage bzw. erst ab rund 50 % Pumpenleistung.
     * Ersatzweise Naeherung aus abgegebener Kompressorleistung und Spreizung TC3-TC0:
     * l/h = W / (1,154 Wh/(l*K) * K) – Wasser bei ca. 35 °C (rho 994 kg/m³, c 4,178 kJ/(kg K)); 1,163 gilt fuer 1 kg, nicht 1 Liter.
     * Mit Frostschutz (Glykol) waere der Wert ca. 10 % zu niedrig. Nur im eingeschwungenen Betrieb sinnvoll, sonst 0.
     */
    /** Modulation der Pumpe PC0 in %, null wenn sie steht oder EMS-ESP keine liefert */
    private function PC0Modulation(): ?float
    {
        foreach (['B_ModulationHeizpumpe', 'B_Zirkpumpendrehzahl'] as $ident) {
            if ($this->Hat($ident) && (float) $this->GetValue($ident) > 0) {
                return (float) $this->GetValue($ident);
            }
        }
        return null;
    }

    /** Heizbetrieb ueber den Heizkreis? Beim Warmwasserladen ist der Weg (Speicher statt Heizkreis) ein anderer Widerstand */
    private function PC0Heizweg(): bool
    {
        $akt = $this->Hat('B_KompressorAktivitaet') ? mb_strtolower((string) $this->GetValue('B_KompressorAktivitaet')) : '';
        return !($this->Hat('B_WarmwasserAktiv') && $this->GetValue('B_WarmwasserAktiv')) && !($this->Hat('B_WWKLaden') && $this->GetValue('B_WWKLaden'))
            && !preg_match('/wasser|dhw|abtau|defrost/', $akt);
    }

    /**
     * Pumpenkennlinie PC0 lernen. Die Grundfos UPM4L K in der Inneneinheit regelt auf konstanten Differenzdruck
     * (Installationsanleitung, Bild 47: Druckstufen von etwa 145 bis 700 mbar). Bei gleichem Anlagenwiderstand gilt
     * Druck ~ Durchfluss², also waechst Durchfluss² etwa linear mit der Druckstufe. Gelernt wird aus den gemessenen
     * Werten (pc0flow kommt erst ab rund 50 %), je 5-%-Stufe der Modulation, hoechstens einmal pro Minute.
     */
    private function PC0Lernen(): void
    {
        if (!$this->Hat('B_DurchflussPC0') || time() - (int) $this->GetBuffer('PC0LernZeit') < 60) {
            return;
        }
        $mod = $this->PC0Modulation();
        $info = IPS_GetVariable($this->GetIDForIdent('B_DurchflussPC0'));
        $q = (float) $this->GetValue('B_DurchflussPC0');
        if ($mod === null || $q <= 0 || time() - (int) $info['VariableUpdated'] > self::SZ_FRISCH || !$this->PC0Heizweg()) {
            return;
        }
        $this->SetBuffer('PC0LernZeit', (string) time());
        $k = json_decode($this->ReadAttributeString('PC0Kennlinie'), true) ?: [];
        $stufe = (string) (int) (round($mod / 5) * 5);
        $b = $k['b'][$stufe] ?? [0.0, 0];
        $b = [$b[0] + $q * $q, $b[1] + 1];
        if ($b[1] > 600) {
            $b = [$b[0] / 2, intdiv($b[1], 2)];   // aeltere Werte verlieren an Gewicht (Filter, Ventile aendern sich)
        }
        $k['b'][$stufe] = $b;
        $this->WriteAttributeString('PC0Kennlinie', json_encode($k));
        $this->SetBuffer('PC0Fit', '');
    }

    /** Gerade durch Durchfluss² ueber der Modulation; null, wenn zu wenig oder nicht gerade genug gemessen */
    private function PC0Kennlinie(): ?array
    {
        $cache = $this->GetBuffer('PC0Fit');
        if ($cache !== '') {
            return json_decode($cache, true) ?: null;
        }
        $k = json_decode($this->ReadAttributeString('PC0Kennlinie'), true) ?: [];
        $pkt = [];
        foreach ($k['b'] ?? [] as $stufe => [$summe, $n]) {
            if ($n >= 10) {
                $pkt[] = [(float) $stufe, $summe / $n, min($n, 60)];
            }
        }
        $fit = null;
        $xs = array_column($pkt, 0);
        if (count($pkt) >= 3 && max($xs) - min($xs) >= 15) {
            $sw = $sx = $sy = 0.0;
            foreach ($pkt as [$x, $y, $w]) {
                $sw += $w;
                $sx += $w * $x;
                $sy += $w * $y;
            }
            $mx = $sx / $sw;
            $my = $sy / $sw;
            $sxx = $sxy = $syy = 0.0;
            foreach ($pkt as [$x, $y, $w]) {
                $sxx += $w * ($x - $mx) ** 2;
                $sxy += $w * ($x - $mx) * ($y - $my);
                $syy += $w * ($y - $my) ** 2;
            }
            $b = $sxx > 0 ? $sxy / $sxx : 0.0;
            $a = $my - $b * $mx;
            $r2 = $syy > 0 ? ($sxy * $sxy) / ($sxx * $syy) : 0.0;
            $fit = ['a' => $a, 'b' => $b, 'r2' => round($r2, 3), 'von' => min($xs), 'bis' => max($xs), 'punkte' => count($pkt),
                'n' => array_sum(array_column($k['b'] ?? [], 1)), 'gilt' => $b > 0 && $r2 >= 0.9];
        } elseif ($pkt) {
            $fit = ['gilt' => false, 'von' => min($xs), 'bis' => max($xs), 'punkte' => count($pkt), 'n' => array_sum(array_column($k['b'] ?? [], 1))];
        }
        $this->SetBuffer('PC0Fit', json_encode($fit));
        return $fit;
    }

    /** Durchfluss PC0 (l/h) aus der Kennlinie, wenn kein Messwert kommt; hoechstens 25 % unter der kleinsten gemessenen Stufe */
    private function PC0Schaetzen(): ?float
    {
        $mod = $this->PC0Modulation();
        $fit = $this->PC0Kennlinie();
        if ($mod === null || !$fit || !$fit['gilt'] || !$this->PC0Heizweg() || $mod < $fit['von'] - 25) {
            return null;
        }
        $q2 = $fit['a'] + $fit['b'] * $mod;
        return $q2 > 0 ? sqrt($q2) : null;
    }

    private function CalculateFlowPC0(): array
    {
        foreach (['B_DurchflussPC0Berechnet', 'B_Kompressorleistung', 'B_TC0', 'B_KompressorAktiv'] as $ident) {
            if (!$this->Hat($ident)) {
                return [];
            }
        }
        // hppower = thermische Leistung (kW). Spreizung wie die Bosch-Regelung: TC3 - TC0, sonst TC1 - TC0
        $flowSensor = $this->Hat('B_TC3') && (float) $this->GetValue('B_TC3') > 0 ? 'B_TC3' : 'B_TC1';
        if (!$this->Hat($flowSensor)) {
            return [];
        }
        $this->PC0Lernen();
        $power = (float) $this->GetValue('B_Kompressorleistung') * 1000;
        $spread = (float) $this->GetValue($flowSensor) - (float) $this->GetValue('B_TC0');
        $flow = 0.0;
        // unter ca. 50 % Pumpenleistung: aus der gelernten Pumpenkennlinie, sonst aus Waermeleistung und Spreizung
        $kenn = $this->PC0Schaetzen();
        if ($kenn !== null) {
            $flow = round($kenn);
            $this->SetBuffer('PC0Quelle', 'kennlinie');
        } elseif ($this->Eingeschwungen() && $power > 0 && $spread >= 1) {
            $flow = round($power / (1.154 * $spread));
            $this->SetBuffer('PC0Quelle', 'leistung');
        }
        $this->SetValue('B_DurchflussPC0Berechnet', $flow);
        return ['B_DurchflussPC0Berechnet'];
    }

    /**
     * Fuer die Kachel: Ende der Ruhezeit nach dem Abtauen, Beginn des letzten Abtauvorgangs, Startzeit des laufenden Kompressors (0 = steht) und
     * letzte Aktualisierung des gemessenen PC0-Durchflusses (die Variable behaelt ihren Wert, wenn EMS-ESP pc0flow nicht mehr sendet).
     */
    private function LaufWerte(): array
    {
        $seit = 0;
        if ($this->Hat('B_KompressorAktiv') && $this->GetValue('B_KompressorAktiv')) {
            $seit = (int) IPS_GetVariable($this->GetIDForIdent('B_KompressorAktiv'))['VariableChanged'];
        }
        $pc0 = $this->Hat('B_DurchflussPC0') ? (int) IPS_GetVariable($this->GetIDForIdent('B_DurchflussPC0'))['VariableUpdated'] : 0;
        $abtau = json_decode($this->ReadAttributeString('Abtau'), true) ?: [];
        return ['__ruheBis' => (int) $this->GetBuffer('AbtauBis'), '__kompSeit' => $seit, '__pc0Zeit' => $pc0, '__pc0Quelle' => $this->GetBuffer('PC0Quelle'), '__pc0Kenn' => $this->PC0Kennlinie(), '__abtauBeginn' => (int) ($abtau['beginn'] ?? 0), '__azGrund' => $this->GetBuffer('COPGrund'), '__band' => json_decode($this->ReadAttributeString('Laufband')) ?: (object) [], '__nachlauf' => $this->NachlaufFuerKachel(), '__daten' => (int) $this->GetBuffer('DatenZeit'), '__raum' => $this->RaumFuerKachel()];
    }

    /** Was laeuft gerade: abtau, ww, kuehlen, heizen oder null (Kompressor steht) */
    private function LaufArt(): ?string
    {
        $akt = $this->Hat('B_KompressorAktivitaet') ? mb_strtolower((string) $this->GetValue('B_KompressorAktivitaet')) : '';
        if (preg_match('/abtau|defrost|enteis/', $akt) || ($this->Hat('B_ManuelleEnteisung') && $this->GetValue('B_ManuelleEnteisung'))) {
            return 'abtau';
        }
        if (!$this->Hat('B_KompressorAktiv') || !$this->GetValue('B_KompressorAktiv')) {
            return null;
        }
        if (preg_match('/warmwasser|dhw|tapwater/', $akt) || ($this->Hat('B_WarmwasserAktiv') && $this->GetValue('B_WarmwasserAktiv'))) {
            return 'ww';
        }
        return preg_match('/k(ue|ü)hl|cool/', $akt) ? 'kuehlen' : 'heizen';
    }

    /** Zeitachse: Abschnitte [Beginn, Ende, Art] der letzten 26 h; der laufende Abschnitt steht in akt [Beginn, Art] */
    private function LaufbandMerken(): void
    {
        $art = $this->LaufArt();
        $jetzt = time();
        $b = json_decode($this->ReadAttributeString('Laufband'), true) ?: [];
        $akt = $b['akt'] ?? null;
        // letzte Meldung: im Puffer genau, im Attribut alle 5 min (uebersteht einen Neustart von Symcon)
        $zuletzt = max((int) $this->GetBuffer('LaufbandT'), (int) ($b['t'] ?? 0));
        $this->SetBuffer('LaufbandT', (string) $jetzt);
        if (($akt[1] ?? null) === $art) {
            if ($akt !== null && $jetzt - (int) ($b['t'] ?? 0) >= 300) {
                $b['t'] = $jetzt;
                $this->WriteAttributeString('Laufband', json_encode($b));
            }
            return;
        }
        $seg = $b['seg'] ?? [];
        // Abschnitt abschliessen. Lange Laeufe (im Winter oft ueber 6 h Heizen am Stueck) bleiben erhalten; kam ueber 30 min keine
        // Meldung (Symcon oder EMS-ESP war weg), endet der Abschnitt bei der letzten Meldung statt bis jetzt durchzulaufen
        if ($akt !== null) {
            $ende = $zuletzt > 0 && $jetzt - $zuletzt > 1800 ? $zuletzt : $jetzt;
            if ($ende > (int) $akt[0]) {
                $seg[] = [(int) $akt[0], $ende, $akt[1]];
            }
        }
        $seg = array_values(array_filter($seg, fn (array $s): bool => $s[1] > $jetzt - 93600));
        $b = ['akt' => $art === null ? null : [$jetzt, $art], 'seg' => array_slice($seg, -400), 't' => $jetzt];
        $this->WriteAttributeString('Laufband', json_encode($b));
    }

    /** Wie lange nach dem Abtauen beobachtet wird, ob der Vorlauf ueberschwingt */
    private const NACHLAUF_SEK = 2400;

    /** Soll-Vorlauf des Heizkreises (Heizkurve), ersatzweise der von der Waermepumpe gewaehlte */
    private function NachlaufSoll(): ?float
    {
        foreach (['T_HK1BerechneteVorlauf', 'B_VorlaufGewaehlt'] as $ident) {
            if ($this->Hat($ident) && (float) $this->GetValue($ident) > 0) {
                return (float) $this->GetValue($ident);
            }
        }
        return null;
    }

    /**
     * Ueberschwingen nach dem Abtauen messen (ohne Eingriff): vom Beginn des Abtauens bis 40 min nach dem Ende werden tiefster und
     * hoechster Vorlauf, Abstand zum Soll, Zeit ueber Soll, Erholzeit, hoechste Drehzahl und Stromaufnahme, Heizstab und Kompressor-Stopp festgehalten.
     * Warmwasser oder ein neues Abtauen beenden die Beobachtung vorzeitig.
     */
    private function NachlaufMerken(): array
    {
        if (!$this->Hat('B_VorlaufAktuell')) {
            return [];
        }
        $st = json_decode($this->ReadAttributeString('Nachlauf'), true) ?: [];
        $ab = json_decode($this->ReadAttributeString('Abtau'), true) ?: [];
        $jetzt = time();
        $vl = (float) $this->GetValue('B_VorlaufAktuell');
        $a = $st['akt'] ?? null;
        $changed = [];
        // laenger als 30 min keine Meldung (Symcon war aus): Beobachtung verwerfen
        if ($a !== null && $jetzt - (int) $a['t'] > 1800) {
            $a = null;
        }
        $laeuft = !empty($ab['laeuft']);
        if ($laeuft && ($a === null || (int) $a['b'] !== (int) ($ab['beginn'] ?? 0))) {
            if ($a !== null && !empty($a['e'])) {
                $changed = $this->NachlaufAbschliessen($st, $a, 'abtau');
            }
            $raum = $this->NachlaufRaum();
            $a = ['b' => (int) ($ab['beginn'] ?? $jetzt), 'e' => 0, 't' => $jetzt, 'vor' => $vl, 'min' => $vl, 'max' => null, 'ue' => null, 'ueS' => 0, 'erh' => null, 'dz' => 0, 'w' => 0, 'hs' => 0, 'aus' => 0, 'soll' => null,
                'rvor' => $raum, 'rmax' => null, 'rmin' => null, 'kue' => 0.0, 'khs' => 0.0, 'hsS' => 0, 'pe' => $this->PreisStrom(), 'k' => [], 'kt' => 0];
        }
        if ($a === null) {
            return $changed;
        }
        if (!$laeuft && empty($a['e'])) {
            $a['e'] = $jetzt;
        }
        $dt = min(120, max(0, $jetzt - (int) $a['t']));
        $a['t'] = $jetzt;
        $a['min'] = min((float) $a['min'], $vl);
        $raum = $this->NachlaufRaum();
        $soll = $this->NachlaufSoll();
        // Verlauf fuer das Diagramm: hoechstens ein Punkt je Minute [Sekunden seit Beginn, Vorlauf, Soll, Raum]
        if ($jetzt - (int) ($a['kt'] ?? 0) >= 60 && count($a['k'] ?? []) < 120) {
            $a['k'][] = [$jetzt - (int) $a['b'], round($vl, 1), $soll === null ? null : round($soll, 1), $raum === null ? null : round($raum, 2)];
            $a['kt'] = $jetzt;
        }
        if (!empty($a['e'])) {
            if ($raum !== null) {
                $a['rmax'] = max((float) ($a['rmax'] ?? $raum), $raum);
                $a['rmin'] = min((float) ($a['rmin'] ?? $raum), $raum);
            }
            // Mehrverbrauch durch hoeheren Vorlauf: rund 2,5 % Strom je Kelvin ueber Soll (wie bei der Heizkurve)
            if ($soll !== null && $vl > $soll && $this->Hat('B_AktKompressorleistung')) {
                $a['kue'] += max(0, (float) $this->GetValue('B_AktKompressorleistung')) / 1000 * $dt / 3600 * 0.025 * ($vl - $soll);
            }
            if ($this->Hat('B_Zusatzheizer') && $this->GetValue('B_Zusatzheizer')) {
                $a['hsS'] += $dt;
                $a['khs'] += $this->NachlaufHeizstabKW() * $dt / 3600;
            }
            $a['max'] = max((float) ($a['max'] ?? $vl), $vl);
            if ($soll !== null) {
                $a['soll'] = $soll;
                $a['ue'] = max((float) ($a['ue'] ?? -99), $vl - $soll);
                if ($vl - $soll > 1) {
                    $a['ueS'] += $dt;
                }
                if ($a['erh'] === null && $vl >= $soll - 0.5) {
                    $a['erh'] = $jetzt - (int) $a['e'];
                }
            }
            if ($this->Hat('B_Kompressordrehzahl')) {
                $a['dz'] = max((int) $a['dz'], (int) $this->GetValue('B_Kompressordrehzahl'));
            }
            if ($this->Hat('B_AktKompressorleistung')) {
                $a['w'] = max((int) $a['w'], (int) $this->GetValue('B_AktKompressorleistung'));
            }
            if ($this->Hat('B_Zusatzheizer') && $this->GetValue('B_Zusatzheizer')) {
                $a['hs'] = 1;
            }
            if ($this->Hat('B_KompressorAktiv') && !$this->GetValue('B_KompressorAktiv')) {
                $a['aus'] = 1;
            }
            $art = $this->LaufArt();
            if ($art === 'ww') {
                return array_merge($changed, $this->NachlaufAbschliessen($st, $a, 'ww'));
            }
            if ($jetzt - (int) $a['e'] >= self::NACHLAUF_SEK) {
                return array_merge($changed, $this->NachlaufAbschliessen($st, $a, 'ok'));
            }
        }
        $st['akt'] = $a;
        $this->WriteAttributeString('Nachlauf', json_encode($st));
        return $changed;
    }

    /** Beobachtung in die Liste der letzten 7 Tage uebernehmen; Grund: ok (40 min beobachtet), ww oder abtau (vorzeitig beendet) */
    private function NachlaufAbschliessen(array $st, array $a, string $grund): array
    {
        $liste = array_values(array_filter($st['liste'] ?? [], fn (array $x): bool => (int) $x['e'] > time() - 7 * 86400));
        $liste[] = [
            'e'    => (int) $a['e'],
            'd'    => (int) round(((int) $a['e'] - (int) $a['b']) / 60),
            'beob' => (int) round(((int) $a['t'] - (int) $a['e']) / 60),
            'vor'  => round((float) $a['vor'], 1),
            'min'  => round((float) $a['min'], 1),
            'max'  => $a['max'] === null ? null : round((float) $a['max'], 1),
            'soll' => $a['soll'] === null ? null : round((float) $a['soll'], 1),
            'ue'   => $a['ue'] === null ? null : round((float) $a['ue'], 1),
            'ueM'  => (int) round((int) $a['ueS'] / 60),
            'erh'  => $a['erh'] === null ? null : (int) round((int) $a['erh'] / 60),
            'dz'   => (int) $a['dz'],
            'w'    => (int) $a['w'],
            'hs'   => (int) $a['hs'],
            'aus'  => (int) $a['aus'],
            'g'    => $grund,
            'rvor' => $a['rvor'] === null ? null : round((float) $a['rvor'], 2),
            'rmax' => $a['rmax'] === null ? null : round((float) $a['rmax'], 2),
            'rmin' => $a['rmin'] === null ? null : round((float) $a['rmin'], 2),
            'kue'  => round((float) $a['kue'], 3),
            'khs'  => round((float) $a['khs'], 3),
            'hsM'  => (int) round((int) $a['hsS'] / 60),
            'pe'   => $a['pe'],
            'k'    => $a['k'] ?? []
        ];
        // Verlaeufe nur fuer die letzten 10 Abtauvorgaenge behalten
        $n = count($liste);
        foreach ($liste as $i => $x) {
            if ($i < $n - 10) {
                unset($liste[$i]['k']);
            }
        }
        $this->WriteAttributeString('Nachlauf', json_encode(['akt' => null, 'liste' => array_slice($liste, -250)]));
        if ($a['ue'] !== null && $this->Hat('B_AbtauUeberschwingen')) {
            $this->SetValue('B_AbtauUeberschwingen', round(max(0, (float) $a['ue']), 1));
            return ['B_AbtauUeberschwingen'];
        }
        return [];
    }

    private function NachlaufFuerKachel(): array
    {
        $st = json_decode($this->ReadAttributeString('Nachlauf'), true) ?: [];
        $cop = $this->Hat('B_COP') ? (float) $this->GetValue('B_COP') : 0;
        return ['akt' => $st['akt'] ?? null, 'liste' => $st['liste'] ?? [], 'fenster' => self::NACHLAUF_SEK, 'pe' => $this->PreisStrom(), 'cop' => $cop > 1 ? $cop : 3.0,
            'raum' => count($this->AbgleichRooms()) > 0 ? 'fuehler' : ($this->Hat('T_HK1RaumtempRemote') && (float) $this->GetValue('T_HK1RaumtempRemote') > 0 ? 'remote' : '')];
    }

    /** Raum-Ist fuer die Uebersicht: Mittel der Raumfuehler aus dem Abgleich (mit Korrektur), sonst die Raumtemperatur am Thermostat */
    private function RaumFuerKachel(): ?array
    {
        $werte = [];
        $raeume = [];
        foreach ($this->AbgleichRooms() as $r) {
            $id = (int) $r['Variable'];
            $v = IPS_VariableExists($id) ? GetValue($id) : null;
            if (is_numeric($v) && (float) $v > 5 && (float) $v < 35) {
                $ist = (float) $v + (float) ($r['Offset'] ?? 0);
                $werte[] = $ist;
                // einzelne Raeume fuer das Obergeschoss der Anlagengrafik
                $raeume[] = ['name' => (string) ($r['Name'] ?? ''), 'ist' => round($ist, 1), 'soll' => round($this->RaumSoll($r), 1)];
            }
        }
        if ($werte) {
            // kurz nach einer Aenderung von Raum-Soll oder Heizkurve pendeln die Raeume noch: dann nicht als zu warm/kalt einfaerben
            $seit = $this->SollGeaendertSeit();
            $pendelt = $seit > 0 ? max(0, round($this->Einschwingzeit() - (time() - $seit) / 3600, 1)) : 0;
            return ['ist' => round(array_sum($werte) / count($werte), 1), 'n' => count($werte), 'quelle' => 'fuehler', 'raeume' => $raeume, 'pendelt' => $pendelt];
        }
        if ($this->Hat('T_HK1RaumtempRemote') && (float) $this->GetValue('T_HK1RaumtempRemote') > 5) {
            return ['ist' => round((float) $this->GetValue('T_HK1RaumtempRemote'), 1), 'n' => 1, 'quelle' => 'thermostat'];
        }
        return null;
    }

    /** Raumtemperatur: Mittel der Raumfuehler aus dem Abgleich, sonst die Raumtemperatur am Thermostat (remote) */
    private function NachlaufRaum(): ?float
    {
        $werte = [];
        foreach ($this->AbgleichRooms() as $r) {
            $v = GetValue((int) $r['Variable']);
            if (is_numeric($v) && (float) $v > 5 && (float) $v < 35) {
                $werte[] = (float) $v;
            }
        }
        if ($werte) {
            return array_sum($werte) / count($werte);
        }
        return $this->Hat('T_HK1RaumtempRemote') && (float) $this->GetValue('T_HK1RaumtempRemote') > 5 ? (float) $this->GetValue('T_HK1RaumtempRemote') : null;
    }

    /** Leistung des Heizstabs in kW aus seiner Begrenzung (mit laufendem Kompressor 0/3/6/9 kW, sonst 3/6/9 kW); ohne Angabe 3 kW */
    private function NachlaufHeizstabKW(): float
    {
        $komp = $this->Hat('B_KompressorAktiv') && $this->GetValue('B_KompressorAktiv');
        if ($komp && $this->Hat('B_HeizstabKompressor')) {
            $kw = [0, 3, 6, 9][(int) $this->GetValue('B_HeizstabKompressor')] ?? 0;
            if ($kw > 0) {
                return (float) $kw;
            }
        }
        if ($this->Hat('B_HeizstabLeistung')) {
            return (float) ([3, 6, 9][(int) $this->GetValue('B_HeizstabLeistung')] ?? 3);
        }
        return 3.0;
    }

    /** Abtauen laeuft oder ist weniger als 10 min her: Kaeltekreis und Temperaturen sind dann nicht im Gleichgewicht */
    private function AbtauRuhe(): bool
    {
        return time() < (int) $this->GetBuffer('AbtauBis');
    }

    /** Merkt die Ruhezeit nach dem Abtauen und zaehlt Abtauvorgaenge (Beginn = Wechsel auf "Abtauen", Ende = Wechsel weg davon) */
    private function AbtauMerken(): array
    {
        $akt = $this->Hat('B_KompressorAktivitaet') ? mb_strtolower((string) $this->GetValue('B_KompressorAktivitaet')) : '';
        $laeuft = preg_match('/abtau|defrost|enteis/', $akt) || ($this->Hat('B_ManuelleEnteisung') && $this->GetValue('B_ManuelleEnteisung'));
        if ($laeuft) {
            $this->SetBuffer('AbtauBis', (string) (time() + 600));
        }
        $changed = $this->AbtauTagWechsel();
        $st = json_decode($this->ReadAttributeString('Abtau'), true) ?: [];
        if ($laeuft === !empty($st['laeuft'])) {
            return $changed;
        }
        if ($laeuft) {
            $st['beginn'] = time();
            foreach (['B_AbtauHeute', 'B_AbtauGesamt'] as $ident) {
                if ($this->Hat($ident)) {
                    $this->SetValue($ident, $this->GetValue($ident) + 1);
                    $changed[] = $ident;
                }
            }
        } elseif (!empty($st['beginn']) && $this->Hat('B_AbtauDauer')) {
            $dauer = time() - (int) $st['beginn'];
            // laenger als 1 h: Beginn verpasst (z. B. Symcon war aus) – keine Dauer anzeigen
            if ($dauer > 0 && $dauer <= 3600) {
                $this->SetValue('B_AbtauDauer', max(1, (int) round($dauer / 60)));
                $changed[] = 'B_AbtauDauer';
            }
        }
        $st['laeuft'] = $laeuft;
        $this->WriteAttributeString('Abtau', json_encode($st));
        return $changed;
    }

    /** Um Mitternacht: Zaehler "heute" wird zu "gestern" und beginnt bei 0 */
    private function AbtauTagWechsel(): array
    {
        $st = json_decode($this->ReadAttributeString('Abtau'), true) ?: [];
        $heute = date('Y-m-d');
        if (($st['tag'] ?? '') === $heute) {
            return [];
        }
        $changed = [];
        if (isset($st['tag']) && $this->Hat('B_AbtauHeute')) {
            if ($this->Hat('B_AbtauGestern')) {
                // nur wenn der letzte Zaehltag wirklich gestern war, sonst gab es gestern keine Zaehlung
                $this->SetValue('B_AbtauGestern', $st['tag'] === date('Y-m-d', strtotime('-1 day')) ? (int) $this->GetValue('B_AbtauHeute') : 0);
                $changed[] = 'B_AbtauGestern';
            }
            $this->SetValue('B_AbtauHeute', 0);
            $changed[] = 'B_AbtauHeute';
        }
        $st['tag'] = $heute;
        $this->WriteAttributeString('Abtau', json_encode($st));
        return $changed;
    }

    /**
     * Kompressor laeuft seit mindestens 10 Minuten: erst dann sind Leistung, Spreizung und COP aussagekraeftig
     * (Anlaufphase: Verdichter, Waermetauscher und Wasser noch nicht im Gleichgewicht).
     */
    private function Eingeschwungen(): bool
    {
        if (!$this->Hat('B_KompressorAktiv') || !$this->GetValue('B_KompressorAktiv') || $this->AbtauRuhe()) {
            return false;
        }
        $id = $this->GetIDForIdent('B_KompressorAktiv');
        // Startzeit = letzte Aenderung der Variable "Kompressor aktiv" (uebersteht Modul-Updates und Neustarts)
        return time() - (int) IPS_GetVariable($id)['VariableChanged'] >= 600;
    }

    /** Aktueller COP = thermische Leistung (hppower, kW) / elektrische Leistung (hpcurrpower, W). Anlauf und Abtauen: 0. */
    private function CalculateCOPNow(): array
    {
        foreach (['B_COPAktuell', 'B_Kompressorleistung', 'B_AktKompressorleistung', 'B_KompressorAktiv'] as $ident) {
            if (!$this->Hat($ident)) {
                return [];
            }
        }
        $thermal = (float) $this->GetValue('B_Kompressorleistung') * 1000;
        $electric = (float) $this->GetValue('B_AktKompressorleistung');
        $activity = $this->Hat('B_KompressorAktivitaet') ? mb_strtolower((string) $this->GetValue('B_KompressorAktivitaet')) : '';
        $cop = 0.0;
        if ($this->Eingeschwungen() && $electric > 50 && $thermal > 0 && !preg_match('/abtau|defrost/', $activity)) {
            $cop = round($thermal / $electric, 2);
        }
        $this->SetValue('B_COPAktuell', $cop);
        return array_merge(['B_COPAktuell'], $this->ExternLeistung());
    }

    /**
     * Arbeitszahl der letzten Stunde aus Zaehlerstaenden statt aus Momentanwerten: EMS-ESP meldet die Waermeleistung (hppower)
     * nur in ganzen kW, der Momentan-COP schwankt dadurch um bis zu ±25 %. Waerme: Waermezaehler (0,01 kWh).
     * Strom: externe Zaehler (Innen- + Aussenmodul), sonst der Stromzaehler der Waermepumpe (metertotal, 0,01 kWh); liefert er nur
     * ganze kWh, die ueber die Zeit aufsummierte Stromaufnahme des Kompressors. Nach Neustart/Update Startwert aus dem Archiv.
     * Abtauen, Anlauf und Pausen sind ehrlich enthalten. 0 = zu wenig Betrieb in der Stunde.
     */
    private function CalculateCOPStunde(): array
    {
        if (!$this->Hat('B_COPStunde')) {
            return [];
        }
        $jetzt = time();
        $heat = $this->Hat('B_GesamtEnergie') ? (float) $this->GetValue('B_GesamtEnergie')
            : ($this->Hat('B_HeizenEnergie') ? (float) $this->GetValue('B_HeizenEnergie') + ($this->Hat('B_WWKEnergie') ? (float) $this->GetValue('B_WWKEnergie') : 0.0) : null);
        if ($heat === null || $heat <= 0) {
            return $this->COPStundeSetzen(0.0, 'keine Wärmezähler');
        }
        // Strom, Reserve: Integral der Kompressor-Stromaufnahme (W -> kWh), falls der Zaehler nur ganze kWh liefert
        $integ = json_decode($this->GetBuffer('COPIntegral'), true) ?: ['t' => $jetzt, 'p' => 0.0, 'e' => 0.0];
        $p = $this->Hat('B_AktKompressorleistung') ? max(0.0, (float) $this->GetValue('B_AktKompressorleistung')) : 0.0;
        $dt = min(300, max(0, $jetzt - (int) $integ['t']));   // Luecken > 5 min nicht hochrechnen
        $integ = ['t' => $jetzt, 'p' => $p, 'e' => (float) $integ['e'] + ($integ['p'] + $p) / 2 * $dt / 3600000];
        $this->SetBuffer('COPIntegral', json_encode($integ));
        // Strom: externe Zaehler, sonst der Stromzaehler der Waermepumpe (metertotal, 0,01 kWh)
        $extern = $this->ReadPropertyInteger('PowerSource') === 1 && count($this->Zaehler()) > 0;
        if ($extern) {
            $x = $this->ExternSummen();
            $el = ($x['innen'] ?? 0.0) + ($x['aussen'] ?? 0.0);
        } else {
            $el = $this->Hat('B_GesamtVerbrauch') ? (float) $this->GetValue('B_GesamtVerbrauch') : 0.0;
        }
        // Stuetzstellen hoechstens jede Minute, 75 Minuten aufheben
        $verlauf = json_decode($this->GetBuffer('COPVerlauf'), true) ?: [];
        if (($verlauf[0]['x'] ?? $extern) !== $extern) {
            $verlauf = [];   // Stromquelle umgestellt
        }
        $letzte = end($verlauf);
        if (!$letzte || $jetzt - $letzte['t'] >= 60) {
            $verlauf[] = ['t' => $jetzt, 'w' => $heat, 'e' => $el, 'i' => $integ['e'], 'x' => $extern];
        }
        $verlauf = array_values(array_filter($verlauf, static fn ($v) => $jetzt - $v['t'] <= 4500));
        // Nach Neustart oder Modul-Update ist der Puffer leer: Stand von vor einer Stunde aus dem Archiv holen (hoechstens alle 5 min versuchen)
        if (!$extern && ($verlauf[0]['t'] ?? $jetzt) > $jetzt - 2700 && $jetzt - (int) $this->GetBuffer('COPArchivVersuch') >= 300) {
            $this->SetBuffer('COPArchivVersuch', (string) $jetzt);
            $alt = $this->COPArchivStand($jetzt - 3600);
            if ($alt !== null) {
                array_unshift($verlauf, ['t' => $jetzt - 3600, 'w' => $alt[0], 'e' => $alt[1], 'i' => null, 'x' => false]);
            }
        }
        $this->SetBuffer('COPVerlauf', json_encode($verlauf));
        // aelteste Stuetzstelle, die mindestens 45 Minuten zurueckliegt (bevorzugt rund 60 Minuten)
        $basis = null;
        foreach ($verlauf as $v) {
            if ($jetzt - $v['t'] >= 2700) {
                $basis = $v;
                if ($jetzt - $v['t'] <= 3700) {
                    break;
                }
            }
        }
        if ($basis === null) {
            $rest = max(1, (int) ceil((2700 - ($jetzt - (int) ($verlauf[0]['t'] ?? $jetzt))) / 60));
            return $this->COPStundeSetzen(0.0, 'sammelt Zählerstände, noch ' . $rest . ' min');
        }
        $dW = $heat - $basis['w'];
        $dE = $el - $basis['e'];
        // Zaehler nur in ganzen kWh (aeltere Firmware): dann das Integral der Stromaufnahme, sofern vorhanden
        $ganz = !$extern && fmod($el, 1.0) == 0.0 && fmod((float) $basis['e'], 1.0) == 0.0;
        if ($ganz && $basis['i'] !== null) {
            $dE = $integ['e'] - (float) $basis['i'];
        }
        $this->SendDebug('AZ letzte Stunde', sprintf('Wärme %.2f kWh, Strom %.2f kWh über %d min', $dW, $dE, intdiv($jetzt - $basis['t'], 60)), 0);
        // mindestens 0,1 kWh Strom, sonst lief die Waermepumpe kaum; Zaehlertausch/Spruenge verwerfen
        if ($dE < 0.1) {
            return $this->COPStundeSetzen(0.0, 'Wärmepumpe lief in der letzten Stunde kaum');
        }
        if ($dW <= 0 || $dW / $dE > 10) {
            return $this->COPStundeSetzen(0.0, $dW <= 0 ? 'Wärmezähler hat sich nicht verändert' : 'Zählerstände unplausibel');
        }
        return $this->COPStundeSetzen(round($dW / $dE, 2), '');
    }

    /** Setzt die Arbeitszahl der letzten Stunde und merkt den Grund, wenn es keine gibt (fuer die Kachel) */
    private function COPStundeSetzen(float $cop, string $grund): array
    {
        $this->SetBuffer('COPGrund', $grund);
        if ($this->GetValue('B_COPStunde') == $cop) {
            return [];
        }
        $this->SetValue('B_COPStunde', $cop);
        return ['B_COPStunde'];
    }

    /** Waerme- und Stromzaehler zu einem frueheren Zeitpunkt aus dem Symcon-Archiv (beide muessen geloggt sein) */
    private function COPArchivStand(int $zeit): ?array
    {
        $w = $this->EigeneID('B_GesamtEnergie');
        $e = $this->EigeneID('B_GesamtVerbrauch');
        if (!$this->Geloggt($w) || !$this->Geloggt($e)) {
            return null;
        }
        $a = $this->Archiv();
        $stand = [];
        foreach ([$w, $e] as $var) {
            // neuester geloggter Wert bis zum Zeitpunkt = Zaehlerstand zu diesem Zeitpunkt
            $r = @AC_GetLoggedValues($a, $var, 0, $zeit, 1);
            if (!is_array($r) || !$r || $zeit - (int) $r[0]['TimeStamp'] > 86400) {
                return null;
            }
            $stand[] = (float) $r[0]['Value'];
        }
        return $stand;
    }

    /** Konfigurierte Raeume mit gueltiger Temperaturvariable */
    private function AbgleichRooms(): array
    {
        $rooms = json_decode($this->ReadPropertyString('Rooms'), true) ?: [];
        return array_values(array_filter($rooms, static fn ($r): bool => ($r['Variable'] ?? 0) > 0 && IPS_VariableExists((int) $r['Variable'])));
    }

    /** Stunden nach einer Aenderung, die nicht zaehlen: Fussbodenheizung reagiert traege (Estrich), Heizkoerper schneller */
    private function Einschwingzeit(): int
    {
        $typ = $this->Hat('T_HK1Heizungstyp') ? (int) $this->GetValue('T_HK1Heizungstyp') : 1;
        return $typ === 3 ? 24 : self::ABGLEICH_EINSCHWINGEN;
    }

    /** Sollwert eines Raums: eigener Wert oder, wenn leer bzw. 0, der Raumsollwert der Heizung (HK1) */
    private function RaumSoll(array $room): float
    {
        $eigen = (float) ($room['Target'] ?? 0);
        if ($eigen > 0) {
            return $eigen;
        }
        return $this->Hat('T_HK1GewaehltRaumTemp') ? (float) $this->GetValue('T_HK1GewaehltRaumTemp') : 20.5;
    }

    /** Laeuft gerade eine Absenkung? Nur im Automatikbetrieb (Zeitprogramm): gewaehltes Raum-Soll unter dem Komfort-Soll */
    private function Absenkung(): bool
    {
        return self::AbsenkungPruefen(fn (string $ident) => $this->Hat($ident) ? $this->GetValue($ident) : null);
    }

    private static function AbsenkungPruefen(callable $wert): bool
    {
        $modus = $wert('T_HK1Betriebsart');
        if ($modus === null || (int) $modus !== 2 || $wert('T_HK1Komforttemperatur') === null || $wert('T_HK1GewaehltRaumTemp') === null) {
            return false;
        }
        $komfort = (float) $wert('T_HK1Komforttemperatur');
        $gewaehlt = (float) $wert('T_HK1GewaehltRaumTemp');
        return $komfort >= 5 && $gewaehlt >= 5 && $gewaehlt < $komfort - 0.2;
    }

    /** Heizkurve (Auslegung, Fusspunkt, Anhebung): aendert sie sich, beginnt die Messung neu */
    private function AbgleichKurve(): string
    {
        $teile = [];
        foreach (['T_HK1Auslegungstemperatur', 'T_HK1Fusspunkt', 'T_HK1Temperaturanhebung'] as $ident) {
            $teile[] = $this->Hat($ident) ? (string) $this->GetValue($ident) : '-';
        }
        // Raum-Soll der Heizung verschiebt die Heizkurve -> eine Aenderung startet die Messung ebenfalls neu
        // (Manuell: manuelle Temperatur, Automatik: Komforttemperatur; die Absenkung im Zeitprogramm zaehlt nicht als Aenderung)
        $modus = $this->Hat('T_HK1Betriebsart') ? $this->GetValue('T_HK1Betriebsart') : null;
        $soll = match ($modus) { 1 => 'T_HK1ManuelleTemp', 2 => 'T_HK1Komforttemperatur', default => 'T_HK1GewaehltRaumTemp' };
        $teile[] = $this->Hat($soll) ? (string) round((float) $this->GetValue($soll), 1) : '-';
        return implode('/', $teile);
    }

    /** Nur in der Heizzeit messen: nicht aus, nicht Sommer, nicht abwesend/Urlaub */
    private function AbgleichHeizzeit(): bool
    {
        return self::HeizzeitPruefen(fn (string $ident) => $this->Hat($ident) ? $this->GetValue($ident) : null);
    }

    /** Heizzeit anhand eines Wertelieferanten (aktuelle Werte oder ein Zeitpunkt aus dem Archiv) */
    private static function HeizzeitPruefen(callable $wert): bool
    {
        $modus = $wert('T_HK1Betriebsart');
        if (($modus !== null && (int) $modus === 0) || !empty($wert('T_Abwesend')) || !empty($wert('T_HK1Urlaubsmodus'))) {
            return false;
        }
        if (str_contains(mb_strtolower((string) $wert('T_HK1Sommerbetrieb')), 'sommer')) {
            return false;
        }
        $aussen = $wert('T_GedaempfteAussen') ?? $wert('B_Aussentemperatur');
        $grenze = $wert('T_HK1Sommertemperatur');
        return $aussen === null || $grenze === null || (float) $aussen < (float) $grenze;
    }

    private function AbgleichAuswertung(): array
    {
        $rooms = $this->AbgleichRooms();
        if (!$rooms) {
            return ['status' => 'keine'];
        }
        $data = $this->AbgleichArchivDaten() ?? (json_decode($this->ReadAttributeString('Abgleich'), true) ?: []);
        if (($data['v'] ?? 1) < 3) {
            $data = [];   // Messung aus aelterer Version: wird beim naechsten Messtakt verworfen, schon jetzt nicht mehr anzeigen
        }
        $n = (int) ($data['n'] ?? 0);
        $stunden = round($n * self::ABGLEICH_TAKT / 3600, 1);
        $ziel = max(12, $this->ReadPropertyInteger('BalanceHours'));
        $result = [
            'status'  => $stunden >= $ziel ? 'fertig' : ($n > 0 ? 'misst' : 'wartet'),
            'pause'   => !empty($data['pause']),
            'absenkung' => !empty($data['absenkung']),
            'einschwingen' => !empty($data['einschwingen']) ? max(0, round($this->Einschwingzeit() - (time() - (int) $data['start']) / 3600, 1)) : 0,
            'einschwingzeit' => $this->Einschwingzeit(),
            'stunden' => $stunden,
            'ziel'    => $ziel,
            'seit'    => $data['start'] ?? null,
            'aussen'  => $n > 0 ? round($data['aussen'] / $n, 1) : null,
            'quelle'  => $data['quelle'] ?? 'eigen',
            'von'     => $data['von'] ?? null,
            'heizungSoll' => $this->Hat('T_HK1GewaehltRaumTemp') ? round((float) $this->GetValue('T_HK1GewaehltRaumTemp'), 1) : null,
            'raeume'  => [],
            'verlauf' => array_reverse(array_slice(json_decode($this->ReadAttributeString('AbgleichLog'), true) ?: [], -10)),
        ];
        $letzte = json_decode($this->ReadAttributeString('AbgleichLetzte'), true) ?: [];
        if (isset($letzte['t'])) {
            $erledigt = array_filter(json_decode($this->ReadAttributeString('AbgleichLog'), true) ?: [], static fn ($l) => $l['t'] >= $letzte['t']);
            $offen = [];
            if (($letzte['kurve']['richtung'] ?? 0) !== 0 && !array_filter($erledigt, static fn ($l) => $l['art'] === 'kurve')) {
                $offen[] = 'kurve';
            }
            foreach ($letzte['raeume'] as $r) {
                if (($r['stufe'] ?? 0) > 0 && !array_filter($erledigt, static fn ($l) => ($l['var'] ?? 0) === $r['var'])) {
                    $offen[] = (int) $r['var'];
                }
            }
            $letzte['offen'] = $offen;
            $result['letzte'] = $letzte;
        }
        $ref = null;
        foreach ($rooms as $room) {
            $r = $data['raeume'][(string) $room['Variable']] ?? null;
            $ist = $r && $r['n'] > 0 ? round($r['summe'] / $r['n'], 2) : null;
            // Soll: Mittel der Messung, sonst aktueller Wert (eigener Wert oder Raumsoll der Heizung)
            $soll = $r && $r['n'] > 0 && isset($r['soll']) ? round($r['soll'] / $r['n'], 2) : $this->RaumSoll($room);
            $abw = $r && $r['n'] > 0 ? round(isset($r['abw']) ? $r['abw'] / $r['n'] : $ist - $soll, 2) : null;
            $id = (int) $room['Variable'];
            $eintrag = ['name' => (string) ($room['Name'] ?? ''), 'var' => $id, 'ist' => $ist, 'soll' => $soll, 'abw' => $abw, 'sollHeizung' => (float) ($room['Target'] ?? 0) <= 0,
                'aktuell' => round((float) GetValue($id) + (float) ($room['Offset'] ?? 0), 1), 'ausfall' => time() - (int) IPS_GetVariable($id)['VariableUpdated'] > self::ABGLEICH_MAX_ALTER * 3600];
            if ($eintrag['abw'] !== null && ($ref === null || $eintrag['abw'] < $result['raeume'][$ref]['abw'])) {
                $ref = count($result['raeume']);
            }
            $result['raeume'][] = $eintrag;
        }
        if ($ref === null) {
            return $result;
        }
        $refAbw = $result['raeume'][$ref]['abw'];
        // Raeume: relativ zum kaeltesten Raum (Referenzraum) bewerten
        foreach ($result['raeume'] as $i => &$raum) {
            if ($raum['abw'] === null) {
                $raum['empf'] = 'keine Messwerte';
                $raum['stufe'] = 0;
            } elseif ($i === $ref) {
                $raum['empf'] = 'Referenzraum – Ventil ganz offen lassen';
                $raum['stufe'] = 0;
                $raum['ref'] = true;
            } else {
                $rel = $raum['abw'] - $refAbw;
                $raum['stufe'] = $rel > 2 ? 2 : ($rel > 1 ? 1 : 0);
                $raum['empf'] = $raum['stufe'] === 2 ? 'deutlich zu warm – Voreinstellung zwei Stufen zu'
                    : ($raum['stufe'] === 1 ? 'zu warm – Voreinstellung eine Stufe zu' : 'passt');
            }
        }
        unset($raum);
        // Heizkurve: kaeltester Raum soll gerade so sein Soll erreichen
        $ausl = $this->Hat('T_HK1Auslegungstemperatur') ? (float) $this->GetValue('T_HK1Auslegungstemperatur') : null;
        $name = $result['raeume'][$ref]['name'];
        if ($refAbw < -0.5) {
            $result['kurve'] = ['richtung' => 1, 'text' => str_replace('.', ',', sprintf('Heizkurve anheben – %s erreicht sein Soll nicht (%+.1f K)', $name, $refAbw))];
        } elseif ($refAbw > 0.5) {
            $result['kurve'] = ['richtung' => -1, 'text' => str_replace('.', ',', sprintf('Heizkurve absenken – auch der kälteste Raum %s ist zu warm (%+.1f K)', $name, $refAbw))];
        } else {
            $result['kurve'] = ['richtung' => 0, 'text' => str_replace('.', ',', sprintf('Heizkurve passt – kältester Raum %s liegt bei %+.1f K', $name, $refAbw))];
        }
        if ($ausl !== null && $result['kurve']['richtung'] !== 0) {
            $result['kurve']['vorschlag'] = sprintf('Auslegungstemperatur %s → %s °C', round($ausl), round($ausl) + $result['kurve']['richtung']);
        }
        return $result;
    }

    // =========================================================================
    // Externe Stromzaehler, Bilanz und Ersparnis
    // =========================================================================

    /** Viertelstuendlich: Energie- und Kostenbilanz fortschreiben */
    public function BilanzTick(): void
    {
        $changed = array_merge($this->ExternStaende(), $this->ExternLeistung());
        $this->SpreizungSammeln();
        $this->SzTick();
        $b = json_decode($this->ReadAttributeString('Bilanz'), true) ?: [];
        $jetzt = $this->Zaehlerstaende();
        // Die Viertelstunde, die gerade zu Ende ging, gehoert zum Tag ihres Beginns (Lauf um 00:00:20 -> Vortag)
        $heute = date('Y-m-d', time() - 60);
        $this->BilanzTimerSetzen();

        // Heizkurve geaendert (Thermostat, Kachel, Skript)? -> im Verlauf vermerken
        // Nur die Kurve selbst zaehlt: Raum-Soll und Betriebsart (Auto/Manuell) sind Komfort, keine Optimierung –
        // sie stehen als Raumsoll-Aenderung im Ergebnis, starten die Auswertung aber nicht neu
        $kurve = $this->KurvenWerte();
        if ($kurve !== null) {
            // JSON macht aus 45.0 eine 45 -> als Zahlen vergleichen
            if (isset($b['kurve3']) && array_map('floatval', (array) $b['kurve3']) !== $kurve) {
                $this->AbgleichLog(['art' => 'kurve', 'text' => 'Heizkurve geändert (Auslegung / Fußpunkt / Anhebung: '
                    . implode(' / ', array_map(static fn ($v) => str_replace('.', ',', (string) $v), $kurve)) . ')']);
            }
            $b['kurve3'] = $kurve;
        }
        $b['kurve'] = $this->AbgleichKurve();
        // Spreizung TC3/TC0 geaendert? -> ebenfalls im Verlauf (wirkt auf den Stromverbrauch, nicht auf den Raumabgleich)
        if ($this->Hat('B_TempDiffHeizen')) {
            $spreizung = (float) $this->GetValue('B_TempDiffHeizen');
            if (isset($b['spreizung']) && abs($b['spreizung'] - $spreizung) >= 0.1) {
                $this->AbgleichLog(['art' => 'spreizung', 'text' => sprintf('Spreizung TC3/TC0 %s → %s K',
                    number_format($b['spreizung'], 1, ',', ''), number_format($spreizung, 1, ',', ''))]);
            }
            $b['spreizung'] = $spreizung;
        }

        $letzt = $b['letzt'] ?? null;
        $b['letzt'] = $jetzt;
        // Preis zu Beginn der naechsten Viertelstunde merken: Bei Tarifen mit Zeitfenstern gilt fuer die ganze
        // Viertelstunde der Preis ihres Beginns, nicht der nach einem Fensterwechsel an ihrem Ende
        $b['letzt']['pe'] = $this->PreisStrom();
        $poL = $this->PreisOelJeLiter();
        $tage = json_decode($this->ReadAttributeString('Tage'), true) ?: [];
        $tag = $tage[$heute] ?? ['wh' => 0.0, 'eh' => 0.0, 'w' => 0.0, 'e' => 0.0, 'kwp' => 0.0, 'koel' => 0.0, 'ta' => 0.0, 'tn' => 0];
        // Raumsoll mitschreiben: eine Absenkung spart auch Strom, ist aber keine Optimierung der Anlage
        if ($this->Hat('T_HK1GewaehltRaumTemp')) {
            $tag['rs'] = ($tag['rs'] ?? 0.0) + (float) $this->GetValue('T_HK1GewaehltRaumTemp');
            $tag['rn'] = ($tag['rn'] ?? 0) + 1;
        }
        // Tagestiefstpreis Heizoel (fuer den Kauf zum guenstigsten Zeitpunkt)
        if ($poL !== null && $poL > 0) {
            $tag['olmin'] = isset($tag['olmin']) ? min($tag['olmin'], $poL) : $poL;
        }
        // Aussentemperatur fuer die Gradtage
        $aussen = $this->Hat('B_Aussentemperatur') ? (float) $this->GetValue('B_Aussentemperatur') : null;
        if ($aussen !== null) {
            $tag['ta'] += $aussen;
            $tag['tn']++;
        }
        // Diagnose der letzten Viertelstunde (wird in der Ersparnis-Ansicht angezeigt)
        $diag = ['t' => time(), 'status' => 'ok', 'text' => ''];
        $preisWarnung = $this->PreisWarnungen();
        if ($this->PreisStrom() === null || $this->PreisOelJeKWh() === null) {
            $diag = ['t' => time(), 'status' => 'preise', 'text' => 'Preisvariable fehlt oder existiert nicht mehr'];
        } elseif ($preisWarnung) {
            // mit falschem Preis lieber gar nicht rechnen als falsch
            $diag = ['t' => time(), 'status' => 'preise', 'text' => implode(' ', $preisWarnung)];
        } elseif ($jetzt['heat'] === null) {
            $diag = ['t' => time(), 'status' => 'daten', 'text' => 'keine Wärmezähler von EMS-ESP (Energie Heizen / WWK Energie)'];
        } elseif ($jetzt['el'] === null) {
            $diag = ['t' => time(), 'status' => 'daten', 'text' => 'kein Stromzähler (EMS-ESP oder externe Zähler)'];
        } elseif ($letzt === null || $letzt['heat'] === null || $letzt['el'] === null) {
            $diag = ['t' => time(), 'status' => 'start', 'text' => 'erster Zählerstand gemerkt – ab der nächsten Viertelstunde wird gerechnet'];
        } elseif (($letzt['extern'] ?? false) !== $jetzt['extern']) {
            $diag = ['t' => time(), 'status' => 'start', 'text' => 'Stromquelle umgestellt – neuer Startwert gemerkt'];
            $letzt = null;
        }
        if ($letzt !== null && $jetzt['heat'] !== null && $jetzt['el'] !== null && $letzt['heat'] !== null && $letzt['el'] !== null) {
            $d = fn (string $k) => ($jetzt[$k] ?? null) !== null && ($letzt[$k] ?? null) !== null ? $jetzt[$k] - $letzt[$k] : 0.0;
            $dHeat = $d('heat');
            $dHeatH = $d('heatH');
            $dEl = $d('el');
            $diag['waerme'] = round($dHeat, 3);
            $diag['strom'] = round($dEl, 3);
            // Zaehlertausch, Neustart oder unplausibler Sprung: diese Viertelstunde verwerfen
            if ($dHeat < 0 || $dEl < 0 || $dHeat > 100 || $dEl > 30) {
                $this->SendDebug('Bilanz', 'Sprung verworfen: Wärme ' . $dHeat . ' kWh, Strom ' . $dEl . ' kWh', 0);
                $diag['status'] = 'sprung';
                if ($jetzt['extern'] && $dEl > 30) {
                    $diag['text'] = sprintf('Stromzähler springt um %s kWh in 15 Minuten – unmöglich für eine Wärmepumpe. Liefert der Zähler Wh? Dann bei den externen Zählern die Einheit „Wh“ wählen.', number_format($dEl, 0, ',', '.'));
                } elseif ($dEl < 0 || $dHeat < 0) {
                    $diag['text'] = 'Zählerstand ist kleiner geworden (Zählertausch, Neustart oder Tageszähler?) – diese Viertelstunde wird übersprungen';
                } else {
                    $diag['text'] = sprintf('unplausibler Sprung (Wärme %s kWh, Strom %s kWh) – übersprungen', number_format($dHeat, 1, ',', '.'), number_format($dEl, 1, ',', '.'));
                }
            } else {
                if ($jetzt['extern'] && $dEl > 0 && $dEl < 0.001 && $d('elInt') > 0.05) {
                    $diag['status'] = 'einheit';
                    $diag['text'] = 'Externer Zähler wächst kaum, die Wärmepumpe meldet aber Verbrauch – ist die Einheit „Wh“ gewählt, obwohl der Zähler kWh liefert?';
                }
                // Strom fuers Kuehlen abziehen (die Oelheizung konnte nicht kuehlen); bei externen Zaehlern anteilig
                $dElInt = $d('elInt');
                $faktor = $jetzt['extern'] && $dElInt > 0 ? $dEl / $dElInt : 1.0;
                $dElVergleich = max(0.0, $dEl - $d('elCool') * $faktor);
                // Heizstrom (fuer die Wirkung der Optimierungen): interner Anteil Heizen, auf den gemessenen Strom hochgerechnet
                // Ohne Heiz-Stromzaehler ueber den Waermeanteil. Fuer die Auswertung zaehlen zusaetzlich die Tagessummen
                // (hE/hI/hH): Zaehler mit 1 kWh Aufloesung springen nur in manchen Viertelstunden – das Verhaeltnis je
                // Viertelstunde waere dann 0 oder 1, erst ueber den Tag gemittelt stimmt es.
                $hatH = ($jetzt['elIntH'] ?? null) !== null && ($letzt['elIntH'] ?? null) !== null;
                $dElH = $hatH && $dElInt > 0 ? $dEl * min(1.0, max(0.0, $d('elIntH')) / $dElInt) : ($dHeat > 0 ? $dEl * $dHeatH / $dHeat : 0.0);
                $pe = $this->PreisStrom() === null ? null : ($letzt['pe'] ?? $this->PreisStrom());
                $po = $this->PreisOelJeKWh();
                $kWP = $pe !== null ? $dElVergleich * $pe : 0.0;
                // zurueckhaltend: Waerme um den Sicherheitsabschlag kleiner ansetzen
                $dHeatV = $dHeat * (1 - min(50, max(0, $this->ReadPropertyFloat('HeatSafety'))) / 100);
                $liter = $dHeatV / max(0.3, $this->ReadPropertyFloat('OilEfficiency') / 100) / max(1.0, $this->ReadPropertyFloat('OilCalorific'));
                if ($po === null) {
                    $kOel = 0.0;
                } elseif ($this->ReadPropertyInteger('OilPurchaseMode') === 1) {
                    $tage[$heute] = $tag;   // heutiger Tiefstpreis zaehlt mit
                    $kOel = $this->TankEntnahme($liter, $tage, $b);
                } else {
                    $kOel = $liter * $poL;
                }
                $tag['w'] += $dHeat;
                $tag['wh'] += $dHeatH;
                $tag['e'] += $dElVergleich;
                $tag['eh'] += $dElH;
                if ($hatH) {
                    $tag['hE'] = ($tag['hE'] ?? 0.0) + $dEl;
                    $tag['hI'] = ($tag['hI'] ?? 0.0) + $dElInt;
                    $tag['hH'] = ($tag['hH'] ?? 0.0) + max(0.0, $d('elIntH'));
                    $tag['hn'] = ($tag['hn'] ?? 0) + 1;
                }
                if ($pe !== null && $po !== null && !$preisWarnung) {
                    $tag['kwp'] += $kWP;
                    $tag['koel'] += $kOel;
                    $tag['wv'] = ($tag['wv'] ?? 0.0) + $dHeatV;
                    $tag['l'] = ($tag['l'] ?? 0.0) + $liter;
                    $tag['ev'] = ($tag['ev'] ?? 0.0) + $dElVergleich;
                    $tag['wb'] = ($tag['wb'] ?? 0.0) + $dHeat;
                    $b['kwp'] = ($b['kwp'] ?? 0.0) + $kWP;
                    $b['koel'] = ($b['koel'] ?? 0.0) + $kOel;
                    $b['wb'] = ($b['wb'] ?? 0.0) + $dHeat;
                    $b['wv'] = ($b['wv'] ?? 0.0) + $dHeatV;
                    $b['l'] = ($b['l'] ?? 0.0) + $liter;
                    $b['ev'] = ($b['ev'] ?? 0.0) + $dElVergleich;
                    $b['seit'] ??= time();
                }
            }
        }
        $b['diag'] = $diag;
        $tage[$heute] = $tag;
        ksort($tage);
        $tage = array_slice($tage, -800, null, true);
        $this->WriteAttributeString('Tage', json_encode($tage));
        $this->WriteAttributeString('Bilanz', json_encode($b));

        if ($this->Hat('S_ErsparnisGesamt')) {
            $jahr = date('Y');
            $ej = 0.0;
            foreach ($tage as $datum => $t) {
                if (str_starts_with($datum, $jahr)) {
                    $ej += $t['koel'] - $t['kwp'];
                }
            }
            $this->SetValue('S_KostenWP', round($b['kwp'] ?? 0, 2));
            $this->SetValue('S_KostenOel', round($b['koel'] ?? 0, 2));
            $this->SetValue('S_ErsparnisGesamt', round(($b['koel'] ?? 0) - ($b['kwp'] ?? 0), 2));
            $this->SetValue('S_ErsparnisJahr', round($ej, 2));
            $this->SetValue('S_ErsparnisHeute', round($tag['koel'] - $tag['kwp'], 2));
            $opt = $this->Optimierung($tage);
            $this->SetValue('S_ErsparnisOptimierung', round($opt['euro'] ?? 0, 2));
            $this->SetValue('S_OptimierungProzent', round($opt['prozent'] ?? 0, 1));
            $changed = array_merge($changed, ['S_KostenWP', 'S_KostenOel', 'S_ErsparnisGesamt', 'S_ErsparnisJahr', 'S_ErsparnisHeute', 'S_ErsparnisOptimierung', 'S_OptimierungProzent']);
        }
        $this->PushValues($changed);
        $this->UpdateVisualizationValue(json_encode(['__sp' => $this->SparAuswertung(), '__sz' => $this->SpreizungAuswertung(), '__szl' => $this->SzAuswertung()], JSON_UNESCAPED_UNICODE));
    }

    // =========================================================================
    // Spreizung lernen (nur Vorschlaege): Wechselversuch zwischen bisheriger Spreizung und einem Nachbarwert 0,5 K daneben.
    // Verglichen wird nur innerhalb gleicher Aussentemperatur (2-K-Bereiche), damit das Wetter nicht entscheidet.
    // =========================================================================
    private const SZ_SCHRITT = 0.5;
    private const SZ_MIN_H = 12.0;      // verglichene Stunden, ab denen ein deutlicher Unterschied zaehlt
    private const SZ_GLEICH_H = 36.0;   // verglichene Stunden, ab denen "kein messbarer Unterschied" gilt
    private const SZ_SCHWELLE = 0.03;   // 3 % Arbeitszahl – darunter liegt es in der Messgenauigkeit
    private const SZ_FRISCH = 120;    // s: so frisch muss der gemessene PC0-Durchfluss sein
    private const SZ_AZ_MAX = 9.0;    // hoechste glaubwuerdige Arbeitszahl eines Moments

    private function SzGrenzen(): array
    {
        $fbh = $this->Hat('T_HK1Heizungstyp') && (int) $this->GetValue('T_HK1Heizungstyp') === 3;
        return [$fbh ? 3.0 : 4.0, 8.0];
    }

    private function SzSchluessel(float $k): string
    {
        return number_format(round($k * 2) / 2, 1, '.', '');
    }

    /** Bei jeder MQTT-Lieferung: Waerme, Strom, Durchfluesse und Laufzeit aufsummieren (zeitgewichtet) */
    private function SzMessen(): void
    {
        $v = fn (string $id) => $this->Hat($id) ? $this->GetValue($id) : null;
        $a = json_decode($this->GetBuffer('SzAkku'), true) ?: [];
        $jetzt = time();
        $dt = isset($a['t']) ? min(120, max(0, $jetzt - (int) $a['t'])) : 0;
        $a['t'] = $jetzt;
        $akt = mb_strtolower((string) $v('B_KompressorAktivitaet'));
        // pc0flow nur, wenn EMS-ESP ihn gerade geschickt hat: bleibt er aus (unter ca. 50 % Pumpenleistung), behaelt die
        // Variable den letzten, hoeheren Wert – damit waere die Waerme bei kleiner Leistung viel zu hoch gerechnet worden.
        $q0 = 0.0;
        if ($this->Hat('B_DurchflussPC0')) {
            $info = IPS_GetVariable($this->GetIDForIdent('B_DurchflussPC0'));
            if ($jetzt - (int) $info['VariableUpdated'] <= self::SZ_FRISCH) {
                $q0 = (float) $this->GetValue('B_DurchflussPC0');
            }
        }
        if ($q0 > 0) {
            $this->SetBuffer('SzPC0Zeit', (string) $jetzt);
        }
        $heizt = $v('B_KompressorAktiv') && !$v('B_WarmwasserAktiv') && !$v('B_WWKLaden') && !preg_match('/wasser|dhw|kühl|cool|pool/', $akt);
        if ($dt > 0 && $heizt) {
            $a['hl'] = ($a['hl'] ?? 0) + $dt;   // Heizlaufzeit (fuer Abtauen und Starts je Stunde)
        }
        $tc0 = $v('B_TC0');
        $tc3 = $v('B_TC3') ?: $v('B_TC1');
        // Waerme: gemessener PC0-Durchfluss x Spreizung. Kommt er (unter ca. 50 % Pumpenleistung) nicht, gilt der Moment nicht –
        // sonst wuerden die Spreizungen ungleich bewertet. Nur wenn nie ein Messwert kommt, ersatzweise die Waermeleistung der WP.
        $mitMessung = $jetzt - (int) $this->GetBuffer('SzPC0Zeit') < 7 * 86400;
        // Heizstab an: TC3 enthaelt dann seine Waerme, der Strom aber nur den Kompressor -> Arbeitszahl viel zu hoch
        $ruhig = $heizt && $this->Eingeschwungen() && !preg_match('/abtau|defrost/', $akt) && $tc0 !== null && $tc3 && !$v('B_Zusatzheizer');
        $waerme = 0.0;
        if ($ruhig) {
            $spr = (float) $tc3 - (float) $tc0;
            $wp = (float) $v('B_Kompressorleistung') * 1000;
            $korr = min(1.4, max(0.7, (float) ($this->GetBuffer('SzKorr') ?: 1.0)));
            if ($mitMessung && $q0 > 0 && $spr > 0.5) {
                // gemessen: Durchfluss PC0 x Spreizung. Gegenprobe mit der Waermeleistung der WP: grobe Abweichung
                // (Fuehler trage, Durchfluss im Wechsel) -> Moment nicht werten
                $waerme = $q0 * 1.154 * $spr;
                if ($wp > 500) {
                    $faktor = $waerme / $wp;
                    if ($faktor < 0.6 || $faktor > 1.5) {
                        $waerme = 0.0;
                    } else {
                        // Verhaeltnis Messung / WP-Angabe lernen (gleitend), damit die Zeit ohne Messwert gleich bewertet wird
                        $korr += ($faktor - $korr) * 0.01;
                        $this->SetBuffer('SzKorr', (string) round($korr, 4));
                    }
                }
            } elseif (($kenn = $this->PC0Schaetzen()) !== null && $spr > 0.5) {
                // unter ca. 50 % Pumpenleistung schickt EMS-ESP keinen Durchfluss: aus der gelernten Pumpenkennlinie
                $waerme = $kenn * 1.154 * $spr;
            } else {
                // noch keine Kennlinie: Waermeleistung der WP, auf die Messung umgerechnet – sonst fiele bei milder
                // Witterung fast die ganze Heizzeit aus dem Vergleich
                $waerme = $wp * $korr;
            }
            // Plausibilitaet: ohne Stromwert oder mit einer Arbeitszahl, die eine Luft-Waermepumpe nicht erreicht, gilt der Moment nicht
            $strom = (float) $v('B_AktKompressorleistung');
            if ($strom <= 0 || $waerme / $strom > self::SZ_AZ_MAX) {
                $waerme = 0.0;
            }
        }
        if ($dt > 0 && $waerme > 0) {
            $a['hs'] = ($a['hs'] ?? 0) + $dt;
            $a['w'] = ($a['w'] ?? 0) + $waerme * $dt;
            $a['e'] = ($a['e'] ?? 0) + (float) $v('B_AktKompressorleistung') * $dt;
            $a['q0'] = ($a['q0'] ?? 0) + ($q0 > 0 ? $q0 : (float) $v('B_DurchflussPC0Berechnet')) * $dt;
            $a['q1'] = ($a['q1'] ?? 0) + (float) $v('B_Durchfluss1') * $dt;
            if ($v('B_VorlaufAktuell') !== null) {
                $a['mi'] = ($a['mi'] ?? 0) + ((float) $tc3 - (float) $v('B_VorlaufAktuell')) * $dt;
            }
        } elseif ($dt > 0) {
            $a['stoer'] = true;   // Viertelstunde nicht durchgehend ruhig: externe Zaehler gelten dann nicht
        }
        $this->SetBuffer('SzAkku', json_encode($a));
    }

    /** Viertelstuendlich: Summen der Viertelstunde der aktuellen Spreizung und dem Aussentemperatur-Bereich zuordnen */
    private function SzTick(): void
    {
        $v = fn (string $id) => $this->Hat($id) ? $this->GetValue($id) : null;
        $a = json_decode($this->GetBuffer('SzAkku'), true) ?: [];
        $ext = $this->ExternSummen();
        $strom = ($ext['innen'] ?? 0) + ($ext['aussen'] ?? 0);
        $zaehler = ['ab' => (int) $v('B_AbtauGesamt'), 'st' => (int) $v('B_KompressorStarts'), 'x' => $strom];
        $vorher = $a['z'] ?? null;
        $aussen = $v('B_Aussentemperatur');
        $soll = $v('B_TempDiffHeizen');
        if ($vorher !== null && $aussen !== null && $soll !== null && (($a['hl'] ?? 0) > 0)) {
            $stat = json_decode($this->ReadAttributeString('SzStat'), true) ?: [];
            $sk = $this->SzSchluessel((float) $soll);
            $bk = (string) (int) (floor((float) $aussen / 2) * 2);
            $b = $stat[$sk][$bk] ?? [];
            foreach (['hl', 'hs', 'w', 'e', 'q0', 'q1', 'mi'] as $f) {
                $b[$f] = ($b[$f] ?? 0) + ($a[$f] ?? 0);
            }
            $b['ab'] = ($b['ab'] ?? 0) + max(0, $zaehler['ab'] - $vorher['ab']);
            $b['st'] = ($b['st'] ?? 0) + max(0, $zaehler['st'] - $vorher['st']);
            // externe Zaehler (ganzes System inkl. Pumpen): nur fuer Viertelstunden, die durchgehend ruhig liefen
            $dx = $zaehler['x'] - $vorher['x'];
            if (empty($a['stoer']) && ($a['hs'] ?? 0) >= 600 && $dx > 0) {
                $b['hx'] = ($b['hx'] ?? 0) + $a['hs'];
                $b['wx'] = ($b['wx'] ?? 0) + $a['w'];
                $b['ex'] = ($b['ex'] ?? 0) + $dx * 3.6e6;
            }
            $stat[$sk][$bk] = $b;
            $this->WriteAttributeString('SzStat', json_encode($stat));
        }
        $this->SetBuffer('SzAkku', json_encode(['t' => $a['t'] ?? time(), 'z' => $zaehler]));
        $this->SzEntscheiden();
    }

    /** Vergleich zweier Spreizungen ueber die gemeinsamen Aussentemperatur-Bereiche */
    private function SzVergleich(array $stat, string $basis, string $kand): array
    {
        $sw = $sd = $gleichSinn = 0.0;
        $teile = [];
        $abB = $abK = $stB = $stK = $hlB = $hlK = 0.0;
        foreach ($stat[$basis] ?? [] as $bk => $b) {
            $k = $stat[$kand][$bk] ?? null;
            if ($k === null) {
                continue;
            }
            // Strom aus den externen Zaehlern, wenn beide genug davon haben, sonst Kompressorleistung von EMS-ESP
            if (($b['hx'] ?? 0) >= 1800 && ($k['hx'] ?? 0) >= 1800 && $b['ex'] > 0 && $k['ex'] > 0) {
                [$copB, $copK, $hB, $hK] = [$b['wx'] / $b['ex'], $k['wx'] / $k['ex'], $b['hx'], $k['hx']];
            } elseif (($b['hs'] ?? 0) >= 1800 && ($k['hs'] ?? 0) >= 1800 && $b['e'] > 0 && $k['e'] > 0) {
                [$copB, $copK, $hB, $hK] = [$b['w'] / $b['e'], $k['w'] / $k['e'], $b['hs'], $k['hs']];
            } else {
                continue;
            }
            $w = min($hB, $hK) / 3600;
            $d = $copK / $copB - 1;
            $sw += $w;
            $sd += $w * $d;
            $teile[] = [$w, $d];
            $wl = min($b['hl'] ?? 0, $k['hl'] ?? 0);
            if ($wl > 0) {
                $abB += ($b['ab'] ?? 0) / $b['hl'] * $wl;
                $abK += ($k['ab'] ?? 0) / $k['hl'] * $wl;
                $stB += ($b['st'] ?? 0) / $b['hl'] * $wl;
                $stK += ($k['st'] ?? 0) / $k['hl'] * $wl;
                $hlB += $wl;
            }
        }
        $diff = $sw > 0 ? $sd / $sw : 0.0;
        foreach ($teile as [$w, $d]) {
            if (($d >= 0) === ($diff >= 0)) {
                $gleichSinn += $w;
            }
        }
        $proStunde = fn ($x) => $hlB > 0 ? $x / $hlB * 3600 : null;
        $r = ['stunden' => round($sw, 1), 'diff' => round($diff * 100, 1), 'einig' => $sw > 0 ? round($gleichSinn / $sw, 2) : 0,
            'abB' => $proStunde($abB), 'abK' => $proStunde($abK), 'stB' => $proStunde($stB), 'stK' => $proStunde($stK)];
        $schlechterNebenbei = ($r['abK'] !== null && $r['abK'] > $r['abB'] * 1.25 + 0.05) || ($r['stK'] !== null && $r['stK'] > $r['stB'] * 1.25 + 0.1);
        if ($sw < self::SZ_MIN_H) {
            $r['urteil'] = 'messen';
        } elseif ($diff >= self::SZ_SCHWELLE && $r['einig'] >= 0.7 && !$schlechterNebenbei) {
            $r['urteil'] = 'besser';
        } elseif (($diff <= -self::SZ_SCHWELLE && $r['einig'] >= 0.7) || ($schlechterNebenbei && $diff < self::SZ_SCHWELLE)) {
            $r['urteil'] = 'schlechter';
            $r['grund'] = $diff <= -self::SZ_SCHWELLE ? 'arbeitszahl' : 'abtauen/starts';
        } elseif ($sw >= self::SZ_GLEICH_H) {
            $r['urteil'] = 'gleich';
        } else {
            $r['urteil'] = 'messen';
        }
        return $r;
    }

    /** Naechster Kandidat neben der Basis in der Richtung; null, wenn ausserhalb der Grenzen oder schon beurteilt */
    private function SzNaechster(array $st, int $richtung): ?float
    {
        [$min, $max] = $this->SzGrenzen();
        $c = round(($st['basis'] + $richtung * self::SZ_SCHRITT) * 2) / 2;
        if ($c < $min - 0.01 || $c > $max + 0.01 || isset($st['urteile'][$this->SzSchluessel($c)])) {
            return null;
        }
        return $c;
    }

    private function SzLog(array &$st, string $text): void
    {
        $st['log'] = array_slice(array_merge([['t' => time(), 'text' => $text]], $st['log'] ?? []), 0, 12);
    }

    /** Test starten (bei der aktuellen Spreizung), pausieren, fortsetzen oder neu beginnen – Messdaten bleiben erhalten */
    /** Messdaten aus Build 60 bis 62 verwerfen: dort lief ein ausgebliebener PC0-Durchfluss mit seinem letzten Wert weiter (AZ zu hoch) */
    private function SzMigrieren(): void
    {
        if ($this->ReadAttributeString('SzVersion') === '3') {
            return;
        }
        $grund = $this->ReadAttributeString('SzVersion') === '2'
            ? 'Messdaten verworfen: Heizstab-Betrieb und unplausible Momente wurden mitgezählt (Arbeitszahl zu hoch)'
            : 'Messdaten verworfen: Die Arbeitszahl war zu hoch gerechnet (Durchfluss PC0 zählte weiter, wenn EMS-ESP ihn nicht mehr schickte)';
        $this->WriteAttributeString('SzVersion', '3');
        $this->SetBuffer('SzAkku', '');
        $stat = json_decode($this->ReadAttributeString('SzStat'), true) ?: [];
        $st = json_decode($this->ReadAttributeString('SzLernen'), true) ?: [];
        if ($stat === [] && $st === []) {
            return;
        }
        $this->WriteAttributeString('SzStat', '{}');
        $modus = $st['modus'] ?? 'aus';
        $this->SzLog($st, $grund);
        if (in_array($modus, ['test', 'pause', 'fertig'], true) && isset($st['basis'])) {
            $this->SzBeginnen($st, (float) $st['basis']);
            if ($modus === 'pause' && ($st['modus'] ?? '') === 'test') {
                $st['modus'] = 'pause';
            }
        }
        $this->WriteAttributeString('SzLernen', json_encode($st));
    }

    private function SzSteuern(string $was): void
    {
        $st = json_decode($this->ReadAttributeString('SzLernen'), true) ?: [];
        $soll = $this->Hat('B_TempDiffHeizen') ? (float) $this->GetValue('B_TempDiffHeizen') : null;
        if ($was === 'pause' && ($st['modus'] ?? '') === 'test') {
            $st['modus'] = 'pause';
            $this->SzLog($st, 'Test pausiert');
        } elseif ($was === 'weiter' && ($st['modus'] ?? '') === 'pause') {
            $st['modus'] = 'test';
            $this->SzLog($st, 'Test fortgesetzt');
        } elseif (($was === 'start' || $was === 'neu') && $soll !== null) {
            $st = ['log' => $st['log'] ?? []];
            $this->SzBeginnen($st, round($soll * 2) / 2);
        } elseif ($was === 'daten') {
            $this->WriteAttributeString('SzStat', '{}');
            $this->SzLog($st, 'Messdaten gelöscht');
        }
        $this->WriteAttributeString('SzLernen', json_encode($st));
        $this->UpdateVisualizationValue(json_encode(['__szl' => $this->SzAuswertung()], JSON_UNESCAPED_UNICODE));
    }

    private function SzBeginnen(array &$st, float $basis): void
    {
        $st = ['modus' => 'test', 'basis' => $basis, 'urteile' => [], 'gewendet' => false, 'heute' => 'basis', 'tag' => date('Y-m-d'), 'log' => $st['log'] ?? []];
        // erste Richtung: zur Empfehlung aus dem Durchfluss-Abgleich, sonst groessere Spreizung (weniger Pumpenstrom)
        $empf = $this->SpreizungAuswertung();
        $st['richtung'] = ($empf['status'] ?? '') === 'fertig' && abs($empf['empfehlung'] - $basis) >= 0.5 && $empf['empfehlung'] < $basis ? -1 : 1;
        $k = $this->SzNaechster($st, $st['richtung']);
        if ($k === null) {
            $st['richtung'] = -$st['richtung'];
            $st['gewendet'] = true;
            $k = $this->SzNaechster($st, $st['richtung']);
        }
        if ($k === null) {
            $st['modus'] = 'fertig';
            $this->SzLog($st, 'Kein Nachbarwert innerhalb der Grenzen – nichts zu testen');
            return;
        }
        $st['kandidat'] = $k;
        $this->SzHeuteWaehlen($st, false);
        $this->SzLog($st, sprintf('Test beginnt: %s K gegen %s K, täglich abwechselnd – heute %s K', $this->SzZahl($basis), $this->SzZahl($k),
            $this->SzZahl($st['heute'] === 'kandidat' ? $k : $basis)));
    }

    private function SzZahl(float $x): string
    {
        return number_format($x, 1, ',', '');
    }

    /** Gewertete Heizstunden je Spreizung (alle Aussentemperatur-Bereiche zusammen) */
    private function SzStunden(float $k): float
    {
        $stat = json_decode($this->ReadAttributeString('SzStat'), true) ?: [];
        $h = 0.0;
        foreach ($stat[$this->SzSchluessel($k)] ?? [] as $b) {
            $h += (float) ($b['hs'] ?? 0);
        }
        return $h / 3600;
    }

    /**
     * Welche Spreizung heute dran ist: die mit deutlich weniger Messzeit (ab 4 h Abstand), sonst im Wechsel.
     * So muss eine schon gemessene Spreizung (z. B. aus dem vorigen Vergleich) nicht noch einmal einen ganzen Tag laufen.
     */
    private function SzHeuteWaehlen(array &$st, bool $wechseln): void
    {
        if (!isset($st['kandidat'])) {
            $st['heute'] = 'basis';
            return;
        }
        $hb = $this->SzStunden((float) $st['basis']);
        $hk = $this->SzStunden((float) $st['kandidat']);
        if (abs($hb - $hk) >= 4) {
            $st['heute'] = $hk < $hb ? 'kandidat' : 'basis';
        } elseif ($wechseln) {
            $st['heute'] = ($st['heute'] ?? 'basis') === 'basis' ? 'kandidat' : 'basis';
        }
    }

    /** Nach jeder Viertelstunde: Handeingriff erkennen, Vergleich bewerten, naechsten Schritt festlegen */
    private function SzEntscheiden(): void
    {
        $st = json_decode($this->ReadAttributeString('SzLernen'), true) ?: [];
        if (($st['modus'] ?? '') !== 'test' || !$this->Hat('B_TempDiffHeizen')) {
            return;
        }
        $soll = round((float) $this->GetValue('B_TempDiffHeizen') * 2) / 2;
        if (abs($soll - $st['basis']) > 0.05 && abs($soll - $st['kandidat']) > 0.05) {
            $this->SzLog($st, sprintf('Spreizung von Hand auf %s K gestellt – Test beginnt von dort neu', $this->SzZahl($soll)));
            $this->SzBeginnen($st, $soll);
            $this->WriteAttributeString('SzLernen', json_encode($st));
            return;
        }
        $stat = json_decode($this->ReadAttributeString('SzStat'), true) ?: [];
        $vg = $this->SzVergleich($stat, $this->SzSchluessel($st['basis']), $this->SzSchluessel($st['kandidat']));
        if ($vg['urteil'] === 'messen') {
            // Heute laeuft die Spreizung, die schon mindestens 12 h mehr Messzeit hat: einmal am Tag auf die andere wechseln
            $heute = ($st['heute'] ?? 'basis') === 'kandidat' ? $st['kandidat'] : $st['basis'];
            $andere = ($st['heute'] ?? 'basis') === 'kandidat' ? $st['basis'] : $st['kandidat'];
            if (($st['korr'] ?? '') !== date('Y-m-d') && $this->SzStunden((float) $heute) - $this->SzStunden((float) $andere) >= self::SZ_MIN_H) {
                $st['heute'] = ($st['heute'] ?? 'basis') === 'kandidat' ? 'basis' : 'kandidat';
                $st['korr'] = date('Y-m-d');
                $this->SzLog($st, sprintf('%s K hat schon %s h Messzeit, %s K erst %s h – heute ist %s K dran', $this->SzZahl($heute),
                    number_format($this->SzStunden((float) $heute), 0, ',', ''), $this->SzZahl($andere), number_format($this->SzStunden((float) $andere), 0, ',', ''), $this->SzZahl($andere)));
                $this->WriteAttributeString('SzLernen', json_encode($st));
            }
            return;
        }
        $k = $st['kandidat'];
        $st['urteile'][$this->SzSchluessel($k)] = $vg['urteil'];
        $txt = sprintf('%s K gegenüber %s K: Arbeitszahl %s%s %% aus %s h', $this->SzZahl($k), $this->SzZahl($st['basis']),
            $vg['diff'] >= 0 ? '+' : '−', number_format(abs($vg['diff']), 1, ',', ''), number_format($vg['stunden'], 0, ',', ''));
        if ($vg['urteil'] === 'besser') {
            $this->SzLog($st, $txt . ' → besser, wird neuer Ausgangswert');
            $st['urteile'][$this->SzSchluessel($st['basis'])] = 'schlechter';
            $st['basis'] = $k;
            $st['heute'] = 'basis';
            $naechster = $this->SzNaechster($st, $st['richtung']);
        } else {
            $this->SzLog($st, $txt . ($vg['urteil'] === 'gleich' ? ' → kein messbarer Unterschied' : ' → schlechter' . (($vg['grund'] ?? '') === 'abtauen/starts' ? ' (mehr Abtauen oder Starts)' : '')));
            $st['heute'] = 'basis';
            $naechster = null;
            if (!$st['gewendet']) {
                $st['gewendet'] = true;
                $st['richtung'] = -$st['richtung'];
                $naechster = $this->SzNaechster($st, $st['richtung']);
            }
        }
        if ($naechster === null) {
            $st['modus'] = 'fertig';
            unset($st['kandidat']);
            $this->SzLog($st, sprintf('Fertig: %s K ist die beste gemessene Spreizung', $this->SzZahl($st['basis'])));
        } else {
            $st['kandidat'] = $naechster;
            $this->SzHeuteWaehlen($st, false);
            $this->SzLog($st, sprintf('Nächster Test: %s K gegen %s K – heute %s K', $this->SzZahl($st['basis']), $this->SzZahl($naechster),
                $this->SzZahl($st['heute'] === 'kandidat' ? $naechster : $st['basis'])));
        }
        $this->WriteAttributeString('SzLernen', json_encode($st));
    }

    /** Um Mitternacht: beim Wechselversuch die andere Spreizung vorschlagen */
    private function SzNeuerTag(): void
    {
        $st = json_decode($this->ReadAttributeString('SzLernen'), true) ?: [];
        if (($st['modus'] ?? '') !== 'test') {
            return;
        }
        $this->SzHeuteWaehlen($st, true);
        $st['tag'] = date('Y-m-d');
        $this->WriteAttributeString('SzLernen', json_encode($st));
        $this->UpdateVisualizationValue(json_encode(['__szl' => $this->SzAuswertung()], JSON_UNESCAPED_UNICODE));
    }

    /** Fuer die Kachel: Zustand, heutiger Vorschlag, Vergleich und Messwerte je Spreizung */
    private function SzAuswertung(): array
    {
        $st = json_decode($this->ReadAttributeString('SzLernen'), true) ?: [];
        $stat = json_decode($this->ReadAttributeString('SzStat'), true) ?: [];
        $werte = [];
        foreach ($stat as $sk => $baender) {
            $s = ['hl' => 0, 'hs' => 0, 'w' => 0, 'e' => 0, 'hx' => 0, 'wx' => 0, 'ex' => 0, 'ab' => 0, 'st' => 0, 'q0' => 0, 'q1' => 0, 'mi' => 0];
            $ta = 0.0;
            foreach ($baender as $bk => $b) {
                $ta += ((int) $bk + 1) * ($b['hs'] ?? 0);   // Bereichsmitte, gewichtet nach gewerteter Zeit
                foreach ($s as $f => $_) {
                    $s[$f] += $b[$f] ?? 0;
                }
            }
            $werte[] = ['k' => (float) $sk, 'h' => round($s['hl'] / 3600, 1), 'hr' => round($s['hs'] / 3600, 1),
                'cop' => $s['hx'] >= 3600 && $s['ex'] > 0 ? round($s['wx'] / $s['ex'], 2) : ($s['e'] > 0 ? round($s['w'] / $s['e'], 2) : null),
                'quelle' => $s['hx'] >= 3600 && $s['ex'] > 0 ? 'zaehler' : 'kompressor',
                'ab' => $s['hl'] > 0 ? round($s['ab'] / $s['hl'] * 3600, 2) : null, 'st' => $s['hl'] > 0 ? round($s['st'] / $s['hl'] * 3600, 2) : null,
                'verh' => $s['hs'] > 0 && $s['q1'] > 0 ? round($s['q0'] / $s['q1'], 2) : null, 'mi' => $s['hs'] > 0 ? round($s['mi'] / $s['hs'], 1) : null,
                'bereiche' => count($baender), 'aussen' => $s['hs'] > 0 ? round($ta / $s['hs'], 1) : null];
        }
        usort($werte, static fn ($a, $b) => $a['k'] <=> $b['k']);
        $res = ['modus' => $st['modus'] ?? 'aus', 'werte' => $werte, 'log' => $st['log'] ?? [], 'urteile' => $st['urteile'] ?? (object) [],
            'minH' => self::SZ_MIN_H, 'gleichH' => self::SZ_GLEICH_H, 'schwelle' => self::SZ_SCHWELLE * 100,
            'gemessen' => time() - (int) $this->GetBuffer('SzPC0Zeit') < 7 * 86400];
        if (isset($st['basis'])) {
            $res['basis'] = $st['basis'];
        }
        if (($st['modus'] ?? '') !== 'aus' && isset($st['kandidat'])) {
            $res['kandidat'] = $st['kandidat'];
            $res['heute'] = ($st['heute'] ?? 'basis') === 'kandidat' ? $st['kandidat'] : $st['basis'];
            $res['vergleich'] = $this->SzVergleich($stat, $this->SzSchluessel($st['basis']), $this->SzSchluessel($st['kandidat']));
        }
        return $res;
    }

    /**
     * Spreizungs-Statistik: im eingeschwungenen Heizbetrieb je 2-K-Bereich der Aussentemperatur Waermeleistung, PC1-Durchfluss
     * und Spreizung sammeln. Grundlage: PC1 regelt auf konstanten Differenzdruck (Durchfluss nahezu konstant), die Heizlast
     * steigt etwa linear mit (Innen - Aussen) – PC0 = Leistung / (1,154 * Spreizung) waechst also mit der Kaelte.
     */
    private function SpreizungSammeln(): void
    {
        $v = fn (string $id) => $this->Hat($id) ? $this->GetValue($id) : null;
        $akt = mb_strtolower((string) $v('B_KompressorAktivitaet'));
        $p = (float) $v('B_Kompressorleistung') * 1000;
        $q1 = (float) $v('B_Durchfluss1');
        $tc0 = $v('B_TC0');
        $tc3 = $v('B_TC3') ?: $v('B_TC1');
        $aussen = $v('T_GedaempfteAussen') ?? $v('B_Aussentemperatur');
        if (!$this->Eingeschwungen() || $v('B_WarmwasserAktiv') || $v('B_WWKLaden') || preg_match('/abtau|defrost|wasser|dhw|kühl|cool/', $akt)
            || $p <= 0 || $q1 <= 0 || $tc0 === null || !$tc3 || $aussen === null) {
            return;
        }
        $bins = json_decode($this->ReadAttributeString('SpreizungBins'), true) ?: [];
        $k = (string) (int) (floor((float) $aussen / 2) * 2);
        $b = $bins[$k] ?? ['n' => 0, 'p' => 0.0, 'q1' => 0.0, 'ist' => 0.0, 'ta' => 0.0];
        $b['n']++;
        $b['p'] += $p;
        $b['q1'] += $q1;
        $b['ist'] += (float) $tc3 - (float) $tc0;
        $b['ta'] += (float) $aussen;
        $bins[$k] = $b;
        $this->WriteAttributeString('SpreizungBins', json_encode($bins));
    }

    /** Auswertung: Bedarf je Temperaturbereich, Hochrechnung bis zur Norm-Aussentemperatur, empfohlene Spreizung */
    private function SpreizungAuswertung(): array
    {
        $bins = json_decode($this->ReadAttributeString('SpreizungBins'), true) ?: [];
        $liste = [];
        foreach ($bins as $b) {
            if ($b['n'] < 4) {   // mindestens eine Stunde Betrieb im Bereich
                continue;
            }
            $liste[] = ['ta' => $b['ta'] / $b['n'], 'p' => $b['p'] / $b['n'], 'q1' => $b['q1'] / $b['n'], 'ist' => $b['ist'] / $b['n'], 'n' => $b['n']];
        }
        usort($liste, static fn ($a, $b) => $a['ta'] <=> $b['ta']);
        $res = ['bereiche' => $liste, 'stunden' => array_sum(array_column($liste, 'n')) / 4];
        if (count($liste) < 3 || (end($liste)['ta'] - $liste[0]['ta']) < 4) {
            $res['status'] = 'sammelt';
            return $res;
        }
        // Heizlast-Gerade P = a + b * Ta (gewichtet nach Betriebszeit)
        $sw = $sx = $sy = $sxx = $sxy = 0.0;
        foreach ($liste as $l) {
            $w = $l['n'];
            $sw += $w;
            $sx += $w * $l['ta'];
            $sy += $w * $l['p'];
            $sxx += $w * $l['ta'] ** 2;
            $sxy += $w * $l['ta'] * $l['p'];
        }
        $b = ($sw * $sxy - $sx * $sy) / max(1e-9, $sw * $sxx - $sx * $sx);
        $a = ($sy - $b * $sx) / $sw;
        $q1 = $sy > 0 ? array_sum(array_map(static fn ($l) => $l['q1'] * $l['n'], $liste)) / $sw : 0.0;
        $nat = $this->Hat('T_MinAussentemperatur') ? (float) $this->GetValue('T_MinAussentemperatur') : -12.0;
        $pNat = max(0.0, $a + $b * $nat);
        $fbh = $this->Hat('T_HK1Heizungstyp') && (int) $this->GetValue('T_HK1Heizungstyp') === 3;
        $min = $fbh ? 3.0 : 4.0;
        // Spreizung, bei der PC0 = PC1 waere, je Bereich; gewichtet nach Waermemenge (Leistung * Zeit)
        $gew = 0.0;
        $summe = 0.0;
        foreach ($liste as &$l) {
            $l['passend'] = $l['p'] / (1.154 * $l['q1']);
            $gew += $l['p'] * $l['n'];
            $summe += $l['passend'] * $l['p'] * $l['n'];
        }
        unset($l);
        $mittel = $gew > 0 ? $summe / $gew : null;
        // harte Grenze: bei Norm-Aussentemperatur hoechstens 10 % mehr PC0 als PC1 (sonst Kurzschluss ueber den Speicher, Takten)
        $kalt = $q1 > 0 ? $pNat / (1.154 * 1.1 * $q1) : null;
        $empf = max($min, $mittel ?? $min, $kalt ?? $min);
        $res += ['status' => 'fertig', 'a' => $a, 'b' => $b, 'q1' => $q1, 'nat' => $nat, 'pNat' => $pNat, 'mittel' => $mittel, 'kalt' => $kalt,
            'min' => $min, 'empfehlung' => min(10.0, round($empf * 2) / 2), 'bereiche' => $liste];
        return $res;
    }

    /** Konfigurierte externe Zaehler mit gueltiger Energievariable */
    private function Zaehler(): array
    {
        $rows = json_decode($this->ReadPropertyString('Meters'), true) ?: [];
        return array_values(array_filter($rows, static fn ($r): bool => ($r['Energy'] ?? 0) > 0 && IPS_VariableExists((int) $r['Energy'])));
    }

    /** Summe der Zaehlerstaende je Rolle in kWh: ['innen' => …, 'aussen' => …] (null = keine Zaehler) */
    private function ExternSummen(): array
    {
        $summe = ['innen' => null, 'aussen' => null];
        foreach ($this->Zaehler() as $z) {
            $rolle = (int) ($z['Role'] ?? 0) === 1 ? 'aussen' : 'innen';
            $kwh = (float) GetValue((int) $z['Energy']) * ((int) ($z['Unit'] ?? 0) === 1 ? 0.001 : 1.0);
            $summe[$rolle] = ($summe[$rolle] ?? 0.0) + $kwh;
        }
        return $summe;
    }

    private function ExternStaende(): array
    {
        if (!$this->Hat('X_StromInnen')) {
            return [];
        }
        $s = $this->ExternSummen();
        $this->SetValue('X_StromInnen', round($s['innen'] ?? 0, 2));
        $this->SetValue('X_StromAussen', round($s['aussen'] ?? 0, 2));
        // Arbeitszahl seit Beginn der Zaehlung: Waerme- und Stromzuwachs seit dem ersten Stand
        $b = json_decode($this->ReadAttributeString('Bilanz'), true) ?: [];
        $waerme = $this->Hat('B_GesamtEnergie') ? (float) $this->GetValue('B_GesamtEnergie') : null;
        $strom = ($s['innen'] ?? 0) + ($s['aussen'] ?? 0);
        if ($waerme !== null && $waerme > 0 && $strom > 0) {
            if (!isset($b['xstart'])) {
                $b['xstart'] = ['t' => time(), 'waerme' => $waerme, 'strom' => $strom];
                $this->WriteAttributeString('Bilanz', json_encode($b));
            }
            $dw = $waerme - $b['xstart']['waerme'];
            $ds = $strom - $b['xstart']['strom'];
            $this->SetValue('X_COPExtern', $ds > 1 ? round($dw / $ds, 2) : 0.0);
        }
        return ['X_StromInnen', 'X_StromAussen', 'X_COPExtern'];
    }

    /** Leistung der externen Zaehler und daraus der aktuelle COP (thermische Leistung / gemessene Leistung) */
    private function ExternLeistung(): array
    {
        if (!$this->Hat('X_LeistungInnen')) {
            return [];
        }
        $p = ['innen' => null, 'aussen' => null];
        foreach ($this->Zaehler() as $z) {
            if (($z['Power'] ?? 0) > 0 && IPS_VariableExists((int) $z['Power'])) {
                $rolle = (int) ($z['Role'] ?? 0) === 1 ? 'aussen' : 'innen';
                $p[$rolle] = ($p[$rolle] ?? 0.0) + (float) GetValue((int) $z['Power']);
            }
        }
        if ($p['innen'] === null && $p['aussen'] === null) {
            return [];
        }
        $this->SetValue('X_LeistungInnen', (int) round($p['innen'] ?? 0));
        $this->SetValue('X_LeistungAussen', (int) round($p['aussen'] ?? 0));
        $el = ($p['innen'] ?? 0) + ($p['aussen'] ?? 0);
        $th = $this->Hat('B_Kompressorleistung') ? (float) $this->GetValue('B_Kompressorleistung') * 1000 : 0.0;
        $akt = $this->Hat('B_KompressorAktivitaet') ? mb_strtolower((string) $this->GetValue('B_KompressorAktivitaet')) : '';
        $this->SetValue('X_COPJetztExtern', $this->Eingeschwungen() && $el > 50 && $th > 0 && !preg_match('/abtau|defrost/', $akt) ? round($th / $el, 2) : 0.0);
        return ['X_LeistungInnen', 'X_LeistungAussen', 'X_COPJetztExtern'];
    }

    /** Aktuelle Zaehlerstaende in kWh fuer die Bilanz */
    private function Zaehlerstaende(): array
    {
        $v = fn (string $id) => $this->Hat($id) ? (float) $this->GetValue($id) : null;
        $heizen = $v('B_HeizenEnergie');
        $ww = $v('B_WWKEnergie');
        $elInt = $v('B_GesamtVerbrauch');
        // null, wenn die Waermepumpe keinen Heiz-Stromzaehler meldet (dann wird ueber den Waermeanteil aufgeteilt)
        $elIntH = $v('B_VerbrauchKompHeizen') === null && $v('B_VerbrauchEHeizer') === null ? null
            : ($v('B_VerbrauchKompHeizen') ?? 0) + ($v('B_VerbrauchEHeizer') ?? 0);
        $extern = $this->ReadPropertyInteger('PowerSource') === 1 && count($this->Zaehler()) > 0;
        $ext = $extern ? $this->ExternSummen() : null;
        return [
            't'      => time(),
            'heat'   => $heizen === null && $ww === null ? null : ($heizen ?? 0) + ($ww ?? 0),   // Waerme Heizen + Warmwasser
            'heatH'  => $heizen,
            'el'     => $extern ? ($ext['innen'] ?? 0) + ($ext['aussen'] ?? 0) : $elInt,
            'elInt'  => $elInt,
            'elIntH' => $elIntH,
            'elCool' => $v('B_VerbrauchKompKuehlen') ?? 0.0,
            'extern' => $extern,
        ];
    }

    /**
     * Preise plausibel? Typische Haushaltspreise: Strom 0,03–2 €/kWh (dynamische Tarife inkl. Abgaben), Heizoel 0,30–3 €/l.
     * Liegt ein Preis um den Faktor 100 daneben, ist fast immer die Einheit falsch gewaehlt.
     */
    private function PreisWarnungen(): array
    {
        $w = [];
        $pe = $this->PreisStrom();
        if ($pe !== null && ($pe < 0.03 || $pe > 2.0)) {
            $roh = (float) GetValue($this->ReadPropertyInteger('PriceElectricityVar'));
            $vorschlag = $this->ReadPropertyInteger('PriceElectricityUnit') === 1 ? '€/kWh' : 'ct/kWh';
            $w[] = sprintf('Strompreis %s ct/kWh ist unplausibel (Variable enthält %s). Vermutlich ist die Einheit falsch – bitte „%s“ wählen.',
                number_format($pe * 100, 2, ',', '.'), number_format($roh, 4, ',', '.'), $vorschlag);
        }
        $pl = $this->PreisOelJeLiter();
        if ($pl !== null && ($pl < 0.3 || $pl > 3.0)) {
            $roh = (float) GetValue($this->ReadPropertyInteger('PriceOilVar'));
            $w[] = sprintf('Heizölpreis %s €/l ist unplausibel (Variable enthält %s). Bitte die Einheit prüfen (€/Liter, €/100 Liter, ct/Liter, ct/kWh).',
                number_format($pl, 3, ',', '.'), number_format($roh, 4, ',', '.'));
        }
        return $w;
    }

    /** Kostenrechnung von vorn beginnen (z. B. nach falscher Preiseinheit). Energie- und Wetterdaten fuer die Optimierung bleiben. */
    public function BilanzKostenNeu(): void
    {
        $b = json_decode($this->ReadAttributeString('Bilanz'), true) ?: [];
        foreach (['kwp', 'koel', 'wb', 'wv', 'l', 'ev', 'seit', 'tank'] as $k) {
            unset($b[$k]);
        }
        $this->WriteAttributeString('Bilanz', json_encode($b));
        $tage = json_decode($this->ReadAttributeString('Tage'), true) ?: [];
        foreach ($tage as &$t) {
            foreach (['kwp', 'koel'] as $k) {
                $t[$k] = 0.0;
            }
            foreach (['wv', 'l', 'ev', 'wb'] as $k) {
                unset($t[$k]);
            }
        }
        unset($t);
        $this->WriteAttributeString('Tage', json_encode($tage));
        foreach (['S_ErsparnisGesamt', 'S_ErsparnisJahr', 'S_ErsparnisHeute', 'S_KostenWP', 'S_KostenOel'] as $ident) {
            if ($this->Hat($ident)) {
                $this->SetValue($ident, 0.0);
            }
        }
        $this->SendDebug('Bilanz', 'Kostenrechnung neu begonnen', 0);
        $this->UpdateVisualizationValue(json_encode(['__sp' => $this->SparAuswertung()], JSON_UNESCAPED_UNICODE));
    }

    /**
     * Bilanz im Takt der Uhr (:00, :15, :30, :45 plus 20 s): Zeitfenster von Stromtarifen wechseln zur vollen
     * Viertelstunde, so liegt nie ein Preiswechsel mitten in einer bewerteten Viertelstunde.
     */
    private function BilanzTimerSetzen(): void
    {
        $bis = self::BILANZ_TAKT - (time() % self::BILANZ_TAKT) + 20;
        $this->SetTimerInterval('BilanzTimer', $bis * 1000);
    }

    /**
     * Mittlerer Strompreis der letzten 365 Tage, gewichtet mit dem Verbrauch (Kosten ÷ Strom aus der Bilanz).
     * Bei Tarifen mit Zeitfenstern oder dynamischen Preisen ist das der Preis, den die Waermepumpe tatsaechlich zahlt.
     * null, solange weniger als 7 Tage mit Kosten vorliegen.
     */
    private function PreisStromMittel(array $tage): ?array
    {
        $ab = date('Y-m-d', strtotime('-365 days'));
        $kosten = 0.0;
        $strom = 0.0;
        $n = 0;
        foreach ($tage as $datum => $t) {
            $e = $t['ev'] ?? $t['e'] ?? 0.0;
            if ($datum >= $ab && ($t['kwp'] ?? 0) > 0 && $e > 0) {
                $kosten += $t['kwp'];
                $strom += $e;
                $n++;
            }
        }
        return $n >= 7 && $strom > 0 ? ['preis' => $kosten / $strom, 'tage' => $n] : null;
    }

    /** Strompreis in €/kWh aus der gewaehlten Variable */
    private function PreisStrom(): ?float
    {
        $id = $this->ReadPropertyInteger('PriceElectricityVar');
        if ($id <= 0 || !IPS_VariableExists($id)) {
            return null;
        }
        return $this->StrompreisAus((float) GetValue($id));
    }

    private function StrompreisAus(float $p): float
    {
        return $this->ReadPropertyInteger('PriceElectricityUnit') === 1 ? $p / 100 : $p;
    }

    private function PreisOelJeLiter(): ?float
    {
        $po = $this->PreisOelJeKWh();
        return $po === null ? null : $po * max(1.0, $this->ReadPropertyFloat('OilCalorific'));
    }

    /**
     * Virtueller Oeltank: Liter entnehmen und mit dem Preis der Fuellung bewerten, aus der sie stammen.
     * Ist der Tank leer, wird eine Tankfuellung zum guenstigsten Tagespreis seit der letzten Fuellung gekauft
     * (bei der ersten Fuellung: guenstigster Tag der letzten 12 Monate, soweit bekannt).
     */
    private function TankEntnahme(float $liter, array $tage, array &$b): float
    {
        $tank = $b['tank'] ?? ['bestand' => 0.0, 'preis' => null, 'seit' => null, 'fuellungen' => []];
        $kosten = 0.0;
        $schutz = 0;
        while ($liter > 1e-9 && $schutz++ < 20) {
            if ($tank['bestand'] <= 1e-9) {
                $ab = $tank['seit'] ?? date('Y-m-d', strtotime('-365 days'));
                $best = null;
                $bestTag = null;
                foreach ($tage as $datum => $t) {
                    if ($datum >= $ab && isset($t['olmin']) && ($best === null || $t['olmin'] < $best)) {
                        $best = $t['olmin'];
                        $bestTag = $datum;
                    }
                }
                $best ??= $this->PreisOelJeLiter() ?? 0.0;
                $menge = max(100, $this->ReadPropertyInteger('OilFillLiters'));
                $tank['bestand'] += $menge;
                $tank['preis'] = $best;
                $tank['seit'] = date('Y-m-d');
                $tank['fuellungen'][] = ['t' => time(), 'liter' => $menge, 'preis' => $best, 'tag' => $bestTag];
                $tank['fuellungen'] = array_slice($tank['fuellungen'], -20);
            }
            $nehmen = min($liter, $tank['bestand']);
            $kosten += $nehmen * $tank['preis'];
            $tank['bestand'] -= $nehmen;
            $liter -= $nehmen;
        }
        $b['tank'] = $tank;
        return $kosten;
    }

    /** Oelpreis umgerechnet auf €/kWh Brennstoff */
    private function PreisOelJeKWh(): ?float
    {
        $id = $this->ReadPropertyInteger('PriceOilVar');
        if ($id <= 0 || !IPS_VariableExists($id)) {
            return null;
        }
        return $this->OelpreisJeKWhAus((float) GetValue($id));
    }

    private function OelpreisJeKWhAus(float $p): float
    {
        $hw = max(1.0, $this->ReadPropertyFloat('OilCalorific'));
        return match ($this->ReadPropertyInteger('PriceOilUnit')) {
            1       => $p / 100 / $hw,   // ct/Liter
            2       => $p / 100,         // ct/kWh
            3       => $p / 100 / $hw,   // €/100 Liter (uebliche Angabe der Haendler)
            default => $p / $hw,         // €/Liter
        };
    }

    /** Aktuelle Kurve als "gemerkt" eintragen, damit die Bilanz sie nicht noch einmal als Aenderung meldet */
    private function KurveMerken(): void
    {
        $b = json_decode($this->ReadAttributeString('Bilanz'), true) ?: [];
        $b['kurve'] = $this->AbgleichKurve();
        $b['kurve3'] = $this->KurvenWerte() ?? ($b['kurve3'] ?? null);
        $this->WriteAttributeString('Bilanz', json_encode($b));
    }

    /** Auslegung, Fusspunkt, Anhebung (gerundet) – null, solange einer der Werte fehlt */
    private function KurvenWerte(): ?array
    {
        $werte = [];
        foreach (['T_HK1Auslegungstemperatur', 'T_HK1Fusspunkt', 'T_HK1Temperaturanhebung'] as $ident) {
            if (!$this->Hat($ident)) {
                return null;
            }
            $werte[] = round((float) $this->GetValue($ident), 1);
        }
        return $werte;
    }

    /**
     * Wirkung der Optimierungen (Abgleich, Heizkurve): Heizstrom je Heizgradtag vor der ersten Aenderung
     * gegen danach. Gradtage: 20 °C minus Tagesmittel der Aussentemperatur, nur an Heiztagen (unter der Heizgrenze).
     */
    private function Optimierung(array $tage): array
    {
        // Tage ohne eigene Kosten (z. B. aus dem Archiv): mittlerer Preis statt des Preises im gerade gueltigen Zeitfenster
        $preisErsatz = ($this->PreisStromMittel($tage)['preis'] ?? null) ?? ($this->PreisStrom() ?? 0.0);
        $log = json_decode($this->ReadAttributeString('AbgleichLog'), true) ?: [];
        $grenze = $this->Hat('T_HK1Sommertemperatur') ? (float) $this->GetValue('T_HK1Sommertemperatur') : 15.0;
        $heute = date('Y-m-d');
        $tageListe = [];
        foreach ($tage as $datum => $t) {
            $mittel = $t['tn'] > 0 ? $t['ta'] / $t['tn'] : null;
            $kd = $mittel !== null && $mittel < $grenze ? 20 - $mittel : 0.0;
            // Heizstrom: aus den Tagessummen der Zaehler, wenn sie (fast) den ganzen Tag mitgeschrieben wurden
            $eh = isset($t['hE']) && ($t['hn'] ?? 0) >= 80 && $t['hI'] > 0 ? $t['hE'] * min(1.0, $t['hH'] / $t['hI']) : $t['eh'];
            // nur vollstaendige Heiztage mit nennenswertem Bedarf
            if ($datum === $heute || $t['tn'] < 80 || $kd < 3 || $eh <= 0) {
                continue;
            }
            $tageListe[$datum] = ['kd' => $kd, 'eh' => $eh, 'preis' => $t['e'] > 0 && $t['kwp'] > 0 ? $t['kwp'] / $t['e'] : null,
                'rs' => ($t['rn'] ?? 0) > 0 ? $t['rs'] / $t['rn'] : null];
        }
        $log = $this->OptimierungsLog($log);
        if (!$log) {
            return ['status' => 'keine', 'tage' => count($tageListe)];
        }
        /*
         * Stichtag: die erste Aenderung, vor der mindestens 7 Heiztage OHNE andere Aenderung liegen. Fruehere Aenderungen
         * (z. B. gleich nach der Inbetriebnahme des Moduls) haben keine Vergleichsbasis – an ihnen darf die Auswertung
         * nicht fuer immer haengen bleiben. Die Basis ist der ruhige Abschnitt direkt davor (hoechstens 30 Heiztage).
         */
        $stich = null;
        $vorher = [];
        $abschnittVon = '0000';
        foreach ($log as $l) {
            $tag = date('Y-m-d', $l['t']);
            $ruhig = array_filter($tageListe, static fn ($k) => $k > $abschnittVon && $k < $tag, ARRAY_FILTER_USE_KEY);
            if (count($ruhig) >= 7) {
                $stich = $l['t'];
                $vorher = array_slice($ruhig, -30, null, true);
                break;
            }
            $abschnittVon = $tag;
        }
        $spez = static fn (array $l): ?float => array_sum(array_column($l, 'kd')) > 0 ? array_sum(array_column($l, 'eh')) / array_sum(array_column($l, 'kd')) : null;
        if ($stich === null) {
            // noch keine Aenderung mit Basis: wie viele ruhige Heiztage seit der letzten Aenderung schon gemessen sind
            $seitLetzter = array_filter($tageListe, static fn ($k) => $k > $abschnittVon, ARRAY_FILTER_USE_KEY);
            $res = ['status' => 'basis', 'basisTage' => count($seitLetzter), 'frueh' => count($log), 'letzte' => (int) end($log)['t']];
            // jeden Tag seit der letzten Aenderung mit Grund zeigen, damit nachvollziehbar ist, warum ein Tag (nicht) zaehlt
            $info = [];
            for ($d = strtotime($abschnittVon . ' +1 day'); $d <= time() && count($info) < 40; $d = strtotime('+1 day', $d)) {
                $datum = date('Y-m-d', $d);
                $t = $tage[$datum] ?? null;
                $mittel = $t !== null && $t['tn'] > 0 ? $t['ta'] / $t['tn'] : null;
                $grund = isset($tageListe[$datum]) ? 'ok'
                    : ($datum === $heute ? 'heute'
                    : ($t === null ? 'fehlt'
                    : ($t['tn'] < 80 ? 'luecke'
                    : ($mittel !== null && 20 - $mittel < 3 || $mittel >= $grenze ? 'warm' : 'strom'))));
                $info[] = ['d' => $datum, 'g' => $grund, 'n' => $t !== null ? (int) $t['tn'] : 0];
            }
            $res['tageInfo'] = $info;
        } else {
            $stichTag = date('Y-m-d', $stich);
            $nachher = array_filter($tageListe, static fn ($k) => $k > $stichTag, ARRAY_FILTER_USE_KEY);
            $res = ['status' => count($nachher) < 3 ? 'nachher' : 'fertig', 'basisTage' => count($vorher), 'nachherTage' => count($nachher),
                'basis' => $spez($vorher), 'nachher' => $spez($nachher), 'seit' => $stich,
                'frueh' => count(array_filter($log, static fn ($l) => $l['t'] < $stich))];
        }
        /*
         * Baseline-Modell nach IPMVP Option C / ASHRAE Guideline 14: lineare Regression des taeglichen Heizstroms
         * auf die Gradtage der Vorher-Tage (eh = a + b * kd). Die Steigung b bildet ab, dass die Waermepumpe bei Kaelte
         * mehr Strom je Gradtag braucht (schlechterer COP) – ein reiner Quotient kWh/Kd wuerde Wetterwechsel als
         * Ersparnis oder Mehrverbrauch fehldeuten. Gesparte Energie = Modell-Vorhersage minus gemessener Verbrauch.
         */
        if ($res['status'] === 'fertig') {
            $m = count($vorher);
            $xs = array_column($vorher, 'kd');
            $ys = array_column($vorher, 'eh');
            $mx = array_sum($xs) / $m;
            $my = array_sum($ys) / $m;
            $sxx = 0.0;
            $sxy = 0.0;
            foreach ($xs as $i => $x) {
                $sxx += ($x - $mx) ** 2;
                $sxy += ($x - $mx) * ($ys[$i] - $my);
            }
            // zu wenig Wetterspreizung in der Basis -> Steigung nicht bestimmbar, auf Quotient (durch Null) ausweichen
            $zweiParameter = $sxx > 1e-6;
            $b = $zweiParameter ? $sxy / $sxx : ($mx > 0 ? $my / $mx : 0.0);
            $a = $zweiParameter ? $my - $b * $mx : 0.0;
            $sse = 0.0;
            $sst = 0.0;
            foreach ($xs as $i => $x) {
                $sse += ($ys[$i] - ($a + $b * $x)) ** 2;
                $sst += ($ys[$i] - $my) ** 2;
            }
            // Standardfehler mit den Freiheitsgraden des Modells (2 Parameter, beim Quotienten 1)
            $rmse = sqrt($sse / max(1, $m - ($zweiParameter ? 2 : 1)));
            $res['modell'] = ['a' => $a, 'b' => $b, 'r2' => $sst > 0 ? 1 - $sse / $sst : null, 'cvrmse' => $my > 0 ? $rmse / $my * 100 : null,
                'kdMin' => min($xs), 'kdMax' => max($xs)];
            $kwh = 0.0;
            $erwartet = 0.0;
            $preisGewicht = 0.0;
            $ausserhalb = 0;
            $draussen = [];
            $rsVor = array_filter(array_column($vorher, 'rs'), static fn ($v) => $v !== null);
            $rsNach = array_filter(array_column($nachher, 'rs'), static fn ($v) => $v !== null);
            foreach ($nachher as $t) {
                // Extrapolation: Tage weit ausserhalb des Wetterbereichs der Basis zaehlen nicht (LBNL: 90–110 % des Bereichs)
                $spanne = max(1.0, $res['modell']['kdMax'] - $res['modell']['kdMin']);
                if ($t['kd'] < $res['modell']['kdMin'] - 0.1 * $spanne || $t['kd'] > $res['modell']['kdMax'] + 0.1 * $spanne) {
                    $ausserhalb++;
                    $draussen[] = $t;
                    continue;
                }
                $vorhersage = max(0.0, $a + $b * $t['kd']);
                $erwartet += $vorhersage;
                $s = $vorhersage - $t['eh'];
                $kwh += $s;
                // Strompreis mit dem erwarteten Verbrauch gewichtet: Ein Mittel ueber die Einsparung je Tag kippt,
                // wenn sich Mehr- und Minderverbrauch fast aufheben (Division durch fast 0)
                $preisGewicht += $vorhersage * ($t['preis'] ?? $preisErsatz);
            }
            $n = count($nachher) - $ausserhalb;
            $res['ausserhalb'] = $ausserhalb;
            $res['imBereich'] = $n;
            // Tage ausserhalb des Wetterbereichs: mit der gemessenen Einsparquote auf ihren Verbrauch hochrechnen (gekennzeichnet)
            $quote = $erwartet > 0 ? $kwh / $erwartet : 0.0;
            $res['kwhHoch'] = 0.0;
            $res['euroHoch'] = 0.0;
            if ($n > 0 && $quote < 0.95) {
                foreach ($draussen as $t) {
                    $s = $t['eh'] * $quote / (1 - $quote);
                    $res['kwhHoch'] += $s;
                    $res['euroHoch'] += $s * ($t['preis'] ?? $preisErsatz);
                }
            }
            $res['erwartet'] = $erwartet;
            $res['gemessenIn'] = $erwartet - $kwh;
            $res['kwh'] = $kwh;          // im gelernten Wetterbereich (ohne Hochrechnung)
            $res['preisMittel'] = $erwartet > 0 ? $preisGewicht / $erwartet : $preisErsatz;
            $res['euroMittel'] = $kwh * $res['preisMittel'];
            $res['prozent'] = -$quote * 100;
            // Unsicherheit der Summe (68 % / 1 Sigma, wie Guideline 14): Streuung der Tageswerte um das Modell
            $res['unsicherheit'] = $rmse * sqrt($n * (1 + $n / max(1, $m)));
            // zurueckhaltend: nur die Untergrenze (Ergebnis minus 1 Sigma) zaehlt als gespart
            $res['kwhKons'] = max(0.0, $kwh - $res['unsicherheit']);
            $res['euro'] = $res['kwhKons'] * $res['preisMittel'];
            $res['guete'] = ($res['modell']['r2'] ?? 0) >= 0.7 && ($res['modell']['cvrmse'] ?? 100) <= 25 ? 'gut' : 'schwach';
            // Raumsoll geaendert? Dann steckt im Ergebnis auch eine Komfortaenderung
            if ($rsVor && $rsNach) {
                $res['raumsollDelta'] = array_sum($rsNach) / count($rsNach) - array_sum($rsVor) / count($rsVor);
            }
        }
        // Wirkung je Aenderung: Heizstrom je Gradtag zwischen dieser und der naechsten Aenderung
        usort($log, static fn ($a, $b) => $a['t'] <=> $b['t']);
        $res['schritte'] = [];
        foreach ($log as $i => $l) {
            $von = date('Y-m-d', $l['t']);
            $bis = isset($log[$i + 1]) ? date('Y-m-d', $log[$i + 1]['t']) : '9999';
            $abschnitt = array_filter($tageListe, static fn ($k) => $k > $von && $k < $bis, ARRAY_FILTER_USE_KEY);
            $schritt = ['t' => $l['t'], 'text' => $l['text'], 'tage' => count($abschnitt), 'spez' => $spez($abschnitt),
                'frueh' => $stich === null || $l['t'] < $stich];
            // wetterbereinigt: gemessener Heizstrom dieses Abschnitts gegen das Vorher-Modell (nur Tage im gelernten Wetterbereich)
            if (isset($res['modell']) && !$schritt['frueh']) {
                $md = $res['modell'];
                $spanne = max(1.0, $md['kdMax'] - $md['kdMin']);
                $soll = 0.0;
                $ist = 0.0;
                $nT = 0;
                foreach ($abschnitt as $t) {
                    if ($t['kd'] >= $md['kdMin'] - 0.1 * $spanne && $t['kd'] <= $md['kdMax'] + 0.1 * $spanne) {
                        $soll += max(0.0, $md['a'] + $md['b'] * $t['kd']);
                        $ist += $t['eh'];
                        $nT++;
                    }
                }
                if ($soll > 0 && $nT > 0) {
                    $schritt['prozent'] = ($ist / $soll - 1) * 100;
                    $schritt['tageModell'] = $nT;
                }
            }
            $res['schritte'][] = $schritt;
        }
        return $res;
    }

    /**
     * Aenderungen fuer die Wirkungs-Auswertung: zeitlich sortiert, ohne alte Eintraege, die nur Raum-Soll oder
     * Betriebsart gewechselt haben (bis Build 52 als "Heizkurve geändert (… / a / b / c / Soll)" gemeldet).
     */
    private function OptimierungsLog(array $log): array
    {
        usort($log, static fn ($a, $b) => $a['t'] <=> $b['t']);
        $raus = [];
        $vorige = null;
        foreach ($log as $l) {
            if (($l['art'] ?? '') === 'kurve' && preg_match('/^Heizkurve geändert \(Auslegung \/ Fußpunkt \/ Anhebung: (.*)\)$/u', $l['text'] ?? '', $m)) {
                $teile = array_map('trim', explode(' / ', $m[1]));
                $kurve = implode('/', array_slice($teile, 0, 3));
                if (count($teile) > 3 && $kurve === $vorige) {
                    continue;   // nur Raum-Soll/Betriebsart anders
                }
                $vorige = $kurve;
                // alter Text mit Raum-Soll als viertem Wert: nur die Kurve zeigen
                $l['text'] = 'Heizkurve geändert (Auslegung / Fußpunkt / Anhebung: ' . str_replace('.', ',', implode(' / ', array_slice($teile, 0, 3))) . ')';
            }
            $raus[] = $l;
        }
        return $raus;
    }

    private function SparAuswertung(): array
    {
        $b = json_decode($this->ReadAttributeString('Bilanz'), true) ?: [];
        $tage = json_decode($this->ReadAttributeString('Tage'), true) ?: [];
        $pe = $this->PreisStrom();
        $po = $this->PreisOelJeKWh();
        $eta = $this->ReadPropertyFloat('OilEfficiency') / 100;
        $v = fn (string $id) => $this->Hat($id) ? (float) $this->GetValue($id) : null;
        $res = ['preise' => $pe !== null && $po !== null, 'pe' => $pe, 'po' => $po, 'eta' => $eta, 'heizwert' => $this->ReadPropertyFloat('OilCalorific'),
            'abschlag' => min(50, max(0, $this->ReadPropertyFloat('HeatSafety'))),
            'quelle' => $this->ReadPropertyInteger('PowerSource') === 1 && count($this->Zaehler()) > 0 ? 'extern' : 'intern'];
        // gemessener Mittelpreis (nach Verbrauch gewichtet) – bei Zeitfenster-Tarifen springt der aktuelle Preis
        $mittel = $this->PreisStromMittel($tage);
        $res['peMittel'] = $mittel['preis'] ?? null;
        $res['peMittelTage'] = $mittel['tage'] ?? 0;
        $peSchaetz = $mittel['preis'] ?? $pe;
        // Schaetzung seit Inbetriebnahme aus den Lebenszeitzaehlern (Strom mit dem gemessenen Mittelpreis, Oel mit heutigem Preis)
        $w = ($v('B_HeizenEnergie') ?? 0) + ($v('B_WWKEnergie') ?? 0);
        $s = max(0.0, ($v('B_GesamtVerbrauch') ?? 0) - ($v('B_VerbrauchKompKuehlen') ?? 0));
        if ($res['preise'] && $w > 0 && $s > 0 && !$this->PreisWarnungen()) {
            $poSchaetz = $this->ReadPropertyInteger('OilPurchaseMode') === 1 && isset($b['tank']['preis']) ? $b['tank']['preis'] / max(1, $res['heizwert']) : $po;
            $wv = $w * (1 - $res['abschlag'] / 100);
            $res['schaetzung'] = ['waerme' => $w, 'waermeV' => $wv, 'strom' => $s, 'oelLiter' => $wv / $eta / max(1, $res['heizwert']), 'kostenOel' => $wv / $eta * $poSchaetz, 'kostenWP' => $s * $peSchaetz,
                'preisOelL' => $poSchaetz * max(1, $res['heizwert']), 'preisStrom' => $peSchaetz, 'preisStromMittel' => $mittel !== null];
            $res['schaetzung']['ersparnis'] = $res['schaetzung']['kostenOel'] - $res['schaetzung']['kostenWP'];
        }
        // gemessen seit Beginn der Bilanz
        $jahr = date('Y');
        $monate = [];
        $ej = 0.0;
        foreach ($tage as $datum => $t) {
            $m = substr($datum, 0, 7);
            $monate[$m] ??= ['m' => $m, 'kwp' => 0.0, 'koel' => 0.0, 'w' => 0.0, 'e' => 0.0];
            foreach (['kwp', 'koel', 'w', 'e'] as $k) {
                $monate[$m][$k] += $t[$k];
            }
            if (str_starts_with($datum, $jahr)) {
                $ej += $t['koel'] - $t['kwp'];
            }
        }
        $heute = $tage[date('Y-m-d')] ?? null;
        // Zwischenwerte je Zeitraum fuer den Rechenweg (aeltere Tage ohne Einzelwerte werden aus der Waerme abgeleitet)
        $periode = function (array $liste) use ($eta, $res): array {
            $p = ['wb' => 0.0, 'wv' => 0.0, 'l' => 0.0, 'koel' => 0.0, 'ev' => 0.0, 'kwp' => 0.0];
            foreach ($liste as $t) {
                $wb = $t['wb'] ?? $t['w'];
                $wv = $t['wv'] ?? $wb * (1 - $res['abschlag'] / 100);
                $p['wb'] += $wb;
                $p['wv'] += $wv;
                $p['l'] += $t['l'] ?? $wv / $eta / max(1, $res['heizwert']);
                $p['koel'] += $t['koel'];
                $p['ev'] += $t['ev'] ?? $t['e'];
                $p['kwp'] += $t['kwp'];
            }
            return $p;
        };
        $res['perioden'] = [
            'heute'  => $periode($heute ? [$heute] : []),
            'jahr'   => $periode(array_filter($tage, static fn ($k) => str_starts_with($k, $jahr), ARRAY_FILTER_USE_KEY)),
            'gesamt' => $periode(array_filter($tage, static fn ($t) => $t['koel'] > 0 || $t['kwp'] > 0)),
        ];
        $res['gemessen'] = ['seit' => $b['seit'] ?? null, 'kwp' => $b['kwp'] ?? 0.0, 'koel' => $b['koel'] ?? 0.0, 'ersparnis' => ($b['koel'] ?? 0.0) - ($b['kwp'] ?? 0.0),
            'jahr' => $ej, 'heute' => $heute ? $heute['koel'] - $heute['kwp'] : 0.0];
        $res['monate'] = array_values(array_slice($monate, -12));
        $res['optimierung'] = $this->Optimierung($tage);
        $res['diag'] = $b['diag'] ?? null;
        $res['preisWarnungen'] = $res['preise'] ? $this->PreisWarnungen() : [];
        $res['archiv'] = $b['archiv'] ?? null;
        $res['tank'] = ['modus' => $this->ReadPropertyInteger('OilPurchaseMode'), 'fuellung' => $this->ReadPropertyInteger('OilFillLiters')] + ($b['tank'] ?? []);
        return $res;
    }

    // =========================================================================
    // Symcon-Archiv: Verlauf geloggter Variablen fuer Abgleich und Ersparnis
    // =========================================================================

    /** Instanz der Archivsteuerung (0 = keine oder in der Instanz abgeschaltet) */
    private function Archiv(): int
    {
        if (!$this->ReadPropertyBoolean('UseArchive')) {
            return 0;
        }
        $liste = IPS_GetInstanceListByModuleID(self::ARCHIV_MODUL);
        return $liste[0] ?? 0;
    }

    private function Geloggt(int $var): bool
    {
        $a = $this->Archiv();
        return $a > 0 && $var > 0 && IPS_VariableExists($var) && (bool) @AC_GetLoggingStatus($a, $var);
    }

    private function EigeneID(string $ident): int
    {
        return $this->Hat($ident) ? (int) IPS_GetObjectIDByIdent($ident, $this->InstanceID) : 0;
    }

    /** Geloggte Rohwerte aufsteigend [[Zeit, Wert], ...], inklusive des letzten Werts vor $von */
    private function ArchivWerte(int $var, int $von, int $bis): array
    {
        $a = $this->Archiv();
        $werte = [];
        $ende = $bis;
        for ($seite = 0; $seite < 20; $seite++) {   // je Abfrage hoechstens 10000 Eintraege
            $teil = @AC_GetLoggedValues($a, $var, $von, $ende, 10000);
            if (!is_array($teil) || !$teil) {
                break;
            }
            foreach ($teil as $e) {
                $werte[] = [(int) $e['TimeStamp'], $e['Value']];
            }
            if (count($teil) < 10000) {
                break;
            }
            $ende = (int) min(array_column($teil, 'TimeStamp')) - 1;
        }
        $vor = @AC_GetLoggedValues($a, $var, 0, $von - 1, 1);
        if (is_array($vor) && $vor) {
            $werte[] = [(int) $vor[0]['TimeStamp'], $vor[0]['Value']];
        }
        usort($werte, static fn (array $x, array $y): int => $x[0] <=> $y[0]);
        return $werte;
    }

    /** Wert je Rasterzeitpunkt: zuletzt geloggter Wert davor (null = noch keiner) */
    private static function AmRaster(array $werte, array $raster): array
    {
        $out = [];
        $i = 0;
        $n = count($werte);
        $akt = null;
        foreach ($raster as $t) {
            while ($i < $n && $werte[$i][0] <= $t) {
                $akt = $werte[$i][1];
                $i++;
            }
            $out[] = $akt;
        }
        return $out;
    }

    /** Tageswerte aus den aggregierten Daten: ['Y-m-d' => Zuwachs] (Zaehler) */
    private function ArchivTagesZuwachs(int $var, int $von, int $bis): array
    {
        $a = $this->Archiv();
        $zeilen = @AC_GetAggregatedValues($a, $var, 1, $von, $bis, 0);
        if (!is_array($zeilen)) {
            return [];
        }
        usort($zeilen, static fn (array $x, array $y): int => $x['TimeStamp'] <=> $y['TimeStamp']);
        $zaehler = (int) @AC_GetAggregationType($a, $var) === 1;
        $out = [];
        $vorher = null;
        $vorherTag = null;
        foreach ($zeilen as $z) {
            $tag = date('Y-m-d', (int) $z['TimeStamp']);
            if ($zaehler) {
                $out[$tag] = (float) $z['Avg'];   // Aggregation "Zaehler": Avg ist der Zuwachs des Tages
                continue;
            }
            // Aggregation "Standard": Zuwachs = Tageshoechststand minus Hoechststand des Vortags (nur bei lueckenlosen Tagen)
            if ($vorher !== null && $vorherTag === date('Y-m-d', strtotime($tag . ' -1 day'))) {
                $out[$tag] = (float) $z['Max'] - $vorher;
            }
            $vorher = (float) $z['Max'];
            $vorherTag = $tag;
        }
        return $out;
    }

    /** Tagesmittel aus den aggregierten Daten: ['Y-m-d' => Mittelwert] */
    private function ArchivTagesMittel(int $var, int $von, int $bis): array
    {
        $zeilen = @AC_GetAggregatedValues($this->Archiv(), $var, 1, $von, $bis, 0);
        $out = [];
        foreach (is_array($zeilen) ? $zeilen : [] as $z) {
            $out[date('Y-m-d', (int) $z['TimeStamp'])] = (float) $z['Avg'];
        }
        return $out;
    }

    /** Letzte Aenderung, nach der der Abgleich neu messen muss (Ventil, Heizkurve, Sollwert, Neustart) */
    /**
     * Wann wurden Heizkurve oder Raum-Soll zuletzt geaendert? Das Modul merkt es sich selbst, denn die Einstellungen des
     * Thermostats stehen oft nicht im Archiv – dann wuerde der Verlauf vor der Aenderung mit dem neuen Soll verglichen
     * (Soll abgesenkt -> alle Raeume sofort "zu warm", Empfehlung "Heizkurve absenken").
     */
    private function SollGeaendertSeit(): int
    {
        $sig = $this->AbgleichKurve();
        $st = json_decode($this->ReadAttributeString('SollStand'), true) ?: [];
        if (($st['sig'] ?? null) === $sig) {
            return (int) ($st['t'] ?? 0);
        }
        if (isset($st['sig'])) {
            $t = time();
        } else {
            // erster Aufruf nach dem Update: die eigene Messung beginnt bei jeder Aenderung neu – ihr Beginn ist die letzte bekannte
            $eigen = json_decode($this->ReadAttributeString('Abgleich'), true) ?: [];
            $t = ($eigen['kurve'] ?? null) === $sig ? (int) ($eigen['start'] ?? 0) : 0;
        }
        $this->WriteAttributeString('SollStand', json_encode(['sig' => $sig, 't' => $t]));
        return $t;
    }

    private function AbgleichLetzteAenderung(): int
    {
        $t = max($this->ReadAttributeInteger('AbgleichNeustart'), $this->SollGeaendertSeit());
        foreach (json_decode($this->ReadAttributeString('AbgleichLog'), true) ?: [] as $l) {
            if (in_array($l['art'] ?? '', ['ventil', 'kurve'], true)) {
                $t = max($t, (int) $l['t']);
            }
        }
        return $t;
    }

    /** Aenderungen an Heizkurve oder Sollwert, die vor dem Modul passiert sind, stehen nur im Archiv */
    private function ArchivKurvenAenderung(int $seit): int
    {
        $modus = $this->Hat('T_HK1Betriebsart') ? $this->GetValue('T_HK1Betriebsart') : null;
        $idents = ['T_HK1Auslegungstemperatur', 'T_HK1Fusspunkt', 'T_HK1Temperaturanhebung',
            match ($modus) { 1 => 'T_HK1ManuelleTemp', 2 => 'T_HK1Komforttemperatur', default => 'T_HK1GewaehltRaumTemp' }];
        $t = 0;
        foreach ($idents as $ident) {
            $id = $this->EigeneID($ident);
            if (!$this->Geloggt($id)) {
                continue;
            }
            $werte = $this->ArchivWerte($id, $seit, time());
            for ($i = 1, $n = count($werte); $i < $n; $i++) {
                if ($werte[$i][0] >= $seit && abs((float) $werte[$i][1] - (float) $werte[$i - 1][1]) > 0.01) {
                    $t = max($t, $werte[$i][0]);
                }
            }
        }
        return $t;
    }

    /**
     * Abgleich aus dem Archiv: dieselbe Auswertung wie die eigene Messung (10-Minuten-Raster, nur Heizzeit,
     * keine Absenkphasen, Einschwingzeit nach Aenderungen), aber rueckwirkend bis 14 Tage.
     * null = nicht moeglich (Archiv aus oder nicht alle Raumfuehler geloggt) -> eigene Messung.
     */
    private function AbgleichArchivDaten(): ?array
    {
        $rooms = $this->AbgleichRooms();
        if (!$rooms || $this->Archiv() === 0) {
            return null;
        }
        foreach ($rooms as $room) {
            if (!$this->Geloggt((int) $room['Variable'])) {
                return null;
            }
        }
        $jetzt = time();
        $aenderung = $this->AbgleichLetzteAenderung();
        $schluessel = $aenderung . '/' . $this->AbgleichKurve() . '/' . md5($this->ReadPropertyString('Rooms')) . '/' . $this->Einschwingzeit();
        $cache = json_decode($this->GetBuffer('AbgleichArchiv'), true) ?: [];
        if (($cache['k'] ?? '') === $schluessel && $jetzt - (int) ($cache['t'] ?? 0) < self::ABGLEICH_TAKT) {
            return $cache['d'];
        }
        $grenze = $jetzt - self::ARCHIV_TAGE_ABGLEICH * 86400;
        $aenderung = max($aenderung, $this->ArchivKurvenAenderung($grenze));
        $start = max($aenderung, $grenze);
        $ab = $aenderung > $grenze ? $aenderung + $this->Einschwingzeit() * 3600 : $grenze;
        $data = ['v' => 3, 'quelle' => 'archiv', 'start' => $start, 'kurve' => $this->AbgleichKurve(), 'n' => 0, 'aussen' => 0.0, 'raeume' => []];
        if ($ab >= $jetzt) {
            $data['einschwingen'] = true;
        } else {
            $erstes = $ab - $ab % self::ABGLEICH_TAKT + self::ABGLEICH_TAKT;
            // nicht range(): PHP 8.3 bricht ab, wenn der Schritt groesser als die Spanne ist (kurz nach einer Aenderung)
            $raster = [];
            for ($t = $erstes; $t <= $jetzt; $t += self::ABGLEICH_TAKT) {
                $raster[] = $t;
            }
            // Bedingungen aus dem Verlauf; nicht geloggte Einstellungen mit ihrem aktuellen Wert
            $reihen = [];
            foreach (['T_HK1Betriebsart', 'T_Abwesend', 'T_HK1Urlaubsmodus', 'T_HK1Sommerbetrieb', 'T_GedaempfteAussen', 'B_Aussentemperatur',
                'T_HK1Sommertemperatur', 'T_HK1Komforttemperatur', 'T_HK1GewaehltRaumTemp'] as $ident) {
                if (!$this->Hat($ident)) {
                    continue;
                }
                $id = $this->EigeneID($ident);
                $reihen[$ident] = $this->Geloggt($id) ? self::AmRaster($this->ArchivWerte($id, $ab, $jetzt), $raster)
                    : array_fill(0, count($raster), $this->GetValue($ident));
            }
            $raum = [];
            foreach ($rooms as $room) {
                $raum[(int) $room['Variable']] = self::AmRaster($this->ArchivWerte((int) $room['Variable'], $ab, $jetzt), $raster);
            }
            $nachAbsenkung = max(2, intdiv($this->Einschwingzeit(), 4)) * 3600;
            $absenkBis = 0;
            foreach ($raster as $k => $t) {
                $wert = static fn (string $i) => $reihen[$i][$k] ?? null;
                if (self::AbsenkungPruefen($wert)) {
                    $absenkBis = $t + $nachAbsenkung;
                }
                if (!self::HeizzeitPruefen($wert) || $t < $absenkBis) {
                    continue;
                }
                $data['n']++;
                $data['aussen'] += (float) ($wert('B_Aussentemperatur') ?? 0.0);
                foreach ($rooms as $room) {
                    $id = (int) $room['Variable'];
                    if ($raum[$id][$k] === null) {
                        continue;
                    }
                    $eigen = (float) ($room['Target'] ?? 0);
                    $soll = $eigen > 0 ? $eigen : (float) ($wert('T_HK1GewaehltRaumTemp') ?? 20.5);
                    if ($soll < 5 || $soll > 30) {
                        continue;
                    }
                    $ist = (float) $raum[$id][$k] + (float) ($room['Offset'] ?? 0);
                    $key = (string) $id;
                    $data['raeume'][$key] ??= ['summe' => 0.0, 'abw' => 0.0, 'soll' => 0.0, 'n' => 0];
                    $data['raeume'][$key]['summe'] += $ist;
                    $data['raeume'][$key]['abw'] += $ist - $soll;
                    $data['raeume'][$key]['soll'] += $soll;
                    $data['raeume'][$key]['n']++;
                }
            }
            $data['von'] = $raster[0] ?? $ab;
        }
        if (!$this->AbgleichHeizzeit()) {
            $data['pause'] = true;
        } elseif ($this->Absenkung()) {
            $data['absenkung'] = true;
        }
        $this->SetBuffer('AbgleichArchiv', json_encode(['k' => $schluessel, 't' => $jetzt, 'd' => $data]));
        return $data;
    }

    /** Verlauf aus dem Archiv einlesen (Button, einmal nach dem Speichern und taeglich fuer fehlende Tage) */
    public function ArchivEinlesen(): string
    {
        $this->SetTimerInterval('ArchivTimer', 0);
        $this->SetBuffer('AbgleichArchiv', '');
        $text = $this->ArchivTageNachfuellen();
        $ab = $this->AbgleichAuswertung();
        $text .= "\n" . (($ab['quelle'] ?? '') === 'archiv'
            ? 'Hydraulischer Abgleich: aus dem Archiv (' . $ab['stunden'] . ' h Heizzeit ausgewertet)'
            : 'Hydraulischer Abgleich: eigene Messung (' . ($this->Archiv() === 0 ? 'Archiv nicht genutzt' : 'nicht alle Raumfühler werden geloggt') . ')');
        $this->SendDebug('Archiv', $text, 0);
        $this->UpdateVisualizationValue(json_encode(['__ab' => $ab, '__sp' => $this->SparAuswertung()], JSON_UNESCAPED_UNICODE));
        return trim($text);
    }

    /**
     * Fehlende Tage der Energie-Bilanz (bis 2 Jahre zurueck) aus Tageswerten des Archivs ergaenzen:
     * Waerme, Strom, Aussentemperatur und Raumsoll fuer die Optimierungsauswertung; Kosten nur,
     * wenn auch beide Preisvariablen geloggt sind. Vorhandene Tage werden nie ueberschrieben.
     */
    private function ArchivTageNachfuellen(): string
    {
        if ($this->Archiv() === 0) {
            return 'Archiv: nicht verfügbar oder in der Instanz abgeschaltet';
        }
        $id = fn (string $ident): int => $this->EigeneID($ident);
        $extern = $this->ReadPropertyInteger('PowerSource') === 1 && count($this->Zaehler()) > 0;
        $fehlt = [];
        foreach (['B_HeizenEnergie' => 'Energie Heizen', 'B_Aussentemperatur' => 'Außentemperatur'] + ($extern ? [] : ['B_GesamtVerbrauch' => 'Gesamtverbrauch']) as $ident => $name) {
            if (!$this->Geloggt($id($ident))) {
                $fehlt[] = $name;
            }
        }
        foreach ($extern ? $this->Zaehler() : [] as $z) {
            if (!$this->Geloggt((int) $z['Energy'])) {
                $fehlt[] = 'Zähler ' . ($z['Name'] ?? '');
            }
        }
        if ($fehlt) {
            return 'Energie-Verlauf: nicht übernommen – bitte loggen: ' . implode(', ', $fehlt);
        }
        $tage = json_decode($this->ReadAttributeString('Tage'), true) ?: [];
        $heute = strtotime('today');
        $fehlend = [];
        for ($i = self::ARCHIV_TAGE_BILANZ; $i >= 1; $i--) {
            $d = date('Y-m-d', strtotime('-' . $i . ' days', $heute));
            if (!isset($tage[$d])) {
                $fehlend[] = $d;
            }
        }
        if (!$fehlend) {
            return 'Energie-Verlauf: vollständig';
        }
        $von = strtotime($fehlend[0] . ' -3 days');
        $bis = $heute - 1;
        $zuwachs = fn (string $ident): array => $this->Geloggt($id($ident)) ? $this->ArchivTagesZuwachs($id($ident), $von, $bis) : [];
        $dH = $zuwachs('B_HeizenEnergie');
        $dW = $zuwachs('B_WWKEnergie');
        $dI = $zuwachs('B_GesamtVerbrauch');
        $dKH = $zuwachs('B_VerbrauchKompHeizen');
        $dEH = $zuwachs('B_VerbrauchEHeizer');
        $dK = $zuwachs('B_VerbrauchKompKuehlen');
        $heizStrom = $this->Geloggt($id('B_VerbrauchKompHeizen'));
        $dX = [];
        $dXn = [];
        foreach ($extern ? $this->Zaehler() : [] as $z) {
            $f = (int) ($z['Unit'] ?? 0) === 1 ? 0.001 : 1.0;
            foreach ($this->ArchivTagesZuwachs((int) $z['Energy'], $von, $bis) as $d => $v) {
                $dX[$d] = ($dX[$d] ?? 0.0) + $v * $f;
                $dXn[$d] = ($dXn[$d] ?? 0) + 1;
            }
        }
        $mA = $this->ArchivTagesMittel($id('B_Aussentemperatur'), $von, $bis);
        $mR = $this->Geloggt($id('T_HK1GewaehltRaumTemp')) ? $this->ArchivTagesMittel($id('T_HK1GewaehltRaumTemp'), $von, $bis) : [];
        // Preise (nur wenn geloggt): Strom je Tag, Heizoel je Liter
        $pe = [];
        $po = [];
        if ($this->Geloggt($this->ReadPropertyInteger('PriceElectricityVar')) && $this->Geloggt($this->ReadPropertyInteger('PriceOilVar'))) {
            foreach ($this->ArchivTagesMittel($this->ReadPropertyInteger('PriceElectricityVar'), strtotime('-365 days', $von), $bis) as $d => $v) {
                $pe[$d] = $this->StrompreisAus($v);
            }
            foreach ($this->ArchivTagesMittel($this->ReadPropertyInteger('PriceOilVar'), strtotime('-365 days', $von), $bis) as $d => $v) {
                $po[$d] = $this->OelpreisJeKWhAus($v) * max(1.0, $this->ReadPropertyFloat('OilCalorific'));
            }
            ksort($po);
        }
        $tank = $this->ReadPropertyInteger('OilPurchaseMode') === 1;
        $abschlag = min(50, max(0, $this->ReadPropertyFloat('HeatSafety'))) / 100;
        $eta = max(0.3, $this->ReadPropertyFloat('OilEfficiency') / 100);
        $hw = max(1.0, $this->ReadPropertyFloat('OilCalorific'));
        $b = json_decode($this->ReadAttributeString('Bilanz'), true) ?: [];
        $neu = 0;
        $mitKosten = 0;
        $erster = null;
        foreach ($fehlend as $d) {
            if (!isset($dH[$d], $mA[$d])) {
                continue;
            }
            $dElInt = $dI[$d] ?? 0.0;
            $dEl = $extern ? (($dXn[$d] ?? 0) === count($this->Zaehler()) ? $dX[$d] : null) : ($dI[$d] ?? null);
            if ($dEl === null) {
                continue;
            }
            $dHeat = $dH[$d] + ($dW[$d] ?? 0.0);
            if ($dHeat < 0 || $dEl < 0 || $dH[$d] < 0 || $dHeat > 1000 || $dEl > 300) {
                continue;   // Zaehlertausch, Neustart oder unplausibel
            }
            $faktor = $extern && $dElInt > 0 ? $dEl / $dElInt : 1.0;
            $e = max(0.0, $dEl - max(0.0, $dK[$d] ?? 0.0) * $faktor);
            $eh = $heizStrom && $dElInt > 0 ? $dEl * min(1.0, max(0.0, ($dKH[$d] ?? 0.0) + ($dEH[$d] ?? 0.0)) / $dElInt)
                : ($dHeat > 0 ? $e * $dH[$d] / $dHeat : 0.0);
            $tag = ['w' => $dHeat, 'wh' => $dH[$d], 'e' => $e, 'eh' => $eh, 'kwp' => 0.0, 'koel' => 0.0, 'ta' => $mA[$d] * 96, 'tn' => 96, 'a' => 1];
            if (isset($mR[$d])) {
                $tag['rs'] = $mR[$d];
                $tag['rn'] = 1;
            }
            // Oelpreis: Tagespreis bzw. beim Tankkauf (zurueckhaltend) der guenstigste Tagespreis der 12 Monate davor
            $pO = null;
            if ($tank) {
                $abTag = date('Y-m-d', strtotime($d . ' -365 days'));
                foreach ($po as $k => $v) {
                    if ($k > $d) {
                        break;
                    }
                    if ($k >= $abTag && $v > 0) {
                        $pO = $pO === null ? $v : min($pO, $v);
                    }
                }
            } else {
                $pO = $po[$d] ?? null;
            }
            $pE = $pe[$d] ?? null;
            if ($pE !== null && $pO !== null && $pE >= 0.03 && $pE <= 2 && $pO >= 0.3 && $pO <= 3) {
                $wv = $dHeat * (1 - $abschlag);
                $liter = $wv / $eta / $hw;
                $tag['kwp'] = $e * $pE;
                $tag['koel'] = $liter * $pO;
                $tag += ['wv' => $wv, 'l' => $liter, 'ev' => $e, 'wb' => $dHeat];
                if (isset($po[$d])) {
                    $tag['olmin'] = $po[$d];
                }
                foreach (['kwp' => $tag['kwp'], 'koel' => $tag['koel'], 'wb' => $dHeat, 'wv' => $wv, 'l' => $liter, 'ev' => $e] as $k => $v) {
                    $b[$k] = ($b[$k] ?? 0.0) + $v;
                }
                $b['seit'] = min($b['seit'] ?? time(), strtotime($d));
                $mitKosten++;
            }
            $tage[$d] = $tag;
            $erster ??= $d;
            $neu++;
        }
        if ($neu === 0) {
            return 'Energie-Verlauf: im Archiv keine verwertbaren Tageswerte für die fehlenden Tage';
        }
        ksort($tage);
        $tage = array_slice($tage, -800, null, true);
        $b['archiv'] = ['t' => time(), 'tage' => ($b['archiv']['tage'] ?? 0) + $neu, 'kosten' => ($b['archiv']['kosten'] ?? 0) + $mitKosten,
            'von' => min($b['archiv']['von'] ?? $erster, $erster)];
        $this->WriteAttributeString('Tage', json_encode($tage));
        $this->WriteAttributeString('Bilanz', json_encode($b));
        return sprintf('Energie-Verlauf: %d Tage ab %s aus dem Archiv übernommen%s', $neu, date('d.m.Y', strtotime($erster)),
            $mitKosten ? sprintf(', davon %d mit Kosten', $mitKosten) : ' (ohne Kosten: Preisvariablen werden nicht geloggt)');
    }

    private function ScheduleNewDay(): void
    {
        $this->SetTimerInterval('DayTimer', (strtotime('tomorrow') - time() + 5) * 1000);
    }

    /**
     * Kompressorstarts seit Tagesbeginn aus den Gesamtzaehlern. Basis ist der erste Zaehlerstand des Tages
     * (wird gemerkt, wenn nach Mitternacht der erste Wert kommt).
     */
    private function CalculateStartsToday(): array
    {
        $now = [
            'gesamt' => $this->Hat('B_KompressorStarts') ? (int) $this->GetValue('B_KompressorStarts') : null,
            'ww'     => $this->Hat('B_WWKStartsWP') ? (int) $this->GetValue('B_WWKStartsWP') : null,
        ];
        $base = json_decode($this->ReadAttributeString('StartsTag'), true) ?: [];
        $today = date('Y-m-d');
        if (($base['tag'] ?? '') !== $today) {
            $base = ['tag' => $today] + $now;
        }
        $changed = [];
        foreach (['gesamt' => 'B_KompressorStartsHeute', 'ww' => 'B_KompressorStartsWWHeute'] as $key => $ident) {
            if ($now[$key] === null || !$this->Hat($ident)) {
                continue;
            }
            // Zaehler fehlte bisher oder wurde zurueckgesetzt -> ab jetzt zaehlen
            if (!isset($base[$key]) || $now[$key] < $base[$key]) {
                $base[$key] = $now[$key];
            }
            $this->SetValue($ident, $now[$key] - $base[$key]);
            $changed[] = $ident;
        }
        $this->WriteAttributeString('StartsTag', json_encode($base));
        return $changed;
    }

    private function CalculateCOP(): void
    {
        // Jahresarbeitszahl seit Inbetriebnahme: erzeugte Waerme (nrgtotal) / Strom (metertotal), beide inkl. WW, Kuehlen, Heizstab
        foreach (['B_GesamtEnergie', 'B_GesamtVerbrauch', 'B_COP'] as $ident) {
            if (!$this->Hat($ident)) {
                return;
            }
        }
        $heat = (float) $this->GetValue('B_GesamtEnergie');
        $elec = $this->GetValue('B_GesamtVerbrauch');
        if ($elec > 0) {
            $this->SetValue('B_COP', round($heat / $elec, 2));
        }
    }

    /**
     * Legt Variablen direkt unter der Instanz an (GetIDForIdent findet nur direkte Kinder).
     * Deaktivierte Geraete werden entfernt.
     */
    private function MaintainEntities(array $entities, bool $keep, int &$position): void
    {
        foreach ($entities as $ident => [$name, $type, $profile, $writable]) {
            $position++;
            $this->MaintainVariable($ident, $this->Translate($name), $type, $profile, $position, $keep);
            if ($keep && $writable) {
                $this->EnableAction($ident);
            }
        }
    }

    /**
     * Fruehere Versionen haben Variablen in Unterkategorien verschoben. Diese wieder
     * direkt unter die Instanz holen und die leeren Kategorien entfernen.
     */
    private function MigrateCategories(): void
    {
        foreach (IPS_GetChildrenIDs($this->InstanceID) as $childID) {
            $ident = IPS_GetObject($childID)['ObjectIdent'];
            if (!IPS_CategoryExists($childID) || !str_starts_with($ident, 'DevCat')) {
                continue;
            }
            foreach (IPS_GetChildrenIDs($childID) as $subID) {
                if (IPS_CategoryExists($subID) && str_starts_with(IPS_GetObject($subID)['ObjectIdent'], 'SubCat')) {
                    foreach (IPS_GetChildrenIDs($subID) as $varID) {
                        IPS_SetParent($varID, $this->InstanceID);
                    }
                    if (count(IPS_GetChildrenIDs($subID)) === 0) {
                        IPS_DeleteCategory($subID);
                    }
                } else {
                    IPS_SetParent($subID, $this->InstanceID);
                }
            }
            if (count(IPS_GetChildrenIDs($childID)) === 0) {
                IPS_DeleteCategory($childID);
            }
        }
    }

    private function RegisterProfiles(): void
    {
        foreach (self::PROFILES_NUMERIC as $name => [$type, $icon, $suffix, $min, $max, $step, $digits]) {
            if (!IPS_VariableProfileExists($name)) {
                IPS_CreateVariableProfile($name, $type);
            }
            IPS_SetVariableProfileIcon($name, $icon);
            IPS_SetVariableProfileText($name, '', $suffix);
            IPS_SetVariableProfileValues($name, $min, $max, $step);
            if ($type === VARIABLETYPE_FLOAT) {
                IPS_SetVariableProfileDigits($name, $digits);
            }
        }
        foreach (self::PROFILES_ENUM as $name => $entries) {
            if (!IPS_VariableProfileExists($name)) {
                IPS_CreateVariableProfile($name, VARIABLETYPE_INTEGER);
            }
            foreach (IPS_GetVariableProfile($name)['Associations'] as $a) {
                IPS_SetVariableProfileAssociation($name, $a['Value'], '', '', -1);
            }
            foreach ($entries as [$value, $label, $color]) {
                IPS_SetVariableProfileAssociation($name, $value, $label, '', $color);
            }
        }
    }
}
