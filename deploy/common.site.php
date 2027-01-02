<?php
/**
 * Site configuration for beboer.denkglfamilie.dk, merged over the generated
 * common.php by deploy/entrypoint.d/10-common-config.sh on every start, for
 * both the web and the console application. Only what cannot be expressed in
 * deploy/humhub.<env>.env belongs here: PHP code such as closures. Scalar
 * configuration and pinned settings go in the .env file, except a pinned
 * setting whose name holds a dot, which the .env form cannot spell.
 */
return [
    'params' => [
        // A pinned setting whose name holds a dot: the .env form turns each
        // name into camelCase and cannot spell it (humhub/helpers/EnvHelper.php).
        'fixed-settings' => [
            'user' => [
                // A new registration waits for an administrator's approval.
                'auth.needApproval' => true,
            ],
        ],
    ],
];
