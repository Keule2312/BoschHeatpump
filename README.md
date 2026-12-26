# BoschHeatpump

IP-Symcon-Modul für Bosch/Buderus-Wärmepumpen (z. B. CS5800i/CS6800i, WLW176i/186i), angebunden über [EMS-ESP](https://emsesp.org) per MQTT.

### Inhaltsverzeichnis

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Software-Installation](#3-software-installation)
4. [Einrichten in EMS-ESP und IP-Symcon](#4-einrichten-in-ems-esp-und-ip-symcon)
5. [Statusvariablen und Profile](#5-statusvariablen-und-profile)
6. [Visualisierung](#6-visualisierung)
7. [PHP-Befehlsreferenz](#7-php-befehlsreferenz)

### 1. Funktionsumfang

* Liest Wärmepumpe (`boiler_data`) und Thermostat (`thermostat_data`, Heizkreis 1, Warmwasser) von EMS-ESP.
* Versteht verschachtelte Daten und Einzel-Topics (`thermostat_data_hc1`, `…_dhw`), Auswahlwerte als Index oder Text.
* Schaltbare Werte werden über EMS-ESP-Befehle zurückgeschrieben.
* Berechnet aus den Energiezählern die Arbeitszahl: seit Inbetriebnahme, je Heizen/Warmwasser und für die letzte Stunde (Wärmezähler ÷ externe Stromzähler bzw. Stromzähler der Wärmepumpe; nach einem Neustart oder Update holt das Modul den Stand von vor einer Stunde aus dem Archiv, sofern beide Zähler geloggt sind, sonst ist der Wert nach 45 Minuten da). Der Momentan-COP ist nur grob, weil EMS-ESP die Wärmeleistung in ganzen kW meldet.
* Eigene Kachel für die Visualisierung mit Anlagengrafik im Stil der Lichtsteuerung.

### 2. Voraussetzungen

* IP-Symcon ab Version 8.2
* EMS-ESP ab Version 3.7 (ältere Versionen teilweise über Ausweichnamen)
* MQTT-Server-Instanz in IP-Symcon (oder MQTT-Client an einem vorhandenen Broker)

### 3. Software-Installation

* Im Objektbaum unter Kern Instanzen → Modules das Module Control öffnen.
* Über „+“ die URL dieses Repositorys hinzufügen.

### 4. Einrichten in EMS-ESP und IP-Symcon

__EMS-ESP__ (Einstellungen → MQTT):

Einstellung | Wert
----------- | ----
Broker | IP von IP-Symcon, Port 1883
Base | `ems-esp` (muss zum Topic-Präfix im Modul passen)
Formatting | Nested oder As individual topics
MQTT Discovery | aus
Publish Intervals | 0 (bei Änderung) oder z. B. 10 s

__IP-Symcon__: Unter „Instanz hinzufügen“ nach „BoschHeatpump“ suchen. Die Instanz verbindet sich mit dem MQTT-Server.

__Konfigurationsseite__:

Name | Beschreibung
---- | ------------
MQTT-Topic-Präfix | Base aus EMS-ESP, Standard `ems-esp`
Wärmepumpe / Thermostat | Welche Geräte gelesen werden
COP berechnen | COP aus Wärme- und Stromzählern
Aktualisierungsintervall | Sekunden zwischen „Werte anfordern“ (0 = aus)
Animationen | Lüfter, Strömungspunkte, Wasser im Speicher und Wärme am Heizkörper bewegen sich (Standard an); abgeschaltet steht die Grafik still
Verlauf aus dem Symcon-Archiv | Abgleich und Ersparnis nutzen geloggte Variablen (Standard an), siehe unten

__Hydraulischer Abgleich__ (aufklappbarer Bereich im Formular):

Räume mit einer vorhandenen Temperaturvariable eintragen. Der Sollwert ist optional: bei 0 gilt der Raumsollwert der Heizung (HK1), und zwar der zum Zeitpunkt jeder Messung gültige. Das Modul misst alle 10 Minuten und mittelt über die Messdauer (Standard 48 h), aber nur in der Heizzeit (nicht im Sommerbetrieb, bei Abwesenheit oder Urlaub) und im Automatikbetrieb nicht während einer Absenkung des Zeitprogramms samt anschließendem Wiederaufheizen (2 h bei Heizkörpern, 6 h bei Fußbodenheizung). Eine Änderung des Raumsollwerts der Heizung (Manuell: manuelle Temperatur, Automatik: Komforttemperatur) startet die Messung wie eine Änderung der Heizkurve neu. Danach empfiehlt es:

* die Heizkurve so einzustellen, dass der kälteste Raum (Referenzraum) sein Soll gerade erreicht,
* zu warme Räume am Ventilunterteil bzw. an der Rücklaufverschraubung um eine oder zwei Stufen zu drosseln.

Vorschläge lassen sich in der Kachel übernehmen: „Übernehmen“ sendet die vorgeschlagene Auslegungstemperatur an die Anlage, „Erledigt – gedrosselt“ vermerkt ein von Hand gedrosseltes Ventil. Beides wird mit Datum im Verlauf gespeichert, danach beginnt die Messung neu. Offene Vorschläge der letzten Runde bleiben bis zur Erledigung sichtbar. Thermostatköpfe sollten dabei ganz offen sein oder fehlen.

__Verlauf aus dem Symcon-Archiv__: Werden Variablen in der Archivsteuerung geloggt, nutzt das Modul deren Verlauf, statt erst selbst sammeln zu müssen.

* Hydraulischer Abgleich: Werden alle eingetragenen Raumfühler geloggt, wertet das Modul die letzten 14 Tage rückwirkend aus – mit denselben Regeln wie die eigene Messung (10-Minuten-Raster, nur Heizzeit, keine Absenkphasen, Einschwingzeit nach Änderungen an Ventilen, Heizkurve oder Sollwert). Ein Ergebnis gibt es so oft sofort, und ein Modul-Update löscht nichts. Geloggte Einstellungen (Betriebsart, Raumsoll, Außentemperatur …) werden zum jeweiligen Zeitpunkt berücksichtigt, nicht geloggte mit ihrem aktuellen Wert. Wird ein Raumfühler nicht geloggt, misst das Modul wie bisher selbst.
* Energie-Bilanz: Fehlende Tage (bis zwei Jahre zurück) werden aus Tageswerten ergänzt. Nötig sind „Energie Heizen“, „Außentemperatur“ und der Stromzähler (Gesamtverbrauch der Wärmepumpe bzw. die externen Zähler); „WWK Energie“, „Verbrauch Kompressor Heizen“, „Verbrauch Kühlen“ und „HK1 gewählte Raumtemperatur“ verfeinern das Ergebnis. Die Optimierungsauswertung hat damit sofort eine Vorher-Basis. Euro-Beträge entstehen für diese Tage nur, wenn auch beide Preisvariablen geloggt werden (beim virtuellen Tank zurückhaltend mit dem günstigsten Tagespreis der zwölf Monate davor). Vorhandene Tage werden nie überschrieben.

Eingelesen wird 30 Sekunden nach dem Speichern, täglich für fehlende Tage und mit dem Button „Verlauf aus dem Archiv einlesen“, der auch anzeigt, was übernommen wurde.

__Externe Stromzähler__ (aufklappbarer Bereich): Zähler für Innen- und Außenmodul, z. B. ein Shelly 3EM. Je Zeile Teil (Innen-/Außenmodul), Zählerstand (kWh oder Wh) und optional Leistung (W); mehrere Zeilen je Teil werden addiert. Mit „Strom für Effizienz und Ersparnis: Externe Zähler“ rechnen COP, Arbeitszahl und Ersparnis mit den gemessenen Werten statt mit der Berechnung der Wärmepumpe.

__Ersparnis gegenüber Ölheizung__ (aufklappbarer Bereich): Variablen für Strom- und Heizölpreis (Einheit wählbar: Strom €/kWh oder ct/kWh, Heizöl €/Liter, ct/Liter, €/100 Liter oder ct/kWh), Jahresnutzungsgrad der alten Ölheizung und Heizwert. Beim Ölkauf wahlweise jeder Liter zum aktuellen Preis oder realistischer über einen virtuellen Tank: Ist er leer, wird eine Tankfüllung (Standard 2.500 l) zum günstigsten Tagespreis seit der letzten Füllung gekauft, und jeder Liter kostet den Preis seiner Füllung. Gerechnet wird zurückhaltend: Auf die von Bosch berechnete Wärme kommt ein Sicherheitsabschlag (Standard 5 %), bei den Optimierungen zählt nur die Untergrenze (Ergebnis minus Unsicherheit), Hilfsstrom und Nebenkosten der Ölheizung bleiben außen vor. Ein Tipp auf eine Ersparnis zeigt den vollständigen Rechenweg; eine Diagnose meldet, wenn die Bilanz nicht rechnen kann (z. B. falsche Zählereinheit). Alle 15 Minuten im Takt der Uhr (:00, :15, :30, :45) werden erzeugte Wärme (Heizen und Warmwasser) und verbrauchter Strom bewertet, jede Viertelstunde mit dem Preis, der zu ihrem Beginn galt – passend für Tarife mit Zeitfenstern und dynamische Tarife. Die Schätzung seit Inbetriebnahme und Tage ohne eigene Kosten rechnen mit dem gemessenen Mittelpreis der letzten 365 Tage (nach Verbrauch gewichtet) statt mit dem Preis des gerade gültigen Zeitfensters, damit sie nicht springen. Zusätzlich bewertet das Modul Änderungen an Heizkurve und Ventilen nach IPMVP Option C: Stichtag ist die erste Änderung, vor der mindestens 7 ganze Heiztage ohne andere Änderung liegen (frühere Änderungen ohne Vergleichsbasis blockieren die Auswertung nicht); aus diesen Heiztagen wird der Heizstrom in Abhängigkeit der Gradtage (20 °C minus Tagesmittel an Tagen unter der Heizgrenze, angelehnt an VDI 3807) per Regression gelernt (Heizstrom je Tag aus den Tagessummen der Zähler, damit auch Zähler mit 1 kWh Auflösung stimmen); danach wird der gemessene Verbrauch mit dieser Erwartung verglichen – mit Modellgüte (R², CV(RMSE)), Unsicherheit (±1σ) und Hinweis bei geändertem Raumsoll. Raum-Soll und Betriebsart (Auto/Manuell) gelten nicht als Änderung der Heizkurve.

### 5. Statusvariablen und Profile

Die Variablen werden automatisch angelegt (Präfix `B_` Wärmepumpe, `T_` Thermostat). Profile beginnen mit `BHP.`.

### 6. Visualisierung

Die Instanz bringt eine eigene Kachel mit. Die __Übersicht__ beantwortet oben die wichtigsten Fragen: eine Statuszeile (z. B. „Heizen · 4,0 kW · 54 %“) mit der Frische der Daten („Live“, „letzte Daten vor 12 min“; nach 30 Minuten ohne Nachricht von EMS-ESP ein Hinweis, und die Grafik steht still), darunter Störungen und Warnungen als Banner – nur wenn es welche gibt – und vier Kennzahlen: Raum (Mittel der Raumfühler aus dem Abgleich, sonst die Raumtemperatur am Thermostat, mit Soll), Warmwasser, Außen mit Abtauvorgängen seit 0 Uhr und Arbeitszahl. Rechts bzw. darunter die Steuerung: Betriebsart Manuell/Auto, „Aus“ nur mit Rückfrage, Raum-Soll, Abwesend als eigener Schalter und „Warmwasser einmal laden“. Die Anlagengrafik zeigt nur Werte mit einem Ort in der Anlage: Außentemperatur über dem Außengerät, Raumtemperatur mit Soll im Giebel und im Obergeschoss jeden Raum mit Raumfühler aus dem Abgleich (blau zu kalt, orange zu warm, mit Abweichung vom Soll), Kältekreis-Messwerte ab 1000 px Breite; auf dem Handy lässt sie sich einklappen. Alle Bereiche – Heizkreis, Warmwasser, Wärmepumpe, Heizkurve, Abgleich, Ersparnis, Effizienz, Hinweise und Alle Werte – stehen als Liste darunter; Kennzahlen und Grafik sind zusätzlich antippbar. Die Detailansichten zeigen immer alle Werte. Die Leiste mit den Bereichen steht oben, auch auf dem Handy. __Hinweise__ haben einen eigenen Reiter mit Zähler (gelb bei Warnungen, rot bei Störungen); Infos wie viele Kompressorstarts, der Spreizungs-Test oder die Empfehlung aus dem Abgleich stehen nur dort. Jeder Hinweis außer Störungen lässt sich ausblenden (je Gerät) und erscheint wieder, wenn er verschwunden war und neu auftritt. Die Hinweise melden nur, was nicht schon an anderer Stelle steht. Spreizung und Durchfluss werden erst ab 10 Minuten Kompressorlaufzeit und nicht beim Abtauen bewertet, Kompressorstarts ohne Warmwasser-Ladungen gezählt, und ein Heizstab bei der Warmwasserladung (z. B. Legionellenschutz) gilt nur als Info.

Neben bzw. unter der Anlagengrafik zeigt eine __Zeitachse__ die letzten 24 Stunden: wann der Kompressor geheizt, Warmwasser geladen oder gekühlt hat und wann abgetaut wurde, mit Laufzeit, Starts und Abtau-Dauer. Sie wird ab dem Update aufgezeichnet und füllt sich von da an. Auch lange Läufe (viele Stunden Heizen am Stück) bleiben erhalten; kam über 30 Minuten keine Meldung, endet ein Abschnitt bei der letzten Meldung.

__Nach dem Abtauen__ (Ansicht Wärmepumpe): Das Modul misst nach jedem Abtauen 40 Minuten lang, ob der Vorlauf (T0) über das Soll der Heizkurve schießt – mit tiefstem und höchstem Vorlauf, Minuten über Soll, Zeit bis zum Soll, Drehzahl, Heizstab und Kompressor-Stopp. Bis 1,5 K gilt als ruhig, ab 3,5 K als deutlich; in der Zeitachse zeigt ein Zeichen jedes Abtauen (● ruhig, ▲ leicht, ■ deutlich – Form und Farbe). Die letzten 7 Tage werden ausgewertet, die Variable „Überschwingen nach letztem Abtauen“ lässt sich archivieren. Warmwasser oder ein weiteres Abtauen beenden die Messung vorzeitig. Das Modul greift dabei nicht ein.

Ein Diagramm zeigt je Abtauvorgang den Verlauf von Vorlauf, Soll und Raumtemperatur (Mittel der Raumfühler aus dem Abgleich, sonst die Raumtemperatur am Thermostat); ein Tipp auf eine Zeile der Tabelle wählt den Vorgang. Darunter steht die mögliche Ersparnis, geschätzt je Abtauen und je Monat: rund 2,5 % Strom je Kelvin Vorlauf über Soll, dazu beim Heizstab der Teil seines Stroms, den die Wärmepumpe mit der Arbeitszahl gespart hätte (Leistung aus der eingestellten Heizstab-Begrenzung). Die beim Abtauen entzogene Wärme muss ohnehin nachgeheizt werden und ist nicht eingerechnet. Ohne Strompreis in der Instanz wird in Wh angezeigt.

Ein Tipp auf einen Wert in den Detailansichten öffnet die zugehörige Symcon-Variable (z. B. für Archiv und Diagramm). Schalter, Regler und Auswahlfelder in der Zeile behalten ihre eigene Funktion.

In der Ansicht __Wärmepumpe__ hilft ein Spreizungs-Assistent, die Spreizung TC3/TC0 so einzustellen, dass WP-Kreis (PC0, berechnet) und Heizkreis (PC1) etwa gleich viel fördern – mit Beimischung, Vorschlag in Schritten, erwarteter Wirkung und Übernahme als Entwurf. Beim Spreizungs-Test (zwei Spreizungen im täglichen Wechsel) ist jeweils die Spreizung dran, die deutlich weniger Messzeit hat (ab 4 h Unterschied) – eine schon gemessene muss nicht noch einmal einen ganzen Tag laufen. Änderungen erscheinen im Verlauf der Ersparnis.

Die Ansicht __Heizkurve__ zeigt die Regelungsart (außentemperaturgeführt, mit Fußpunkt und Komfortpunkt, einzelraumgeführt) und die Kurve (Vorlauf über Außentemperatur) mit Mindest-/Höchst-Vorlauf, Heizgrenze und aktuellem Betriebspunkt. Änderungen werden zuerst als Entwurf gestrichelt angezeigt, mit ihrer Wirkung auf den Vorlauf und den Stromverbrauch (ca. 2,5 % je Kelvin), und erst mit „Übernehmen“ an die Anlage gesendet. Eine Einstellhilfe weist auf abgeschnittene Kurven, hohe Vorlauftemperaturen und Empfehlungen aus dem Abgleich hin.

### 7. PHP-Befehlsreferenz

Befehl | Beschreibung
------ | ------------
`BHP_RequestUpdate(int $InstanzID)` | EMS-ESP sendet alle Werte neu
`BHP_SetHK1Mode(int $InstanzID, int $Mode)` | Betriebsart Heizkreis 1
`BHP_SetHPMode(int $InstanzID, int $Mode)` | WP-Modus Heizkreis 1
`BHP_SetDHWMode(int $InstanzID, int $Mode)` | Warmwasser-Betriebsart
`BHP_SetSilentMode(int $InstanzID, int $Mode)` | Silentmodus
`BHP_SetFlowTemp(int $InstanzID, float $Temperatur)` | Vorlauf-Sollwert
`BHP_SetDHWTemp(int $InstanzID, float $Temperatur)` | Warmwasser-Sollwert
`BHP_SetAbsent(int $InstanzID, bool $Wert)` | Abwesend
`BHP_DHWOneTimeCharge(int $InstanzID)` | Warmwasser einmal laden
`BHP_AbgleichNeuStarten(int $InstanzID)` | Messung für den hydraulischen Abgleich neu beginnen
`BHP_AbgleichErgebnis(int $InstanzID)` | Auswertung des Abgleichs als JSON
`BHP_AbgleichUebernehmen(int $InstanzID, string $Vorschlag)` | Vorschlag übernehmen: `{"art":"kurve"}` oder `{"art":"ventil","var":<Variablen-ID>}`
`BHP_BilanzKostenNeu(int $InstanzID)` | Euro-Beträge der Ersparnis neu beginnen (z. B. nach falscher Preiseinheit), Energiedaten bleiben
`BHP_ArchivEinlesen(int $InstanzID)` | Verlauf aus dem Symcon-Archiv einlesen; liefert eine Zusammenfassung als Text
`BHP_SetupVariables(int $InstanzID)` | Variablen neu anlegen (ruft ApplyChanges auf)
