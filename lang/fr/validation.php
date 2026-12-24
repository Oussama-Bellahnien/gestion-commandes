<?php

/*
|--------------------------------------------------------------------------
| Messages de validation en francais
|--------------------------------------------------------------------------
|
| Traduction des messages d'erreur par defaut de Laravel. Les noms de champs
| lisibles sont definis dans la cle "attributes" en bas de ce fichier, ou
| directement dans chaque FormRequest via la methode attributes().
|
*/

return [

    'accepted'             => 'Le champ :attribute doit etre accepte.',
    'active_url'           => "Le champ :attribute n'est pas une URL valide.",
    'after'                => 'Le champ :attribute doit etre une date posterieure au :date.',
    'after_or_equal'       => 'Le champ :attribute doit etre une date posterieure ou egale au :date.',
    'alpha'                => 'Le champ :attribute ne peut contenir que des lettres.',
    'alpha_dash'           => 'Le champ :attribute ne peut contenir que des lettres, des chiffres et des tirets.',
    'alpha_num'            => 'Le champ :attribute ne peut contenir que des lettres et des chiffres.',
    'array'                => 'Le champ :attribute doit etre un tableau.',
    'before'               => 'Le champ :attribute doit etre une date anterieure au :date.',
    'before_or_equal'      => 'Le champ :attribute doit etre une date anterieure ou egale au :date.',

    'between' => [
        'array'   => 'Le champ :attribute doit contenir entre :min et :max elements.',
        'file'    => 'Le fichier :attribute doit avoir une taille comprise entre :min et :max kilo-octets.',
        'numeric' => 'Le champ :attribute doit etre compris entre :min et :max.',
        'string'  => 'Le champ :attribute doit contenir entre :min et :max caracteres.',
    ],

    'boolean'              => 'Le champ :attribute doit etre vrai ou faux.',
    'confirmed'            => 'La confirmation du champ :attribute ne correspond pas.',
    'current_password'     => 'Le mot de passe est incorrect.',
    'date'                 => "Le champ :attribute n'est pas une date valide.",
    'date_equals'          => 'Le champ :attribute doit etre une date egale a :date.',
    'date_format'          => 'Le champ :attribute ne correspond pas au format :format.',
    'declined'             => 'Le champ :attribute doit etre refuse.',
    'different'            => 'Les champs :attribute et :other doivent etre differents.',
    'digits'               => 'Le champ :attribute doit contenir :digits chiffres.',
    'digits_between'       => 'Le champ :attribute doit contenir entre :min et :max chiffres.',
    'dimensions'           => "La taille de l'image :attribute n'est pas conforme.",
    'distinct'             => 'Le champ :attribute contient une valeur en double.',
    'email'                => 'Le champ :attribute doit etre une adresse e-mail valide.',
    'ends_with'            => 'Le champ :attribute doit se terminer par une des valeurs suivantes : :values.',
    'exists'               => 'La valeur selectionnee pour :attribute est invalide.',
    'file'                 => 'Le champ :attribute doit etre un fichier.',
    'filled'               => 'Le champ :attribute doit avoir une valeur.',

    'gt' => [
        'array'   => 'Le champ :attribute doit contenir plus de :value elements.',
        'file'    => 'Le fichier :attribute doit faire plus de :value kilo-octets.',
        'numeric' => 'Le champ :attribute doit etre superieur a :value.',
        'string'  => 'Le champ :attribute doit contenir plus de :value caracteres.',
    ],

    'gte' => [
        'array'   => 'Le champ :attribute doit contenir au moins :value elements.',
        'file'    => 'Le fichier :attribute doit faire au moins :value kilo-octets.',
        'numeric' => 'Le champ :attribute doit etre superieur ou egal a :value.',
        'string'  => 'Le champ :attribute doit contenir au moins :value caracteres.',
    ],

    'image'                => 'Le champ :attribute doit etre une image.',
    'in'                   => 'La valeur selectionnee pour :attribute est invalide.',
    'integer'              => 'Le champ :attribute doit etre un nombre entier.',
    'ip'                   => 'Le champ :attribute doit etre une adresse IP valide.',
    'json'                 => 'Le champ :attribute doit etre un document JSON valide.',

    'lt' => [
        'array'   => 'Le champ :attribute doit contenir moins de :value elements.',
        'file'    => 'Le fichier :attribute doit faire moins de :value kilo-octets.',
        'numeric' => 'Le champ :attribute doit etre inferieur a :value.',
        'string'  => 'Le champ :attribute doit contenir moins de :value caracteres.',
    ],

    'lte' => [
        'array'   => 'Le champ :attribute doit contenir au plus :value elements.',
        'file'    => 'Le fichier :attribute doit faire au plus :value kilo-octets.',
        'numeric' => 'Le champ :attribute doit etre inferieur ou egal a :value.',
        'string'  => 'Le champ :attribute doit contenir au plus :value caracteres.',
    ],

    'max' => [
        'array'   => 'Le champ :attribute ne peut pas contenir plus de :max elements.',
        'file'    => 'Le fichier :attribute ne peut pas depasser :max kilo-octets.',
        'numeric' => 'Le champ :attribute ne peut pas etre superieur a :max.',
        'string'  => 'Le champ :attribute ne peut pas depasser :max caracteres.',
    ],

    'mimes'                => 'Le champ :attribute doit etre un fichier de type : :values.',
    'mimetypes'            => 'Le champ :attribute doit etre un fichier de type : :values.',

    'min' => [
        'array'   => 'Le champ :attribute doit contenir au moins :min elements.',
        'file'    => 'Le fichier :attribute doit faire au moins :min kilo-octets.',
        'numeric' => 'Le champ :attribute doit etre au moins egal a :min.',
        'string'  => 'Le champ :attribute doit contenir au moins :min caracteres.',
    ],

    'not_in'               => 'La valeur selectionnee pour :attribute est invalide.',
    'not_regex'            => 'Le format du champ :attribute est invalide.',
    'numeric'              => 'Le champ :attribute doit etre un nombre.',
    'password'             => 'Le mot de passe est incorrect.',
    'present'              => 'Le champ :attribute doit etre present.',
    'prohibited'           => 'Le champ :attribute est interdit.',
    'regex'                => 'Le format du champ :attribute est invalide.',
    'required'             => 'Le champ :attribute est obligatoire.',
    'required_if'          => 'Le champ :attribute est obligatoire quand :other vaut :value.',
    'required_unless'      => 'Le champ :attribute est obligatoire sauf si :other fait partie de :values.',
    'required_with'        => 'Le champ :attribute est obligatoire quand :values est present.',
    'required_without'     => "Le champ :attribute est obligatoire quand :values n'est pas present.",
    'same'                 => 'Les champs :attribute et :other doivent etre identiques.',

    'size' => [
        'array'   => 'Le champ :attribute doit contenir :size elements.',
        'file'    => 'Le fichier :attribute doit faire :size kilo-octets.',
        'numeric' => 'Le champ :attribute doit valoir :size.',
        'string'  => 'Le champ :attribute doit contenir :size caracteres.',
    ],

    'starts_with'          => 'Le champ :attribute doit commencer par une des valeurs suivantes : :values.',
    'string'               => 'Le champ :attribute doit etre une chaine de caracteres.',
    'timezone'             => 'Le champ :attribute doit etre un fuseau horaire valide.',
    'unique'               => 'La valeur du champ :attribute est deja utilisee.',
    'uploaded'             => 'Le televersement du fichier :attribute a echoue.',
    'url'                  => "Le champ :attribute n'est pas une URL valide.",
    'uuid'                 => 'Le champ :attribute doit etre un UUID valide.',

    /*
    |--------------------------------------------------------------------------
    | Messages personnalises par champ
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'password' => [
            'min'       => 'Le mot de passe doit contenir au moins :min caracteres.',
            'confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Noms lisibles des champs
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name'                  => 'nom',
        'email'                 => 'adresse e-mail',
        'password'              => 'mot de passe',
        'password_confirmation' => 'confirmation du mot de passe',
        'description'           => 'description',
        'price'                 => 'prix',
        'quantity'              => 'quantite',
        'image'                 => 'image',
        'category_id'           => 'categorie',
        'is_active'             => 'statut',
        'customer_name'         => 'nom du client',
        'address'               => 'adresse de livraison',
        'phone'                 => 'telephone',
        'status'                => 'statut',
        'search'                => 'recherche',
    ],
];
