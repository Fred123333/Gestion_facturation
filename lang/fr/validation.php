<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'unique' => 'La valeur du champ :attribute est déjà utilisée.',
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'min' => [
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
        'numeric' => 'Le champ :attribute doit être au minimum :min.',
    ],
    'max' => [
        'string' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
        'numeric' => 'Le champ :attribute ne peut pas dépasser :max.',
    ],
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'date' => "Le champ :attribute n'est pas une date valide.",
    'after_or_equal' => 'Le champ :attribute doit être une date postérieure ou égale à :date.',
    'in' => 'La valeur sélectionnée pour :attribute est invalide.',
    'required_if' => 'Le champ :attribute est obligatoire quand :other vaut :value.',

    'attributes' => [
        'company_name' => 'raison sociale',
        'account_email' => 'email de connexion',
        'unit_price' => 'prix unitaire',
        'default_vat_rate' => 'taux de TVA',
        'client_id' => 'client',
        'issue_date' => "date d'émission",
        'due_date' => "date d'échéance",
        'amount' => 'montant',
        'paid_at' => 'date de paiement',
    ],

    'custom' => [],
];
