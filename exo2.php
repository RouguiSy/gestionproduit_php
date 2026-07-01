<?php

function initialiserTabEmployes(): array {
    return [
        [
            'nom' => 'Faye',
            'prenom' => 'Amy',
            'matricule' => 'M001',
            'departement' => ['code' => 'C01', 'nom' => 'PC'],
            'subordonnes' => [1, 2]
        ],
        [
            'nom' => 'SY',
            'prenom' => 'Fatou',
            'matricule' => '1235SN',
            'departement' => ['code' => 'C02', 'nom' => 'Algo'],
            'subordonnes' => [2]
        ],
        [
            'nom' => 'Ly',
            'prenom' => 'Abdou',
            'matricule' => 'M002',
            'departement' => ['code' => 'C03', 'nom' => 'Math'],
            'subordonnes' => []
        ]
    ];
}


