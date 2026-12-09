<?php
/**
 * Haal de inloggegevens op uit het bestand config.php
 */
include('config/config.php');

/**
 * We gaan een data-sournamestring maken waarin alle benodigde gegevens
 * staan die nodig zijn om een verbinding te maken met de database
 */
$dsn = "mysql:host=$dbHost;
        dbname=$dbName;
        charset=UTF8";

/**
 * Maak een nieuw PDO-Object zodat we een verbinding kunnen maken
 * met de mysql-server en database
 */
$pdo = new PDO($dsn, $dbUser, $dbPass);
/**
 * Maak een select-query die alle gegevens uit de tabel
 * HoogsteAchtbaanVanEuropa haalt. Sorteer op hoogte aflopend
 */
$sql = "SELECT HAVE.Id
              ,HAVE.Rollercoaster
              ,HAVE.AmusementPark
              ,HAVE.Country
              ,HAVE.Topspeed
              ,HAVE.Height
              ,DATE_FORMAT(HAVE.YearOfConstruction, '%d-%m-%Y') AS YOFC
        FROM Rollercoaster AS HAVE
        ORDER BY HAVE.Height DESC";

/**
 * Met de method prepare van het PDO-Object maak je de sql-query
 * klaar voor het PDO-Object om uitgevoerd te worden. De geprepareerde
 * sql-query stoppen we in een variabele $statement
 */
$statement = $pdo->prepare($sql);

/**
 * We voeren nu de geprepareerde sql-query uit op de database
 */
$statement->execute();

/**
 * Haal de geselecteerde records binnen als een array van objecten
 * en stop deze in de variabele $result
 */
$result = $statement->fetchAll(PDO::FETCH_OBJ);

// Toon de geselecteerde data uit de database
//var_dump($result);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD-basics </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
</head>
  <body>
    
    <h1>Hoogste Achtbanen van Europa</h1>
    <div class="container mt-3">

    <div class="row justify-content-center">
        <div class="col-10">
            <h3>Hoogste achtbanen van Europa</h3>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-10">
            <!-- Hier komt de tabel -->
                <table class="table table-striped table-hover">
                    <thead><th>Naam Achtbaan</th>
                    <th>Naam Pretpark</th>
                <th>Land</th>
                <th>Topsnelheid (km/u)</th>
                <th>Hoogte (m)</th>
                <th>Bouwjaar</th>
                      
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </thead>
                    <tbody>
                        <?php foreach ($result as $rollercoaster):?>
                        <tr>
                            <td><?= $rollercoaster->Rollercoaster; ?></td>
                            <td><?= $rollercoaster->AmusementPark; ?></td>
                            <td><?= $rollercoaster->Country; ?></td>
                            <td class="text-center"><?= $rollercoaster->Topspeed; ?></td>
                            <td class="text-center"><?= $rollercoaster->Height; ?></td>
                            <td><?= $rollercoaster->YOFC; ?></td>
                        </tr>
                    <?php  endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        </div>
    </div>

    
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
  </body>
</html> 