<?php

require_once 'humain.php';
require_once 'menu.php';
require_once 'carteVin.php';
require_once 'client.php';
require_once 'serveur.php';

echo "Simulation Restaurant\n\n";

$carte = new carteVin("Bordeaux, Rosé, Coca-Cola");
echo "Carte des boissons : " . $carte->boissant . "\n\n";

$serveur = new serveur(110, 70, 80, "Ahmed", 3);
echo "Serveur : " . $serveur->name . "\n";
echo $serveur->takecommand() . "\n";

$client = new client(95, 85, 90, "Anas", "CARD-0042");
echo "Client : " . $client->name . "\n";
echo $client->command() . "\n";

echo "Numéro de carte : " . $client->getCardeNumber() . "\n";

